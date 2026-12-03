<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralTrackerOpsRecord extends Model
{
    protected $table = 'b0330_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'priority_band', 'handler_name', 'source_name'];

    protected $casts = ['fee_amount' => 'decimal:2'];
}
