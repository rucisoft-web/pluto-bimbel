<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasUlids;

    protected $table = 'schools';
    protected $guarded = [];
    public function tenant() { return $this->belongsTo(Tenant::class); }
}
