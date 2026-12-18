<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EarningLedgerEntry extends Model
{
    protected $table = 'earning_ledger_entries';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['created_at' => 'datetime'];
    public function earning() { return $this->belongsTo(TeacherEarning::class, 'earning_id'); }
}
