<?php

namespace Database\Seeders;

use App\Content\CuratedBank;
use App\Content\Mat12Bank;
use App\Content\Mat6Bank;
use App\Content\Mat9Bank;
use App\Models\QuestionSource;
use App\Models\User;
use App\Services\MediaService;
use App\Services\QuestionService;
use Illuminate\Database\Seeder;

/** Memuat bank soal orisinal (status in_review; persetujuan dilakukan penelaah). */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $qs = app(QuestionService::class);
        $media = app(MediaService::class);
        $editor = User::where('email', 'editor@demo.pluto.id')->first()
            ?? User::firstOrCreate(['email' => 'tim-konten@sistem.pluto.id'], ['name' => 'Tim Konten Pluto', 'status' => 'suspended', 'password' => null]);
        $tb = QuestionSource::where('code', 'pluto-textbook-aligned')->firstOrFail();
        $cur = QuestionSource::where('code', 'pluto-original')->firstOrFail();
        $total = 0;
        foreach ([[new Mat12Bank, $tb], [new Mat9Bank, $tb], [new Mat6Bank, $tb], [new CuratedBank, $cur]] as [$bank, $src]) {
            foreach ($bank->build() as $p) {
                $p['media'] = $media->materialize($p['media'] ?? null);
                $qs->upsert($p, $src, $editor, $bank instanceof CuratedBank ? 'curated' : 'draft_generated', 'platform');
                $total++;
            }
            $this->command?->info(class_basename($bank).' selesai');
        }
        $this->command?->info("Total butir: $total");
    }
}
