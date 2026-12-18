<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class SourceRightsReview extends Model
{
    use HasUlids;

    protected $table = 'source_rights_reviews';
    protected $guarded = [];
    protected $casts = ['scope' => 'array', 'reviewed_at' => 'datetime'];
}
