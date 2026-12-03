<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralTrackerOpsSupply extends Model
{
    protected $table = 'b0330_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'contact_name', 'contract_until', 'warehouse_name', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
