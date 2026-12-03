<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerAutoCrew extends Model
{
    protected $table = 'b0740_crew';

    protected $fillable = ['role_title', 'active_crew', 'badge_code', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['active_crew' => 'boolean'];
}
