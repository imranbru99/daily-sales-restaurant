<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesRestaurantRecord extends Model
{
    protected $table = 'b0091_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'opened_on', 'location_name', 'money_amount'];

    protected $casts = ['opened_on' => 'date', 'money_amount' => 'decimal:2'];
}
