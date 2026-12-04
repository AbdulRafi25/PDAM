<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Layanan::query();

        if ($search) {
            $query->where('nama_layanan', 'like', '%' . $search . '%')
                ->orWhere('kategori', 'like', '%' . $search . '%');
        }

        $layanans = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.layanan.index', compact('layanans', 'search'));
    }

    public function create()
    {
        return view('admin.layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'tarif' => 'required|integer|min:0',
            'estimasi_waktu' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'kategori.required' => 'Kategori wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'tarif.required' => 'Tarif wajib diisi.',
            'tarif.integer' => 'Tarif harus berupa angka.',
            'estimasi_waktu.required' => 'Estimasi waktu wajib diisi.',
            'gambar.required' => 'Gambar layanan wajib diupload.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $file = $request->file('gambar');
        $namaFile = time() . '_' . rand(100, 999) . '.' . $file->extension();
        $file->move(public_path('uploads/layanan'), $namaFile);

        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'tarif' => $request->tarif,
            'estimasi_waktu' => $request->estimasi_waktu,
            'status' => $request->status,
            'gambar' => 'uploads/layanan/' . $namaFile,
        ]);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'tarif' => 'required|integer|min:0',
            'estimasi_waktu' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nama_layanan.required' => 'Nama layanan wajib diisi.',
            'kategori.required' => 'Kategori wajib diisi.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'tarif.required' => 'Tarif wajib diisi.',
            'tarif.integer' => 'Tarif harus berupa angka.',
            'estimasi_waktu.required' => 'Estimasi waktu wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data = [
            'nama_layanan' => $request->nama_layanan,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'tarif' => $request->tarif,
            'estimasi_waktu' => $request->estimasi_waktu,
            'status' => $request->status,
        ];

        if ($request->hasFile('gambar')) {
            if ($layanan->gambar && str_starts_with($layanan->gambar, 'uploads/') && file_exists(public_path($layanan->gambar))) {
                unlink(public_path($layanan->gambar));
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . rand(100, 999) . '.' . $file->extension();
            $file->move(public_path('uploads/layanan'), $namaFile);
            $data['gambar'] = 'uploads/layanan/' . $namaFile;
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil diubah.');
    }

    public function destroy(Layanan $layanan)
    {
        if ($layanan->gambar && str_starts_with($layanan->gambar, 'uploads/') && file_exists(public_path($layanan->gambar))) {
            unlink(public_path($layanan->gambar));
        }

        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Data layanan berhasil dihapus.');
    }
}
