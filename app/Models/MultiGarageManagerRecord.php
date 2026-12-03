<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiGarageManagerRecord extends Model
{
    protected $table = 'b0743_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'priority_band', 'money_amount', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'money_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
