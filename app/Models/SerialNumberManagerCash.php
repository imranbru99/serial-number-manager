<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerialNumberManagerCash extends Model
{
    protected $table = 'b0212_cash';

    protected $fillable = ['payer_name', 'due_on', 'net_amount', 'reference_code', 'chase_on', 'currency_code'];

    protected $casts = ['due_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date'];
}
