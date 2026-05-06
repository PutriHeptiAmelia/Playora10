<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisOlahraga extends Model
{
    protected $table = 'jenis_olahraga';

    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    // Satu jenis olahraga bisa punya banyak lapangan
    public function lapangan()
    {
        return $this->hasMany(Lapangan::class);
    }
}