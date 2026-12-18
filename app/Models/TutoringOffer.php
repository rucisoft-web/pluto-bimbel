<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class TutoringOffer extends Model
{
    use HasUlids;

    protected $table = 'tutoring_offers';
    protected $guarded = [];
    protected $casts = ['is_paid' => 'boolean', 'published_at' => 'datetime'];
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function grades() { return $this->belongsToMany(Grade::class, 'tutoring_offer_grades', 'offer_id', 'grade_id')->orderBy('number'); }
    public function classrooms() { return $this->hasMany(Classroom::class, 'tutoring_offer_id'); }
    public function inquiries() { return $this->hasMany(TutoringInquiry::class, 'offer_id'); }
    public function grants() { return $this->hasMany(TutoringAccessGrant::class, 'offer_id'); }
    public function rule() { return $this->belongsTo(IncentiveRule::class, 'revenue_share_rule_id'); }
    public function gradeLabel(): string { $g = $this->grades->pluck('number'); return $g->isEmpty() ? '-' : ($g->min() == $g->max() ? 'Kelas '.$g->min() : 'Kelas '.$g->min().'–'.$g->max()); }
    public function activeCount(): int { return ClassroomMembership::whereIn('classroom_id', $this->classrooms()->pluck('id'))->where('status', 'active')->count(); }
}
