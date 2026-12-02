<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesRestaurantCash extends Model
{
    protected $table = 'b0091_cash';

    protected $fillable = ['money_title', 'due_on', 'net_amount', 'paid_amount', 'currency_code', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
