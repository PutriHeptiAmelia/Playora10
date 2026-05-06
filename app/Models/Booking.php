<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = [
        'user_id',
        'lapangan_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'durasi_jam',
        'total_harga',
        'status',
    ];

    // Booking ini milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Booking ini untuk satu lapangan
    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class);
    }

    // Satu booking punya satu pembayaran
    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}