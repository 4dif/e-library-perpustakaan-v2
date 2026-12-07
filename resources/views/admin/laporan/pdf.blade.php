<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Laporan Sirkulasi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        .kop { border-bottom: 3px solid #4f46e5; padding-bottom: 8px; margin-bottom: 12px; }
        .kop .logo { float: left; width: 52px; margin-right: 10px; }
        .kop:after { content: ""; display: block; clear: both; }
        .kop h2 { margin: 0; color: #4f46e5; font-size: 18px; }
        .kop p { margin: 2px 0 0; color: #555; }
        .ringkasan { width: 100%; border-collapse: separate; border-spacing: 6px; margin-bottom: 10px; }
        .ringkasan td { background: #eef2ff; padding: 8px; border-radius: 6px; text-align: center; }
        .ringkasan b { display: block; font-size: 14px; color: #312e81; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #4f46e5; color: #fff; padding: 6px; text-align: left; }
        table.data td { border-bottom: 1px solid #ddd; padding: 5px 6px; }
        table.data tr:nth-child(even) td { background: #f7f7fb; }
        .telat { color: #dc2626; font-weight: bold; }
        .ttd { margin-top: 30px; width: 220px; float: right; text-align: center; }
    </style>
</head>

<body>
    <div class="kop">
        <img src="{{ public_path('assets/custom/logo-tni.png') }}" class="logo">
        <h2>E-LIBRARY KOMPLEKS TNI &mdash; Laporan Sirkulasi Perpustakaan</h2>
        <p>Perpustakaan Kompleks TNI</p>
        <p>Periode: {{ $mulai->format('d-m-Y') }} s/d {{ $akhir->format('d-m-Y') }} &middot; Dicetak: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <table class="ringkasan">
        <tr>
            <td><b>{{ $ringkasan['transaksi'] }}</b>Transaksi</td>
            <td><b>{{ $ringkasan['buku_dipinjam'] }}</b>Buku Dipinjam</td>
            <td><b>{{ $ringkasan['dikembalikan'] }}</b>Dikembalikan</td>
            <td><b>{{ $ringkasan['masih_pinjam'] }}</b>Masih Dipinjam</td>
            <td><b>{{ $ringkasan['terlambat'] }}</b>Terlambat</td>
            <td><b>Rp {{ number_format($ringkasan['denda_masuk'], 0, ',', '.') }}</b>Denda Masuk</td>
            <td><b>Rp {{ number_format($ringkasan['denda_berjalan'], 0, ',', '.') }}</b>Denda Berjalan</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>#</th>
                <th>No. Pinjam</th>
                <th>Tgl. Pinjam</th>
                <th>Anggota</th>
                <th>Judul Buku</th>
                <th>Batas Kembali</th>
                <th>Dikembalikan</th>
                <th>Terlambat</th>
                <th>Denda</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $r)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $r->no_pinjam }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->tgl_pinjam)->format('d-m-Y') }}</td>
                    <td>{{ $r->anggota }}</td>
                    <td>{{ $r->judul_buku }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->tgl_kembali)->format('d-m-Y') }}</td>
                    <td>{{ $r->tgl_pengembalian ? \Carbon\Carbon::parse($r->tgl_pengembalian)->format('d-m-Y') : '-' }}</td>
                    <td class="{{ $r->terlambat > 0 ? 'telat' : '' }}">{{ $r->terlambat }} hari</td>
                    <td>Rp {{ number_format($r->total_denda, 0, ',', '.') }}</td>
                    <td>{{ $r->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center">Tidak ada transaksi pada periode ini</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd">
        Jakarta, {{ now()->translatedFormat('d F Y') }}<br>Petugas Perpustakaan<br><br><br><br>
        <b><u>{{ auth()->user()->nama }}</u></b>
    </div>
</body>

</html>
