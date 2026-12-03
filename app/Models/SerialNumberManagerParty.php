<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerialNumberManagerParty extends Model
{
    protected $table = 'b0212_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'due_on', 'handler_name', 'sequence_no'];

    protected $casts = ['due_on' => 'date'];
}
