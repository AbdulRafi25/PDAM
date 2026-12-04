<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit()
    {
        $profil = ProfilPerusahaan::first() ?? new ProfilPerusahaan();

        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_perusahaan' => 'required|string|max:255',
            'tentang' => 'required|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'jam_layanan' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'tentang.required' => 'Deskripsi perusahaan wajib diisi.',
            'visi.required' => 'Visi wajib diisi.',
            'misi.required' => 'Misi wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'telepon.required' => 'Telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'jam_layanan.required' => 'Jam layanan wajib diisi.',
            'logo.image' => 'Logo harus berupa gambar.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ]);

        $profil = ProfilPerusahaan::first();

        $data = [
            'nama_perusahaan' => $request->nama_perusahaan,
            'tentang' => $request->tentang,
            'visi' => $request->visi,
            'misi' => $request->misi,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'email' => $request->email,
            'jam_layanan' => $request->jam_layanan,
        ];

        if ($request->hasFile('logo')) {
            if ($profil && $profil->logo && str_starts_with($profil->logo, 'uploads/') && file_exists(public_path($profil->logo))) {
                unlink(public_path($profil->logo));
            }

            $file = $request->file('logo');
            $namaFile = time() . '_' . rand(100, 999) . '.' . $file->extension();
            $file->move(public_path('uploads/profil'), $namaFile);
            $data['logo'] = 'uploads/profil/' . $namaFile;
        }

        if ($profil) {
            $profil->update($data);
        } else {
            ProfilPerusahaan::create($data);
        }

        return redirect()->route('admin.profil.edit')->with('success', 'Profil perusahaan berhasil disimpan.');
    }
}
