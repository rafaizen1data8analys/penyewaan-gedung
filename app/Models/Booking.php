<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Lantai;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'gedung_id',
        'lantai_id',
        'tanggal',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gedung()
    {
        return $this->belongsTo(Gedung::class);
    }

    public function lantai()
    {
        return $this->belongsTo(Lantai::class);
    }
}
