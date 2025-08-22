<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'patient_name',
        'phone',
        'doctor_id',
        'polyclinic',
        'reservation_datetime',
        'status',
        'price',
    ];

    protected $casts = [
    'reservation_datetime' => 'datetime',
];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function polyclinic()
{
    return $this->belongsTo(Service::class, 'polyclinic'); // pastikan foreign key-nya benar
}

public function service()
{
    return $this->belongsTo(Service::class, 'polyclinic');
}


}
