<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailySalesRestaurantDiary extends Model
{
    protected $table = 'b0091_diary';

    protected $fillable = ['entry_title', 'owner_name', 'witness_name', 'attachment_ref', 'next_step', 'diary_note'];

    protected $casts = [];
}
