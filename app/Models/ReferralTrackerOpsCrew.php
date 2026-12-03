<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralTrackerOpsCrew extends Model
{
    protected $table = 'b0330_crew';

    protected $fillable = ['station_name', 'review_on', 'overtime_ok', 'crew_note', 'shift_name', 'hired_on'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean', 'hired_on' => 'date'];
}
