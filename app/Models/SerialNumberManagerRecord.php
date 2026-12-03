<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerialNumberManagerRecord extends Model
{
    protected $table = 'b0212_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'opened_on', 'money_amount', 'source_name'];

    protected $casts = ['opened_on' => 'date', 'money_amount' => 'decimal:2'];
}
