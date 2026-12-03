<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerialNumberManagerSupply extends Model
{
    protected $table = 'b0212_supply';

    protected $fillable = ['item_name', 'pack_qty', 'preferred', 'min_order', 'contract_until', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
