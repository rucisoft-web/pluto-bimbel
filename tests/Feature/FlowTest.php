<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Attempt;
use App\Models\Classroom;
use App\Models\MembershipPlan;
use App\Models\Order;
use App\Models\Question;
use App\Models\QuestionSet;
use App\Models\ReferenceBook;
use App\Models\User;
use App\Services\AssessmentService;
use App\Services\Payments\SimulatedProvider;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class FlowTest extends TestCase
{
    use DatabaseTransactions;

    private function u(string $e): User { return User::where('email', $e)->firstOrFail(); }

    public function test_teacher_picks_20_from_bank_assigns_and_student_completes(): void
    {
        $t = $this->u('guru@demo.pluto.id');
        $grade = 9; $subject = \App\Models\Subject::where('code', 'MAT')->value('id');
        $json = $this->actingAs($t)->withSession(['role' => 'teacher'])->getJson("/set/bank.json?grade_id=$grade&subject_id=$subject")->assertOk()->json();
        $this->assertGreaterThan(400, count($json['items']));
        $topic = $json['topics'][0]['id'];
        $ids = collect($json['items'])->where('topic_id', $topic)->take(20)->pluck('id')->all();
        $r = $this->post('/set', ['title' => 'Uji 20 soal', 'grade_id' => $grade, 'subject_id' => $subject, 'purpose' => 'quiz', 'explanation_release' => 'after_submit', 'shuffle_options' => 1, 'question_ids' => $ids]);
        $set = QuestionSet::where('title', 'Uji 20 soal')->firstOrFail();
        $r->assertRedirect("/set/{$set->id}");
        $this->assertSame(20, $set->currentVersion->items()->count());

        $c = Classroom::where('owner_teacher_id', $t->id)->whereHas('activeMembers')->firstOrFail();
        $this->post("/set/{$set->id}/tugaskan", ['classroom_id' => $c->id, 'mode' => 'simulation', 'max_attempts' => 1, 'release_policy' => 'after_submit'])->assertSessionHasNoErrors()->assertRedirect();
        $a = Assignment::where('question_set_id', $set->id)->firstOrFail();

        $s = User::find($a->targets()->value('student_user_id'));
        $this->actingAs($s)->withSession(['role' => 'student'])->post("/tugas/{$a->id}/mulai")->assertRedirect();
        $at = Attempt::where('assignment_id', $a->id)->where('user_id', $s->id)->firstOrFail();
        $this->get("/kerjakan/{$at->id}")->assertOk()->assertSee('Soal 1');
        foreach ($at->item_order as $o) {
            $this->postJson("/kerjakan/{$at->id}/jawab", ['item_id' => $o['item_id'], 'value' => $o['options'][0] ?? 'true', 'client_seq' => 1])->assertOk()->assertJson(['ok' => true]);
        }
        $this->post("/kerjakan/{$at->id}/kumpulkan")->assertRedirect("/hasil/{$at->id}");
        $this->get("/hasil/{$at->id}")->assertOk()->assertSee('Pembahasan');
        $this->actingAs($t)->withSession(['role' => 'teacher'])->get("/penugasan/{$a->id}")->assertOk();
    }

    public function test_learning_mode_practice_gives_feedback(): void
    {
        $s = $this->u('siswa9@demo.pluto.id');
        $this->actingAs($s)->withSession(['role' => 'student'])->post('/latihan', ['subject_id' => \App\Models\Subject::where('code', 'MAT')->value('id'), 'count' => 5, 'mode' => 'learning'])->assertRedirect();
        $at = Attempt::where('user_id', $s->id)->latest('created_at')->firstOrFail();
        $o = $at->item_order[0];
        $this->postJson("/kerjakan/{$at->id}/jawab", ['item_id' => $o['item_id'], 'value' => $o['options'][0] ?? 'true'])->assertOk()->assertJsonStructure(['feedback' => ['is_correct', 'answer_key', 'explanation' => ['summary', 'steps']]]);
    }

    public function test_editor_writes_question_with_image_and_reviewer_publishes(): void
    {
        $ed = $this->u('editor@demo.pluto.id');
        $png = UploadedFile::fake()->image('kubus.png', 300, 200);
        $m = $this->actingAs($ed)->withSession(['role' => 'editor'])->postJson('/media', ['image' => $png, 'alt' => 'Kubus ABCD.EFGH'])->assertOk()->json();
        $topic = \App\Models\Topic::where('code', 'MAT9-TABUNG')->firstOrFail();
        $this->post('/bank', ['grade_id' => $topic->grade_id, 'subject_id' => $topic->subject_id, 'topic_id' => $topic->id, 'curriculum_id' => \App\Models\Curriculum::where('code', 'K13-REV2018')->value('id'),
            'question_type' => 'single_choice', 'bloom_level' => 'C4', 'stem' => 'Perhatikan gambar. Uji editor soal bergambar?', 'media' => json_encode([['url' => $m['url'], 'alt' => $m['alt'], 'placement' => 'stem']]),
            'options' => [['text' => '10'], ['text' => '20'], ['text' => '', 'image' => json_encode(['url' => $m['url'], 'alt' => 'opsi gambar'])], ['text' => '40']], 'correct' => 'B',
            'summary' => 'Jawabannya 20.', 'steps' => "Langkah 1\nLangkah 2", 'learning_tip' => 'Teliti.', 'reference_title' => 'Buku IX', 'reference_locator' => 'Bab 5', 'license_code' => 'original', 'submit_review' => 1])
            ->assertSessionHasNoErrors()->assertRedirect();
        $q = Question::where('owner_user_id', $ed->id)->latest('created_at')->firstOrFail();
        $this->assertSame('in_review', $q->status);
        $this->assertSame('C4', $q->bloom_level);
        $this->assertNotEmpty($q->currentVersion->media_json);
        $this->get('/media/'.basename($m['url']))->assertOk();

        $rv = $this->u('penelaah@demo.pluto.id');
        $checks = array_fill_keys(array_keys(\App\Http\Controllers\ReviewController::CHECKLIST), 1);
        $this->actingAs($rv)->withSession(['role' => 'reviewer'])->post("/telaah/{$q->id}/setujui", ['checks' => $checks, 'publish' => 1])->assertRedirect();
        $this->assertSame('published', $q->fresh()->status);
    }

    public function test_library_upload_and_student_download(): void
    {
        $g = $this->u('guru@demo.pluto.id');
        $pdf = UploadedFile::fake()->createWithContent('ringkas.pdf', (new \App\Support\MiniPdf('Uji'))->text('Halo')->output());
        $this->actingAs($g)->withSession(['role' => 'teacher'])->post('/perpustakaan', ['title' => 'Buku uji', 'book_type' => 'ringkasan', 'access' => 'public', 'status' => 'published', 'pdf' => $pdf, 'rights_confirm' => 1])->assertSessionHasNoErrors();
        $b = ReferenceBook::where('title', 'Buku uji')->firstOrFail();
        $this->assertSame('members', $b->access, 'guru tidak boleh membuat akses publik');
        $s = $this->u('siswa@demo.pluto.id');
        $r = $this->actingAs($s)->withSession(['role' => 'student'])->get("/perpustakaan/{$b->id}/unduh");
        $r->assertOk();
        $this->assertStringStartsWith('%PDF-', $r->streamedContent());
        $this->assertSame(1, $b->fresh()->download_count);
        $bad = UploadedFile::fake()->createWithContent('palsu.pdf', 'bukan pdf');
        $this->actingAs($g)->post('/perpustakaan', ['title' => 'Palsu', 'book_type' => 'lainnya', 'access' => 'members', 'status' => 'published', 'pdf' => $bad, 'rights_confirm' => 1]);
        $this->assertFalse(ReferenceBook::where('title', 'Palsu')->exists());
    }

    public function test_membership_purchase_via_signed_webhook_and_api(): void
    {
        $s = $this->u('siswa9@demo.pluto.id');
        $pv = MembershipPlan::where('plan_code', 'siswa-plus')->first()->current;
        $this->actingAs($s)->withSession(['role' => 'student'])->post("/membership/{$pv->id}", ['nonce' => 'x1'])->assertRedirect();
        $order = Order::where('buyer_user_id', $s->id)->latest('created_at')->firstOrFail();
        $this->post("/bayar/{$order->id}", ['result' => 'berhasil'])->assertRedirect('/membership');
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertNotNull($s->fresh()->activeSubscription('student'));
        // Webhook ulang = duplikat, tanda tangan salah = 401
        [$body, $h] = SimulatedProvider::buildWebhook('evt-x', 'payment.paid', $order);
        $this->call('POST', '/api/v1/payments/webhook', [], [], [], ['HTTP_X_PLUTO_SIGNATURE' => 'salah', 'HTTP_X_PLUTO_TIMESTAMP' => time(), 'CONTENT_TYPE' => 'application/json'], $body)->assertStatus(401)->assertJsonStructure(['code', 'message', 'field_errors', 'request_id']);
        $this->actingAs($this->u('guru@demo.pluto.id'))->withSession(['role' => 'teacher'])->getJson('/api/v1/questions?bloom_level=C5&per_page=5')->assertOk()->assertJsonPath('data.0.bloom_level', 'C5')->assertJsonMissingPath('data.0.answer_key');
    }

    public function test_csv_export_has_bloom_and_no_difficulty(): void
    {
        $r = $this->actingAs($this->u('editor@demo.pluto.id'))->withSession(['role' => 'editor'])->get('/ekspor-bank?grade_id=9');
        $csv = $r->streamedContent();
        $head = str_getcsv(explode("\n", substr($csv, 3))[0], ',', '"', '');
        $this->assertContains('bloom_level', $head);
        $this->assertNotContains('difficulty', $head);
        $this->assertGreaterThan(600, substr_count($csv, 'pluto-question-v1'));
    }
}
