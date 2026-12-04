<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $table = 'profil_perusahaans';

    protected $fillable = [
        'nama_perusahaan',
        'tentang',
        'visi',
        'misi',
        'alamat',
        'telepon',
        'email',
        'jam_layanan',
        'logo',
    ];
}
