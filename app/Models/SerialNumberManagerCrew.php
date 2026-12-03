<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SerialNumberManagerCrew extends Model
{
    protected $table = 'b0212_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'hired_on', 'skill_name', 'crew_note', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
