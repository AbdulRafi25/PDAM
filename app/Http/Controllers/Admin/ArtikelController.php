<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Artikel::query();

        if ($search) {
            $query->where('judul', 'like', '%' . $search . '%');
        }

        $artikels = $query->latest()->paginate(10)->withQueryString();

        return view('admin.artikel.index', compact('artikels', 'search'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'status' => 'required|in:draft,terbit',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'judul.required' => 'Judul artikel wajib diisi.',
            'isi.required' => 'Isi artikel wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $slug = Str::slug($request->judul);
        if (Artikel::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }

        $gambar = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $namaFile = time() . '_' . rand(100, 999) . '.' . $file->extension();
            $file->move(public_path('uploads/artikel'), $namaFile);
            $gambar = 'uploads/artikel/' . $namaFile;
        }

        Artikel::create([
            'judul' => $request->judul,
            'slug' => $slug,
            'isi' => $request->isi,
            'status' => $request->status,
            'gambar' => $gambar,
        ]);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'status' => 'required|in:draft,terbit',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'judul.required' => 'Judul artikel wajib diisi.',
            'isi.required' => 'Isi artikel wajib diisi.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $data = [
            'judul' => $request->judul,
            'isi' => $request->isi,
            'status' => $request->status,
        ];

        if ($artikel->judul != $request->judul) {
            $slug = Str::slug($request->judul);
            if (Artikel::where('slug', $slug)->where('id', '!=', $artikel->id)->exists()) {
                $slug = $slug . '-' . time();
            }
            $data['slug'] = $slug;
        }

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar && str_starts_with($artikel->gambar, 'uploads/') && file_exists(public_path($artikel->gambar))) {
                unlink(public_path($artikel->gambar));
            }

            $file = $request->file('gambar');
            $namaFile = time() . '_' . rand(100, 999) . '.' . $file->extension();
            $file->move(public_path('uploads/artikel'), $namaFile);
            $data['gambar'] = 'uploads/artikel/' . $namaFile;
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(Artikel $artikel)
    {
        if ($artikel->gambar && str_starts_with($artikel->gambar, 'uploads/') && file_exists(public_path($artikel->gambar))) {
            unlink(public_path($artikel->gambar));
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
