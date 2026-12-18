<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class QuestionSet extends Model
{
    use HasUlids;

    protected $table = 'question_sets';
    protected $guarded = [];
    public function owner() { return $this->belongsTo(User::class, 'owner_teacher_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function grade() { return $this->belongsTo(Grade::class); }
    public function level() { return $this->belongsTo(EducationLevel::class, 'level_id'); }
    public function versions() { return $this->hasMany(QuestionSetVersion::class)->orderBy('version_no'); }
    public function currentVersion() { return $this->belongsTo(QuestionSetVersion::class, 'current_version_id'); }
    public function assignments() { return $this->hasMany(Assignment::class); }
    public function blueprint() { return $this->hasMany(AssessmentBlueprintRow::class); }
    public function purposeLabel(): string { return ['diagnostic' => 'Diagnostik', 'practice' => 'Latihan', 'homework' => 'PR', 'quiz' => 'Kuis', 'remedial' => 'Remedial', 'test_prep' => 'Persiapan tes', 'school_test' => 'Asesmen sekolah'][$this->purpose] ?? $this->purpose; }
}
