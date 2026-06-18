<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kurir extends Model
{
    use HasFactory;

    protected $table = 'kurirs';

    protected $fillable = [
        'nama',
        'telepon',
        'email',
        'alamat',
        'level',
        'status',
        'jenis_kendaraan',
        'plat_kendaraan',
        'foto',
        'last_location_lat',
        'last_location_lng',
        'total_pengantaran',
        'rating',
        'is_online',
    ];

    protected $casts = [
        'level' => 'integer',
        'last_location_lat' => 'float',
        'last_location_lng' => 'float',
        'rating' => 'float',
        'is_online' => 'boolean',
        'total_pengantaran' => 'integer',
    ];
}