<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanans';

    protected $fillable = [
        'nama_layanan',
        'kategori',
        'deskripsi',
        'tarif',
        'estimasi_waktu',
        'gambar',
        'status',
    ];

    public function getTarifRupiahAttribute(): string
    {
        return $this->tarif > 0
            ? 'Rp ' . number_format($this->tarif, 0, ',', '.')
            : 'Gratis';
    }
}
