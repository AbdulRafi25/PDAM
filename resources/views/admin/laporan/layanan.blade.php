<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Layanan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }
        .kop {
            text-align: center;
            border-bottom: 2px solid #0077b6;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .kop h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
            color: #023e8a;
        }
        .kop p {
            margin: 2px 0;
            color: #555;
            font-size: 10px;
        }
        .judul-laporan {
            text-align: center;
            margin-bottom: 14px;
        }
        .judul-laporan h3 {
            margin: 0 0 4px 0;
            font-size: 14px;
        }
        .judul-laporan p {
            margin: 0;
            color: #555;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #0077b6;
            color: #ffffff;
            padding: 7px 6px;
            border: 1px solid #0077b6;
            text-align: left;
        }
        td {
            padding: 6px;
            border: 1px solid #ccc;
            vertical-align: top;
        }
        tr:nth-child(even) td {
            background-color: #f4f9fc;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .ringkasan {
            margin-top: 12px;
            font-size: 10px;
            color: #444;
        }
        .ttd {
            margin-top: 32px;
            width: 220px;
            margin-left: auto;
            text-align: center;
        }
        .ttd .nama {
            margin-top: 55px;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h2>{{ strtoupper($profil->nama_perusahaan ?? 'PDAM Sinarmas') }}</h2>
        @if ($profil)
            <p>{{ $profil->alamat }}</p>
            <p>Telp. {{ $profil->telepon }} | Email: {{ $profil->email }}</p>
        @endif
    </div>

    <div class="judul-laporan">
        <h3>LAPORAN DATA LAYANAN</h3>
        <p>Tanggal cetak: {{ now()->translatedFormat('d F Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="28%">Nama Layanan</th>
                <th width="15%">Kategori</th>
                <th width="17%">Tarif</th>
                <th width="22%">Estimasi Waktu</th>
                <th width="13%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($layanans as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_layanan }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td class="text-right">{{ $item->tarif_rupiah }}</td>
                    <td>{{ $item->estimasi_waktu }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="ringkasan">
        Total data: {{ $layanans->count() }} layanan
        (Aktif: {{ $layanans->where('status', 'aktif')->count() }},
        Nonaktif: {{ $layanans->where('status', 'nonaktif')->count() }})
    </p>

    <div class="ttd">
        <p>Tangerang, {{ now()->translatedFormat('d F Y') }}</p>
        <p>Administrator</p>
        <p class="nama">{{ $admin ?? 'Admin' }}</p>
    </div>
</body>
</html>
