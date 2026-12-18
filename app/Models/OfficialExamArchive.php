<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class OfficialExamArchive extends Model
{
    use HasUlids;

    protected $table = 'official_exam_archives';
    protected $guarded = [];
    protected $casts = ['accessed_at' => 'date'];
    public function subject() { return $this->belongsTo(Subject::class); }
    public function level() { return $this->belongsTo(EducationLevel::class, 'level_id'); }
    public function rightsReviews() { return $this->hasMany(SourceRightsReview::class, 'archive_id')->latest(); }
    public function latestRights() { return $this->hasOne(SourceRightsReview::class, 'archive_id')->latestOfMany(); }
}
