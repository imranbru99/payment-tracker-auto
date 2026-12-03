<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerAutoDiary extends Model
{
    protected $table = 'b0740_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'entry_body', 'severity', 'public_flag', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
