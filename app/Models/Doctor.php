<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
     protected $fillable = [
        'str_number', 'name', 'specialization', 'phone', 'email', 'schedule', 'status',
    ];

   protected $casts = [
    'schedules' => 'array',
    'status' => 'string',
];

}
