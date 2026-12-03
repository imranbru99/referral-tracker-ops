<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralTrackerOpsParty extends Model
{
    protected $table = 'b0330_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'location_name', 'money_amount'];

    protected $casts = ['next_visit' => 'date', 'money_amount' => 'decimal:2'];
}
