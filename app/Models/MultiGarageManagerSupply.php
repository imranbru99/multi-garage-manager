<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiGarageManagerSupply extends Model
{
    protected $table = 'b0743_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'last_cost', 'contact_name', 'warehouse_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
