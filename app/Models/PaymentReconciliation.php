<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentReconciliation extends Model
{
    protected $table = 'payment_reconciliations';
    protected $guarded = [];
    protected $casts = ['period_date' => 'date'];
}
