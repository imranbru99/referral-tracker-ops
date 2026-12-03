<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralTrackerOpsCash extends Model
{
    protected $table = 'b0330_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'issued_on', 'tax_amount', 'paid_amount', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
