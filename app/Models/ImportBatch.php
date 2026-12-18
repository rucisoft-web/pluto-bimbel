<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class ImportBatch extends Model
{
    use HasUlids;

    protected $table = 'import_batches';
    protected $guarded = [];
    protected $casts = ['counts' => 'array', 'confirmed_at' => 'datetime', 'completed_at' => 'datetime', 'rolled_back_at' => 'datetime'];
    public function rows() { return $this->hasMany(ImportRow::class, 'batch_id')->orderBy('row_no'); }
    public function user() { return $this->belongsTo(User::class); }
}
