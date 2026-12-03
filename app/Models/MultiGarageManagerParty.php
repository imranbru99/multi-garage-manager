<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiGarageManagerParty extends Model
{
    protected $table = 'b0743_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'channel_name', 'balance_due', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'balance_due' => 'decimal:2', 'approved_flag' => 'boolean'];
}
