<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportRow extends Model
{
    protected $table = 'import_rows';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['errors' => 'array', 'preview' => 'array', 'payload' => 'array'];
}
