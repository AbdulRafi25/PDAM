<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function layanan(Request $request)
    {
        $status = $request->query('status');

        $query = Layanan::query();

        if ($status == 'aktif' || $status == 'nonaktif') {
            $query->where('status', $status);
        }

        $layanans = $query->orderBy('kategori')->orderBy('nama_layanan')->get();
        $profil = ProfilPerusahaan::first();
        $admin = $request->session()->get('admin_name');

        $pdf = Pdf::loadView('admin.laporan.layanan', compact('layanans', 'profil', 'status', 'admin'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-layanan-' . date('Ymd-His') . '.pdf');
    }
}
