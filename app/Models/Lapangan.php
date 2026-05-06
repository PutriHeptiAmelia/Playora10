<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    protected $table = 'lapangan';

    protected $fillable = [
        'jenis_olahraga_id',
        'nama',
        'harga_per_jam',
        'status',
        'fasilitas',
    ];

    // Lapangan ini milik satu jenis olahraga
    public function jenisOlahraga()
    {
        return $this->belongsTo(JenisOlahraga::class);
    }

    // Satu lapangan bisa punya banyak booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}