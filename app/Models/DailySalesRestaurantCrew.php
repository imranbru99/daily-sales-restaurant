<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesRestaurantCrew extends Model
{
    protected $table = 'b0091_crew';

    protected $fillable = ['crew_name', 'hourly_rate', 'hired_on', 'active_crew', 'station_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
