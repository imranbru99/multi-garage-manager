<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiGarageManagerCrew extends Model
{
    protected $table = 'b0743_crew';

    protected $fillable = ['role_title', 'review_on', 'overtime_ok', 'badge_code', 'crew_note', 'emergency_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
