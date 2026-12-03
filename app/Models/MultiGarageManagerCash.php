<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiGarageManagerCash extends Model
{
    protected $table = 'b0743_cash';

    protected $fillable = ['payer_name', 'paid_amount', 'chase_on', 'receipt_sent', 'late_fee', 'money_note'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
