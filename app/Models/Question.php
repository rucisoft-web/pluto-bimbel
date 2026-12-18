<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasUlids, SoftDeletes;

    protected $table = 'questions';
    protected $guarded = [];
    public function versions() { return $this->hasMany(QuestionVersion::class)->orderBy('version_no'); }
    public function currentVersion() { return $this->belongsTo(QuestionVersion::class, 'current_version_id'); }
    public function publishedVersion() { return $this->belongsTo(QuestionVersion::class, 'published_version_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function grade() { return $this->belongsTo(Grade::class); }
    public function level() { return $this->belongsTo(EducationLevel::class, 'level_id'); }
    public function topic() { return $this->belongsTo(Topic::class); }
    public function curriculum() { return $this->belongsTo(Curriculum::class); }
    public function source() { return $this->belongsTo(QuestionSource::class, 'source_id'); }
    public function owner() { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function reviews() { return $this->hasMany(QuestionReview::class)->latest(); }
    public function tags() { return $this->hasMany(QuestionTag::class); }
    public function usableVersionId(): ?string { return $this->published_version_id ?: (in_array($this->status, ['approved', 'published']) ? $this->current_version_id : null); }
}
