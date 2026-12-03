<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerAutoParty extends Model
{
    protected $table = 'b0740_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'channel_name', 'quantity_count', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'approved_flag' => 'boolean'];
}
