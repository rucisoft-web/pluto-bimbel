<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Skema inti Pluto Bimbel (spesifikasi v1.7 §7).
 * Uang disimpan sebagai integer satuan terkecil (rupiah), waktu dalam UTC.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ───────────── Identitas dan pendaftaran ─────────────
        Schema::create('tenants', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('name');
            $t->string('type', 16)->default('school'); // school|demo
            $t->string('timezone', 40)->default('Asia/Jakarta');
            $t->timestamps();
        });

        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('code', 32)->unique();
            $t->string('name');
        });

        Schema::create('user_roles', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('role_id')->constrained('roles');
            $t->foreignUlid('tenant_id')->nullable()->constrained('tenants');
            $t->timestamps();
            $t->unique(['user_id', 'role_id', 'tenant_id']);
        });

        Schema::create('education_levels', function (Blueprint $t) {
            $t->id();
            $t->string('code', 8)->unique();
            $t->string('name');
            $t->unsignedTinyInteger('sort')->default(0);
        });

        Schema::create('grades', function (Blueprint $t) {
            $t->id();
            $t->foreignId('level_id')->constrained('education_levels');
            $t->string('code', 4);
            $t->string('name');
            $t->unsignedTinyInteger('number');
            $t->string('phase', 4)->nullable();
            $t->boolean('is_optional')->default(false);
            $t->unique(['level_id', 'code']);
        });

        Schema::create('schools', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('tenant_id')->nullable()->constrained('tenants');
            $t->string('name');
            $t->string('npsn', 16)->nullable();
            $t->string('city')->nullable();
            $t->string('level_code', 8)->nullable();
            $t->timestamps();
        });

        Schema::create('student_profiles', function (Blueprint $t) {
            $t->foreignUlid('user_id')->primary()->constrained('users')->cascadeOnDelete();
            $t->foreignId('level_id')->constrained('education_levels');
            $t->foreignId('grade_id')->constrained('grades');
            $t->foreignUlid('school_id')->nullable()->constrained('schools');
            $t->json('tka_electives')->nullable();
            $t->unsignedSmallInteger('extra_time_pct')->default(0);
            $t->timestamps();
        });

        Schema::create('teacher_profiles', function (Blueprint $t) {
            $t->foreignUlid('user_id')->primary()->constrained('users')->cascadeOnDelete();
            $t->string('display_name');
            $t->string('slug')->unique();
            $t->string('headline')->nullable();
            $t->text('bio')->nullable();
            $t->text('method_summary')->nullable();
            $t->json('subject_ids')->nullable();
            $t->unsignedTinyInteger('grade_min')->default(4);
            $t->unsignedTinyInteger('grade_max')->default(12);
            $t->string('identity_status', 16)->default('unverified'); // unverified|pending|verified
            $t->unsignedTinyInteger('experience_years')->nullable();
            $t->boolean('experience_verified')->default(false);
            $t->boolean('is_public')->default(true);
            $t->timestamps();
        });

        Schema::create('teacher_school_affiliations', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('teacher_user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignUlid('school_id')->constrained('schools');
            $t->string('status', 16)->default('claimed'); // claimed|verified|rejected
            $t->foreignUlid('verified_by')->nullable()->constrained('users');
            $t->timestamp('verified_at')->nullable();
            $t->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('tenant_id')->nullable()->constrained('tenants');
            $t->string('name', 16);
            $t->date('starts_on');
            $t->date('ends_on');
            $t->boolean('is_active')->default(false);
        });

        Schema::create('account_verifications', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('channel', 8); // email|phone
            $t->string('target');
            $t->string('code_hash');
            $t->timestamp('expires_at');
            $t->unsignedTinyInteger('attempts')->default(0);
            $t->timestamp('verified_at')->nullable();
            $t->timestamps();
        });

        // ───────────── Katalog ─────────────
        Schema::create('curricula', function (Blueprint $t) {
            $t->id();
            $t->string('code', 24)->unique();
            $t->string('name');
            $t->string('version', 16);
            $t->boolean('is_active')->default(true);
        });

        Schema::create('subjects', function (Blueprint $t) {
            $t->id();
            $t->string('code', 16)->unique();
            $t->string('name');
            $t->string('short', 16);
            $t->string('color', 9)->default('#2f6fde');
            $t->string('group', 16)->default('core'); // core|elective|vocational
        });

        Schema::create('subject_offerings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('subject_id')->constrained('subjects');
            $t->foreignId('level_id')->constrained('education_levels');
            $t->foreignId('grade_id')->constrained('grades');
            $t->foreignId('curriculum_id')->constrained('curricula');
            $t->boolean('is_priority')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedSmallInteger('target_approved')->default(30);
            $t->unique(['subject_id', 'grade_id', 'curriculum_id']);
        });

        Schema::create('topics', function (Blueprint $t) {
            $t->id();
            $t->foreignId('subject_id')->constrained('subjects');
            $t->foreignId('grade_id')->nullable()->constrained('grades');
            $t->foreignId('parent_id')->nullable()->constrained('topics');
            $t->string('code', 64);
            $t->string('name');
            $t->unsignedTinyInteger('semester')->nullable();
            $t->unique(['subject_id', 'grade_id', 'code']);
        });

        Schema::create('learning_outcomes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('subject_id')->constrained('subjects');
            $t->foreignId('level_id')->constrained('education_levels');
            $t->string('code', 32)->unique();
            $t->string('phase', 4)->nullable();
            $t->text('description');
        });

        Schema::create('tka_frameworks', function (Blueprint $t) {
            $t->id();
            $t->unsignedSmallInteger('year')->unique();
            $t->string('name');
            $t->string('status', 16)->default('active');
            $t->string('reference')->nullable();
        });

        Schema::create('tka_subject_components', function (Blueprint $t) {
            $t->id();
            $t->foreignId('framework_id')->constrained('tka_frameworks');
            $t->foreignId('level_id')->constrained('education_levels');
            $t->foreignId('subject_id')->constrained('subjects');
            $t->foreignId('grade_id')->nullable()->constrained('grades');
            $t->string('kind', 12); // core|elective
        });

        Schema::create('exam_focus_frameworks', function (Blueprint $t) {
            $t->id();
            $t->string('code', 24)->unique(); // tka_core|tka_elective|legacy_un|legacy_usbn_sd|foundation_tka
            $t->string('name');
            $t->string('kind', 16); // tka|historical|foundation
            $t->unsignedSmallInteger('year')->nullable();
            $t->boolean('is_historical')->default(false);
            $t->string('display_label');
        });

        Schema::create('exam_focus_subjects', function (Blueprint $t) {
            $t->id();
            $t->foreignId('focus_id')->constrained('exam_focus_frameworks');
            $t->foreignId('level_id')->constrained('education_levels');
            $t->foreignId('subject_id')->constrained('subjects');
            $t->unsignedTinyInteger('grade_from');
            $t->unsignedTinyInteger('grade_to');
            $t->string('kind', 16); // mandatory|elective|historical|foundation
        });

        // ───────────── Kelas dan les ─────────────
        Schema::create('incentive_rules', function (Blueprint $t) {
            $t->id();
            $t->string('kind', 32); // referral_commission|tutoring_revenue_share
            $t->unsignedSmallInteger('version_no');
            $t->string('applies_to', 12)->default('both'); // first|renewal|both
            $t->string('calc', 8); // percent|fixed
            $t->unsignedInteger('value'); // basis poin (percent) atau rupiah (fixed)
            $t->unsignedSmallInteger('hold_days')->default(14);
            $t->unsignedInteger('platform_fee_bp')->default(0);
            $t->timestamp('effective_from');
            $t->boolean('is_current')->default(false);
            $t->boolean('is_sample')->default(true); // angka contoh, bukan keputusan bisnis
            $t->string('note')->nullable();
            $t->timestamps();
            $t->unique(['kind', 'version_no']);
        });

        Schema::create('tutoring_offers', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('teacher_id')->constrained('users');
            $t->string('title');
            $t->string('mode', 16); // one_to_one|group
            $t->foreignId('subject_id')->constrained('subjects');
            $t->text('description')->nullable();
            $t->string('target_topics')->nullable();
            $t->unsignedSmallInteger('access_days')->default(30);
            $t->unsignedSmallInteger('capacity')->default(1);
            $t->unsignedSmallInteger('practice_quota')->nullable();
            $t->boolean('is_paid')->default(false);
            $t->unsignedBigInteger('price_minor')->default(0);
            $t->string('currency', 3)->default('IDR');
            $t->text('cancellation_policy')->nullable();
            $t->foreignId('revenue_share_rule_id')->nullable()->constrained('incentive_rules');
            $t->string('status', 16)->default('draft'); // draft|published|closed
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
            $t->index(['status', 'subject_id']);
        });

        Schema::create('tutoring_offer_grades', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('offer_id')->constrained('tutoring_offers')->cascadeOnDelete();
            $t->foreignId('grade_id')->constrained('grades');
            $t->unique(['offer_id', 'grade_id']);
        });

        Schema::create('classrooms', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('owner_teacher_id')->constrained('users');
            $t->foreignUlid('school_id')->nullable()->constrained('schools');
            $t->foreignUlid('tenant_id')->nullable()->constrained('tenants');
            $t->foreignUlid('tutoring_offer_id')->nullable()->constrained('tutoring_offers');
            $t->foreignId('academic_year_id')->nullable()->constrained('academic_years');
            $t->foreignId('subject_id')->nullable()->constrained('subjects');
            $t->string('classroom_type', 24); // tutoring_one_to_one|tutoring_group|school_formal
            $t->string('name');
            $t->string('status', 16)->default('active');
            $t->timestamps();
        });

        Schema::create('classroom_memberships', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $t->foreignUlid('student_user_id')->constrained('users');
            $t->string('status', 16)->default('active'); // active|ended
            $t->string('source', 24)->default('invitation'); // invitation|teacher_registration|join_request|purchase
            $t->timestamp('joined_at')->nullable();
            $t->timestamp('ended_at')->nullable();
            $t->timestamps();
            $t->unique(['classroom_id', 'student_user_id']);
        });

        Schema::create('account_invitations', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('kind', 24); // student_activation|classroom|guardian_link
            $t->string('token_hash', 64)->unique();
            $t->string('code_prefix', 8)->nullable();
            $t->foreignUlid('classroom_id')->nullable()->constrained('classrooms');
            $t->foreignUlid('target_user_id')->nullable()->constrained('users');
            $t->foreignUlid('created_by')->constrained('users');
            $t->timestamp('expires_at');
            $t->unsignedTinyInteger('max_uses')->default(1);
            $t->unsignedSmallInteger('uses')->default(0);
            $t->unsignedTinyInteger('failed_attempts')->default(0);
            $t->timestamp('used_at')->nullable();
            $t->foreignUlid('used_by')->nullable()->constrained('users');
            $t->timestamp('revoked_at')->nullable();
            $t->json('meta')->nullable();
            $t->timestamps();
            $t->index(['token_hash', 'expires_at']);
        });

        Schema::create('student_activations', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('student_user_id')->constrained('users');
            $t->foreignUlid('invitation_id')->constrained('account_invitations');
            $t->string('activated_by_role', 12); // student|guardian
            $t->timestamp('activated_at');
            $t->string('ip', 45)->nullable();
        });

        Schema::create('guardian_links', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('guardian_user_id')->constrained('users');
            $t->foreignUlid('student_user_id')->constrained('users');
            $t->string('status', 12)->default('pending'); // pending|active|rejected|revoked
            $t->string('method', 16); // student_code|teacher_code
            $t->string('relationship', 24)->default('orang_tua');
            $t->json('scope')->nullable();
            $t->foreignUlid('approved_by')->nullable()->constrained('users');
            $t->timestamp('approved_at')->nullable();
            $t->foreignUlid('revoked_by')->nullable()->constrained('users');
            $t->timestamp('revoked_at')->nullable();
            $t->timestamps();
            $t->index(['student_user_id', 'status']);
        });

        Schema::create('tutoring_inquiries', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('offer_id')->constrained('tutoring_offers');
            $t->foreignUlid('student_user_id')->constrained('users');
            $t->foreignUlid('requested_by')->constrained('users');
            $t->text('message')->nullable();
            $t->string('status', 12)->default('pending'); // pending|accepted|declined|withdrawn
            $t->timestamp('decided_at')->nullable();
            $t->timestamps();
        });

        Schema::create('student_learning_plans', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('classroom_id')->constrained('classrooms');
            $t->foreignUlid('student_user_id')->constrained('users');
            $t->foreignUlid('teacher_id')->constrained('users');
            $t->text('goals');
            $t->json('topic_ids')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        // ───────────── Konten ─────────────
        Schema::create('question_sources', function (Blueprint $t) {
            $t->id();
            $t->string('tenant_scope', 26)->default('platform');
            $t->string('code', 64);
            $t->string('name');
            $t->string('license_code', 32);
            $t->unique(['tenant_scope', 'code']);
        });

        Schema::create('official_exam_archives', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('publisher');
            $t->string('url');
            $t->string('domain');
            $t->string('title');
            $t->string('exam_name', 8); // UN|USBN
            $t->unsignedSmallInteger('exam_year');
            $t->string('academic_year', 9);
            $t->foreignId('level_id')->constrained('education_levels');
            $t->foreignId('subject_id')->constrained('subjects');
            $t->string('paper_code', 32)->nullable();
            $t->string('page_locator')->nullable();
            $t->date('accessed_at');
            $t->string('evidence_ref')->nullable();
            $t->timestamps();
        });

        Schema::create('source_rights_reviews', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('archive_id')->nullable()->constrained('official_exam_archives');
            $t->foreignId('source_id')->nullable()->constrained('question_sources');
            $t->string('status', 12)->default('pending'); // pending|cleared|restricted|rejected
            $t->text('basis')->nullable();
            $t->json('scope')->nullable(); // paid_service, media, export
            $t->foreignUlid('reviewer_id')->nullable()->constrained('users');
            $t->timestamp('reviewed_at')->nullable();
            $t->string('evidence_ref')->nullable();
            $t->timestamps();
        });

        Schema::create('stimuli', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('tenant_scope', 26)->default('platform');
            $t->string('external_id', 64)->nullable();
            $t->string('title');
            $t->text('body');
            $t->json('media_json')->nullable();
            $t->timestamps();
        });

        Schema::create('questions', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('tenant_scope', 26)->default('platform');
            $t->foreignId('source_id')->constrained('question_sources');
            $t->string('external_id', 96);
            $t->foreignUlid('owner_user_id')->nullable()->constrained('users');
            $t->foreignId('level_id')->constrained('education_levels');
            $t->foreignId('grade_id')->constrained('grades');
            $t->foreignId('subject_id')->constrained('subjects');
            $t->foreignId('curriculum_id')->constrained('curricula');
            $t->foreignId('topic_id')->constrained('topics');
            $t->foreignId('subtopic_id')->nullable()->constrained('topics');
            $t->foreignId('learning_outcome_id')->nullable()->constrained('learning_outcomes');
            $t->string('assessment_track', 16)->default('school'); // school|tka_subject
            $t->unsignedSmallInteger('tka_framework_year')->nullable();
            $t->unsignedTinyInteger('semester')->nullable();
            $t->string('question_type', 16); // single_choice|true_false
            $t->string('bloom_level', 2); // C1–C6 taksonomi Bloom
            $t->string('status', 16)->default('draft'); // draft|in_review|approved|published|archived|rejected
            $t->string('source_kind', 32)->default('original_practice');
            $t->string('origin', 24)->default('curated'); // curated|draft_generated|teacher|import
            $t->string('template_family_id', 64)->nullable();
            $t->string('current_version_id', 26)->nullable();
            $t->string('published_version_id', 26)->nullable();
            $t->string('language_code', 8)->default('id');
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['tenant_scope', 'source_id', 'external_id']);
            $t->index(['status', 'level_id', 'grade_id', 'subject_id', 'bloom_level'], 'questions_filter_idx');
        });

        Schema::create('question_versions', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('question_id')->constrained('questions');
            $t->unsignedSmallInteger('version_no');
            $t->foreignUlid('stimulus_id')->nullable()->constrained('stimuli');
            $t->text('stem');
            $t->text('hint')->nullable();
            $t->json('media_json')->nullable();
            $t->unsignedSmallInteger('score_max')->default(1);
            $t->unsignedSmallInteger('time_seconds')->nullable();
            $t->string('source_title');
            $t->string('source_locator');
            $t->string('license_code', 32);
            $t->string('change_note')->nullable();
            $t->foreignUlid('created_by')->nullable()->constrained('users');
            $t->timestamp('approved_at')->nullable();
            $t->foreignUlid('approved_by')->nullable()->constrained('users');
            $t->timestamp('locked_at')->nullable(); // immutable sejak dipakai/diterbitkan
            $t->timestamps();
            $t->unique(['question_id', 'version_no']);
        });

        Schema::create('question_options', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('question_version_id')->constrained('question_versions')->cascadeOnDelete();
            $t->string('option_id', 4);
            $t->text('text');
            $t->json('image_json')->nullable(); // {url|asset_id, alt}
            $t->unsignedTinyInteger('sort');
            $t->unique(['question_version_id', 'option_id']);
        });

        Schema::create('question_answer_keys', function (Blueprint $t) {
            $t->foreignUlid('question_version_id')->primary()->constrained('question_versions')->cascadeOnDelete();
            $t->json('answer_key_json');
        });

        Schema::create('question_explanations', function (Blueprint $t) {
            $t->foreignUlid('question_version_id')->primary()->constrained('question_versions')->cascadeOnDelete();
            $t->text('summary');
            $t->json('steps');
            $t->string('reference_type', 32);
            $t->string('reference_title');
            $t->string('reference_locator');
            $t->text('learning_tip')->nullable();
            $t->json('common_mistakes')->nullable();
            $t->date('accessed_at')->nullable();
        });

        Schema::create('question_provenance', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('question_version_id')->constrained('question_versions')->cascadeOnDelete();
            $t->string('source_kind', 32);
            $t->foreignUlid('archive_id')->nullable()->constrained('official_exam_archives');
            $t->string('exam_name', 8)->nullable();
            $t->unsignedSmallInteger('exam_year')->nullable();
            $t->string('exam_academic_year', 9)->nullable();
            $t->string('exam_paper_code', 32)->nullable();
            $t->unsignedSmallInteger('exam_question_number')->nullable();
            $t->string('official_source_url')->nullable();
            $t->string('source_page', 32)->nullable();
            $t->string('publisher_name')->nullable();
            $t->string('rights_status_claim', 16)->nullable(); // klaim dari impor, bukan keputusan
            $t->string('rights_basis_ref')->nullable();
            $t->string('match_result', 16)->nullable(); // matched|mismatch|unverified
            $t->foreignUlid('verified_by')->nullable()->constrained('users');
            $t->timestamp('verified_at')->nullable();
            $t->timestamps();
            $t->unique(['archive_id', 'exam_paper_code', 'exam_question_number'], 'provenance_original_unique');
        });

        Schema::create('question_reviews', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('question_id')->constrained('questions');
            $t->foreignUlid('question_version_id')->constrained('question_versions');
            $t->foreignUlid('reviewer_id')->constrained('users');
            $t->string('decision', 16); // approved|rejected
            $t->json('checklist')->nullable();
            $t->text('notes')->nullable();
            $t->boolean('is_demo_fixture')->default(false);
            $t->timestamps();
        });

        Schema::create('question_tags', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('question_id')->constrained('questions')->cascadeOnDelete();
            $t->string('tag', 48);
            $t->unique(['question_id', 'tag']);
        });

        Schema::create('question_topic_map', function (Blueprint $t) {
            $t->foreignUlid('question_id')->constrained('questions')->cascadeOnDelete();
            $t->foreignId('topic_id')->constrained('topics');
            $t->primary(['question_id', 'topic_id']);
        });

        Schema::create('question_exam_focus_map', function (Blueprint $t) {
            $t->foreignUlid('question_version_id')->constrained('question_versions')->cascadeOnDelete();
            $t->string('focus_code', 24);
            $t->primary(['question_version_id', 'focus_code']);
            $t->index('focus_code');
        });

        Schema::create('media_assets', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('owner_id')->nullable()->constrained('users');
            $t->string('path');
            $t->string('mime', 64);
            $t->unsignedInteger('size');
            $t->string('alt_text')->nullable();
            $t->unsignedSmallInteger('width')->nullable();
            $t->unsignedSmallInteger('height')->nullable();
            $t->string('origin', 16)->default('upload'); // upload|generated|import
            $t->string('sha256', 64)->nullable()->index();
            $t->string('rights_status', 12)->default('pending');
            $t->timestamps();
        });

        // Perpustakaan buku referensi (PDF) yang dapat diunduh peserta.
        Schema::create('reference_books', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('title');
            $t->string('author')->nullable();
            $t->string('publisher')->nullable();
            $t->unsignedSmallInteger('year')->nullable();
            $t->string('isbn', 32)->nullable();
            $t->string('edition', 64)->nullable();
            $t->foreignId('level_id')->nullable()->constrained('education_levels');
            $t->foreignId('grade_id')->nullable()->constrained('grades');
            $t->foreignId('subject_id')->nullable()->constrained('subjects');
            $t->foreignId('curriculum_id')->nullable()->constrained('curricula');
            $t->string('book_type', 16)->default('siswa'); // siswa|guru|latihan|ringkasan|lainnya
            $t->text('description')->nullable();
            $t->string('file_path')->nullable();
            $t->string('file_name')->nullable();
            $t->unsignedBigInteger('file_size')->default(0);
            $t->unsignedSmallInteger('page_count')->nullable();
            $t->string('cover_color', 9)->default('#1f57c3');
            $t->string('license_code', 32)->default('cc-by-sa-4.0');
            $t->string('rights_note')->nullable();
            $t->string('official_url')->nullable();
            $t->string('access', 12)->default('members'); // public|members|subscribers
            $t->string('status', 12)->default('published'); // draft|published|archived
            $t->foreignUlid('uploaded_by')->nullable()->constrained('users');
            $t->unsignedInteger('download_count')->default(0);
            $t->timestamps();
            $t->softDeletes();
            $t->index(['status', 'level_id', 'grade_id', 'subject_id']);
        });

        Schema::create('reference_book_downloads', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('reference_book_id')->constrained('reference_books')->cascadeOnDelete();
            $t->foreignUlid('user_id')->nullable()->constrained('users');
            $t->string('ip_hash', 64)->nullable();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['reference_book_id', 'created_at']);
        });

        Schema::create('question_flags', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('question_version_id')->constrained('question_versions');
            $t->foreignUlid('user_id')->constrained('users');
            $t->text('note');
            $t->string('status', 12)->default('open'); // open|resolved|dismissed
            $t->text('resolution')->nullable();
            $t->timestamps();
        });

        // ───────────── Set soal dan asesmen ─────────────
        Schema::create('question_sets', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('owner_teacher_id')->nullable()->constrained('users');
            $t->string('title');
            $t->foreignId('subject_id')->constrained('subjects');
            $t->foreignId('level_id')->constrained('education_levels');
            $t->foreignId('grade_id')->constrained('grades');
            $t->string('purpose', 16); // diagnostic|practice|homework|quiz|remedial|test_prep|school_test
            $t->string('track', 16)->default('school'); // school|tka|legacy
            $t->text('objective')->nullable();
            $t->string('status', 12)->default('draft'); // draft|active|archived
            $t->string('visibility', 12)->default('private'); // private|platform (paket TKA/historis platform)
            $t->string('current_version_id', 26)->nullable();
            $t->foreignUlid('copied_from_id')->nullable()->constrained('question_sets');
            $t->timestamps();
        });

        Schema::create('question_set_versions', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('question_set_id')->constrained('question_sets');
            $t->unsignedSmallInteger('version_no');
            $t->unsignedSmallInteger('duration_minutes')->nullable();
            $t->string('explanation_release', 16)->default('after_submit'); // immediate|after_submit|after_due|manual
            $t->boolean('shuffle_options')->default(true);
            $t->timestamp('locked_at')->nullable();
            $t->timestamps();
            $t->unique(['question_set_id', 'version_no']);
        });

        Schema::create('question_set_items', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('set_version_id')->constrained('question_set_versions')->cascadeOnDelete();
            $t->foreignUlid('question_version_id')->constrained('question_versions');
            $t->unsignedSmallInteger('position');
            $t->unsignedSmallInteger('weight')->default(1);
            $t->unique(['set_version_id', 'position']);
        });

        Schema::create('assessment_blueprint_rows', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('question_set_id')->constrained('question_sets')->cascadeOnDelete();
            $t->foreignId('topic_id')->nullable()->constrained('topics');
            $t->string('bloom_level', 2)->nullable();
            $t->string('question_type', 16)->nullable();
            $t->unsignedSmallInteger('count');
            $t->unsignedSmallInteger('weight')->default(1);
        });

        Schema::create('assignments', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('question_set_id')->constrained('question_sets');
            $t->foreignUlid('set_version_id')->constrained('question_set_versions');
            $t->foreignUlid('assigned_by')->constrained('users');
            $t->foreignUlid('classroom_id')->nullable()->constrained('classrooms');
            $t->string('kind', 16)->default('tutoring'); // tutoring|school|home_practice|self_practice|exam_pack
            $t->string('title');
            $t->string('mode', 12)->default('simulation'); // learning|simulation
            $t->timestamp('opens_at')->nullable();
            $t->timestamp('due_at')->nullable();
            $t->unsignedTinyInteger('max_attempts')->default(1);
            $t->unsignedSmallInteger('late_tolerance_minutes')->default(0);
            $t->string('release_policy', 16)->default('after_submit'); // immediate|after_submit|after_due|manual
            $t->timestamp('results_released_at')->nullable();
            $t->string('grade_snapshot', 16)->nullable();
            $t->string('subject_snapshot', 64)->nullable();
            $t->timestamps();
            $t->index(['classroom_id', 'opens_at']);
        });

        Schema::create('assignment_targets', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $t->foreignUlid('student_user_id')->constrained('users');
            $t->unsignedSmallInteger('extra_time_minutes')->default(0);
            $t->unique(['assignment_id', 'student_user_id']);
        });

        Schema::create('attempts', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('assignment_id')->constrained('assignments');
            $t->foreignUlid('user_id')->constrained('users');
            $t->unsignedTinyInteger('attempt_no')->default(1);
            $t->string('mode', 12);
            $t->string('status', 12)->default('in_progress'); // in_progress|submitted
            $t->timestamp('started_at');
            $t->timestamp('submitted_at')->nullable();
            $t->json('item_order')->nullable();
            $t->unsignedInteger('raw_score')->default(0);
            $t->unsignedInteger('max_score')->default(0);
            $t->decimal('score_pct', 5, 2)->nullable();
            $t->decimal('final_score_pct', 5, 2)->nullable();
            $t->unsignedInteger('duration_seconds')->nullable();
            $t->timestamps();
            $t->unique(['assignment_id', 'user_id', 'attempt_no']);
            $t->index(['user_id', 'assignment_id', 'started_at']);
        });

        Schema::create('attempt_answers', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('attempt_id')->constrained('attempts')->cascadeOnDelete();
            $t->foreignId('set_item_id')->constrained('question_set_items');
            $t->foreignUlid('question_version_id')->constrained('question_versions');
            $t->json('answer_snapshot')->nullable();
            $t->boolean('is_correct')->nullable();
            $t->unsignedSmallInteger('score')->default(0);
            $t->unsignedInteger('client_seq')->default(0);
            $t->string('idempotency_key', 120)->nullable();
            $t->timestamp('saved_at');
            $t->timestamps();
            $t->unique(['attempt_id', 'set_item_id']);
        });

        Schema::create('grade_moderations', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('attempt_id')->constrained('attempts');
            $t->decimal('old_score_pct', 5, 2);
            $t->decimal('new_score_pct', 5, 2);
            $t->text('reason');
            $t->foreignUlid('actor_id')->constrained('users');
            $t->timestamps();
        });

        Schema::create('result_releases', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('assignment_id')->constrained('assignments');
            $t->foreignUlid('released_by')->constrained('users');
            $t->timestamp('released_at');
        });

        Schema::create('tutoring_feedback', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('classroom_id')->constrained('classrooms');
            $t->foreignUlid('student_user_id')->constrained('users');
            $t->foreignUlid('teacher_id')->constrained('users');
            $t->foreignUlid('attempt_id')->nullable()->constrained('attempts');
            $t->text('body');
            $t->timestamps();
        });

        // ───────────── Belajar ─────────────
        Schema::create('topic_mastery', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('topic_id')->constrained('topics');
            $t->foreignId('subject_id')->constrained('subjects');
            $t->unsignedInteger('answered')->default(0);
            $t->unsignedInteger('correct')->default(0);
            $t->unsignedSmallInteger('attempts_count')->default(0);
            $t->decimal('mastery_pct', 5, 2)->default(0);
            $t->timestamp('last_practiced_at')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'topic_id']);
        });

        Schema::create('recommendations', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('topic_id')->constrained('topics');
            $t->string('reason');
            $t->string('status', 12)->default('open'); // open|done|dismissed
            $t->timestamp('recheck_after')->nullable();
            $t->timestamps();
        });

        Schema::create('study_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignUlid('planned_by')->nullable()->constrained('users');
            $t->foreignId('subject_id')->nullable()->constrained('subjects');
            $t->string('title');
            $t->timestamp('planned_at')->nullable();
            $t->unsignedSmallInteger('planned_minutes')->default(30);
            $t->unsignedSmallInteger('actual_minutes')->nullable();
            $t->string('status', 12)->default('planned'); // planned|done|missed
            $t->timestamps();
        });

        Schema::create('user_notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignUlid('from_user_id')->nullable()->constrained('users');
            $t->string('title');
            $t->text('body')->nullable();
            $t->string('url')->nullable();
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'read_at']);
        });

        // ───────────── Membership ─────────────
        Schema::create('membership_plans', function (Blueprint $t) {
            $t->id();
            $t->string('plan_code', 32)->unique();
            $t->string('role', 12); // student|teacher
            $t->string('name');
            $t->text('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('is_free')->default(false);
            $t->timestamps();
        });

        Schema::create('plan_versions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('plan_id')->constrained('membership_plans');
            $t->unsignedSmallInteger('version_no');
            $t->unsignedBigInteger('price_minor')->default(0);
            $t->string('currency', 3)->default('IDR');
            $t->unsignedSmallInteger('duration_days')->default(30);
            $t->string('renewal_rule', 24)->default('manual');
            $t->string('terms_version', 16);
            $t->json('features')->nullable();
            $t->boolean('is_current')->default(true);
            $t->boolean('is_sample')->default(true);
            $t->timestamp('effective_from');
            $t->timestamps();
            $t->unique(['plan_id', 'version_no']);
        });

        Schema::create('plan_entitlements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('plan_version_id')->constrained('plan_versions')->cascadeOnDelete();
            $t->string('key', 48); // max_classrooms, max_members, max_sets, practice_per_day, analytics, reports
            $t->integer('value'); // -1 = tanpa batas
            $t->unique(['plan_version_id', 'key']);
        });

        Schema::create('referral_codes', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('teacher_id')->constrained('users');
            $t->string('code', 16)->unique();
            $t->string('status', 12)->default('active');
            $t->timestamp('revoked_at')->nullable();
            $t->timestamps();
        });

        Schema::create('referral_attributions', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('student_user_id')->unique()->constrained('users');
            $t->foreignUlid('teacher_id')->constrained('users');
            $t->foreignId('referral_code_id')->constrained('referral_codes');
            $t->string('source', 24); // registration|invitation
            $t->foreignId('rule_id')->constrained('incentive_rules');
            $t->timestamp('attributed_at');
            $t->timestamps();
        });

        // ───────────── Pembayaran dan insentif ─────────────
        Schema::create('orders', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->string('number', 24)->unique();
            $t->foreignUlid('buyer_user_id')->constrained('users');
            $t->foreignUlid('beneficiary_user_id')->constrained('users');
            $t->string('status', 20)->default('pending_payment'); // pending_payment|paid|failed|refunded|partially_refunded|cancelled|expired
            $t->unsignedBigInteger('total_minor');
            $t->string('currency', 3)->default('IDR');
            $t->string('provider', 24);
            $t->string('provider_ref', 64)->nullable();
            $t->boolean('is_test')->default(false);
            $t->string('idempotency_key', 120)->unique();
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
            $t->index(['status', 'paid_at']);
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('order_id')->constrained('orders');
            $t->string('item_type', 20); // membership|tutoring_access
            $t->foreignId('plan_version_id')->nullable()->constrained('plan_versions');
            $t->foreignUlid('tutoring_offer_id')->nullable()->constrained('tutoring_offers');
            $t->string('description');
            $t->unsignedBigInteger('amount_minor');
            $t->boolean('is_renewal')->default(false);
            $t->foreignId('referral_attribution_id')->nullable()->constrained('referral_attributions');
            $t->foreignUlid('teacher_id')->nullable()->constrained('users'); // pemilik les (bagi hasil)
            $t->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('user_id')->constrained('users'); // pemilik akun/penerima manfaat
            $t->foreignUlid('buyer_user_id')->nullable()->constrained('users');
            $t->foreignId('plan_version_id')->constrained('plan_versions');
            $t->foreignUlid('order_item_id')->nullable()->unique()->constrained('order_items');
            $t->string('status', 16); // pending_payment|active|past_due|expired|cancelled|refunded
            $t->timestamp('starts_at')->nullable();
            $t->timestamp('ends_at')->nullable();
            $t->timestamp('cancelled_at')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'status']);
        });

        Schema::create('tutoring_access_grants', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('offer_id')->constrained('tutoring_offers');
            $t->foreignUlid('student_user_id')->constrained('users');
            $t->foreignUlid('classroom_id')->nullable()->constrained('classrooms');
            $t->foreignUlid('order_item_id')->nullable()->unique()->constrained('order_items');
            $t->string('source', 16); // free|order|teacher_invite
            $t->timestamp('starts_at');
            $t->timestamp('ends_at')->nullable();
            $t->string('status', 12)->default('active'); // active|expired|revoked|refunded
            $t->timestamps();
        });

        Schema::create('payment_events', function (Blueprint $t) {
            $t->id();
            $t->string('payment_provider', 24);
            $t->string('provider_event_id', 96);
            $t->string('type', 32);
            $t->foreignUlid('order_id')->nullable()->constrained('orders');
            $t->json('payload');
            $t->boolean('signature_valid');
            $t->string('outcome', 24)->nullable();
            $t->timestamp('processed_at')->nullable();
            $t->timestamps();
            $t->unique(['payment_provider', 'provider_event_id']);
        });

        Schema::create('refunds', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('order_id')->constrained('orders');
            $t->foreignUlid('order_item_id')->constrained('order_items');
            $t->unsignedBigInteger('amount_minor');
            $t->text('reason');
            $t->string('status', 12)->default('requested'); // requested|processed|rejected
            $t->foreignUlid('requested_by')->constrained('users');
            $t->foreignUlid('approved_by')->nullable()->constrained('users');
            $t->string('provider_ref', 64)->nullable();
            $t->timestamp('processed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('teacher_earnings', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('teacher_id')->constrained('users');
            $t->foreignUlid('order_item_id')->constrained('order_items');
            $t->string('earning_type', 32); // referral_commission|tutoring_revenue_share
            $t->foreignId('rule_id')->constrained('incentive_rules');
            $t->unsignedBigInteger('basis_minor');
            $t->unsignedBigInteger('platform_minor')->default(0);
            $t->unsignedBigInteger('amount_minor');
            $t->string('status', 12)->default('pending'); // pending|available|paid|reversed
            $t->timestamp('available_at');
            $t->timestamps();
            $t->unique(['order_item_id', 'earning_type', 'teacher_id']);
        });

        Schema::create('payout_destinations', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('teacher_id')->constrained('users');
            $t->string('bank_name');
            $t->string('account_holder');
            $t->string('account_last4', 4);
            $t->text('account_encrypted');
            $t->timestamp('verified_at')->nullable();
            $t->timestamps();
        });

        Schema::create('payout_requests', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('teacher_id')->constrained('users');
            $t->foreignId('destination_id')->constrained('payout_destinations');
            $t->unsignedBigInteger('amount_minor');
            $t->string('status', 12)->default('requested'); // requested|approved|paid|rejected
            $t->string('idempotency_key', 120)->unique();
            $t->foreignUlid('approved_by')->nullable()->constrained('users');
            $t->timestamp('approved_at')->nullable();
            $t->timestamp('paid_at')->nullable();
            $t->string('proof_ref')->nullable();
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::create('earning_ledger_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('teacher_id')->constrained('users');
            $t->foreignUlid('earning_id')->nullable()->constrained('teacher_earnings');
            $t->foreignUlid('payout_request_id')->nullable()->constrained('payout_requests');
            $t->string('entry_type', 16); // accrual|release|payout_hold|payout_paid|payout_release|reversal|adjustment
            $t->string('bucket', 12); // pending|available|processing|paid|reversed
            $t->bigInteger('amount_minor'); // bertanda; ledger append-only
            $t->string('memo');
            $t->foreignUlid('actor_id')->nullable()->constrained('users');
            $t->timestamp('created_at');
            $t->index(['teacher_id', 'bucket']);
        });

        Schema::create('payout_items', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('payout_request_id')->constrained('payout_requests');
            $t->foreignUlid('earning_id')->nullable()->constrained('teacher_earnings');
            $t->unsignedBigInteger('amount_minor');
        });

        Schema::create('payout_events', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('payout_request_id')->constrained('payout_requests');
            $t->string('type', 16);
            $t->foreignUlid('actor_id')->nullable()->constrained('users');
            $t->text('note')->nullable();
            $t->timestamp('created_at');
        });

        Schema::create('payment_reconciliations', function (Blueprint $t) {
            $t->id();
            $t->string('payment_provider', 24);
            $t->date('period_date');
            $t->unsignedInteger('orders_count');
            $t->unsignedBigInteger('amount_minor');
            $t->unsignedInteger('mismatches')->default(0);
            $t->foreignUlid('created_by')->nullable()->constrained('users');
            $t->timestamps();
        });

        // ───────────── Operasi ─────────────
        Schema::create('import_batches', function (Blueprint $t) {
            $t->ulid('id')->primary();
            $t->foreignUlid('user_id')->constrained('users');
            $t->string('format', 8); // csv|json
            $t->string('filename');
            $t->string('file_hash', 64);
            $t->string('stored_path')->nullable();
            $t->string('status', 16); // previewed|queued|processing|completed|failed|rolled_back
            $t->json('counts')->nullable();
            $t->timestamp('confirmed_at')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamp('rolled_back_at')->nullable();
            $t->timestamps();
        });

        Schema::create('import_rows', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('batch_id')->constrained('import_batches')->cascadeOnDelete();
            $t->unsignedInteger('row_no');
            $t->string('external_id', 96)->nullable();
            $t->string('action', 8); // create|update|skip|error
            $t->string('result', 12)->nullable(); // created|updated|skipped|failed|rolled_back|archived
            $t->foreignUlid('question_id')->nullable()->constrained('questions');
            $t->foreignUlid('question_version_id')->nullable()->constrained('question_versions');
            $t->json('errors')->nullable();
            $t->json('preview')->nullable();
            $t->json('payload')->nullable();
            $t->index(['batch_id', 'row_no']);
        });

        Schema::create('audit_events', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('actor_id')->nullable()->constrained('users');
            $t->string('action', 64);
            $t->string('entity_type', 48)->nullable();
            $t->string('entity_id', 64)->nullable();
            $t->json('meta')->nullable();
            $t->string('ip', 45)->nullable();
            $t->timestamp('created_at');
            $t->index(['entity_type', 'entity_id']);
            $t->index('created_at');
        });

        Schema::create('content_rights', function (Blueprint $t) {
            $t->id();
            $t->string('entity_type', 32);
            $t->string('entity_id', 26);
            $t->string('status', 12);
            $t->text('note')->nullable();
            $t->timestamps();
        });

        Schema::create('exports', function (Blueprint $t) {
            $t->id();
            $t->foreignUlid('user_id')->constrained('users');
            $t->string('kind', 32);
            $t->json('filters')->nullable();
            $t->unsignedInteger('rows')->default(0);
            $t->timestamps();
        });

        Schema::create('feature_flags', function (Blueprint $t) {
            $t->id();
            $t->string('key', 48)->unique();
            $t->boolean('enabled')->default(false);
            $t->string('note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        $tables = ['feature_flags', 'exports', 'content_rights', 'audit_events', 'import_rows', 'import_batches',
            'payment_reconciliations', 'payout_events', 'payout_items', 'earning_ledger_entries', 'payout_requests',
            'payout_destinations', 'teacher_earnings', 'refunds', 'payment_events', 'tutoring_access_grants',
            'subscriptions', 'order_items', 'orders', 'referral_attributions', 'referral_codes', 'plan_entitlements',
            'plan_versions', 'membership_plans', 'user_notifications', 'study_sessions', 'recommendations',
            'topic_mastery', 'tutoring_feedback', 'result_releases', 'grade_moderations', 'attempt_answers', 'attempts',
            'assignment_targets', 'assignments', 'assessment_blueprint_rows', 'question_set_items',
            'question_set_versions', 'question_sets', 'question_flags', 'reference_book_downloads', 'reference_books', 'media_assets', 'question_exam_focus_map',
            'question_topic_map', 'question_tags', 'question_reviews', 'question_provenance', 'question_explanations',
            'question_answer_keys', 'question_options', 'question_versions', 'questions', 'stimuli',
            'source_rights_reviews', 'official_exam_archives', 'question_sources', 'student_learning_plans',
            'tutoring_inquiries', 'guardian_links', 'student_activations', 'account_invitations',
            'classroom_memberships', 'classrooms', 'tutoring_offer_grades', 'tutoring_offers', 'incentive_rules',
            'exam_focus_subjects', 'exam_focus_frameworks', 'tka_subject_components', 'tka_frameworks',
            'learning_outcomes', 'topics', 'subject_offerings', 'subjects', 'curricula', 'account_verifications',
            'academic_years', 'teacher_school_affiliations', 'teacher_profiles', 'student_profiles', 'schools',
            'grades', 'education_levels', 'user_roles', 'roles', 'tenants'];
        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }
    }
};
