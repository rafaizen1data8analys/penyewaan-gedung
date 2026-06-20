<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lantai extends Model
{
    protected $fillable = [
        'gedung_id',
        'nama',
        'nomor_lantai',
        'harga',
        'kapasitas',
        'deskripsi',
        'status',
        'foto1',
        'foto2',
        'foto3'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function gedung()
    {
        return $this->belongsTo(Gedung::class);
    }

    public function fasilitas()
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'lantai_fasilitas'
        );
    }
}
