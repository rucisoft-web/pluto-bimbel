<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentBlueprintRow extends Model
{
    protected $table = 'assessment_blueprint_rows';
    protected $guarded = [];
    public $timestamps = false;
    public function topic() { return $this->belongsTo(Topic::class); }
}
