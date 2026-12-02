<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesRestaurantParty extends Model
{
    protected $table = 'b0091_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'house_account', 'opened_on', 'external_ref'];

    protected $casts = ['house_account' => 'boolean', 'opened_on' => 'date'];
}
