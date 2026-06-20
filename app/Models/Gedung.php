<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Lantai;

class Gedung extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'kapasitas',
        'deskripsi',
        'foto'
    ];

    public function lantais()
    {
        return $this->hasMany(Lantai::class);
    }
}