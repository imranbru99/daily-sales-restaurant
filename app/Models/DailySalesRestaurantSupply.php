<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesRestaurantSupply extends Model
{
    protected $table = 'b0091_supply';

    protected $fillable = ['supplier_name', 'pack_qty', 'next_delivery', 'min_order', 'contract_until', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
