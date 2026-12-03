<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiGarageManagerDiary extends Model
{
    protected $table = 'b0743_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'witness_name', 'minutes_spent', 'public_flag', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
