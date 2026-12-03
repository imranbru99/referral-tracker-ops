<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralTrackerOpsDiary extends Model
{
    protected $table = 'b0330_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'cost_impact', 'diary_note', 'happened_at', 'severity'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
