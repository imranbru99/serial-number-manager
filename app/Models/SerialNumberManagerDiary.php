<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerialNumberManagerDiary extends Model
{
    protected $table = 'b0212_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'closed_flag', 'minutes_spent', 'diary_note', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'happened_on' => 'date'];
}
