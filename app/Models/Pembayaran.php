<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'booking_id',
        'jumlah',
        'bukti_bayar',
        'status',
        'confirmed_at',
    ];

    // Pembayaran ini milik satu booking
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}