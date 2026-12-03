<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerAutoSupply extends Model
{
    protected $table = 'b0740_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'last_cost', 'next_delivery', 'quality_ok', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
