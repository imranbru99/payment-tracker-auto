<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerAutoCash extends Model
{
    protected $table = 'b0740_cash';

    protected $fillable = ['payer_name', 'paid_amount', 'money_state', 'reference_code', 'receipt_sent', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
