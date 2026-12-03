<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerAutoRecord extends Model
{
    protected $table = 'b0740_record';

    protected $fillable = ['job_card', 'plate_no', 'opened_on', 'external_ref', 'renewal_on', 'source_name'];

    protected $casts = ['opened_on' => 'date', 'renewal_on' => 'date'];
}
