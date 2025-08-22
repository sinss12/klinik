<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

   protected $fillable = [
    'code',
    'name',
    'category',
    'description',
    'price',
    'duration',
    'status',
];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2'
    ];

    // Scope untuk layanan aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'Aktif');
    }

    // Scope untuk kategori tertentu
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Accessor untuk format harga
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    // Accessor untuk durasi dengan format
    public function getFormattedDurationAttribute()
    {
        return $this->duration . ' menit';
    }

    // Method untuk mendapatkan badge status
    public function getStatusBadgeAttribute()
    {
        return $this->status == 'Aktif' ? 'bg-success' : 'bg-secondary';
    }
    
}