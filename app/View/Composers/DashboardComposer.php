<?php

namespace App\View\Composers;

use Carbon\Carbon;
use App\Models\Buku;
use App\Models\User;
use App\Models\Pinjam;
use App\Models\Booking;
use App\Models\Kategori;
use App\Models\PinjamDetail;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

/**
 * FITUR TAMBAHAN: data statistik untuk Dashboard Admin.
 */
class DashboardComposer
{
    public function compose(View $view): void
    {
        $now = Carbon::now();

        // ---- Kartu statistik ----
        $statistik = [
            'judul_buku'     => Buku::count(),
            'stok_tersedia'  => (int) Buku::sum('stok'),
            'kategori'       => Kategori::count(),
            'member'         => User::where('role_id', 2)->count(),
            'booking_aktif'  => Booking::count(),
            'sedang_pinjam'  => PinjamDetail::where('status', 'Pinjam')->count(),
            'terlambat'      => PinjamDetail::where('status', 'Pinjam')->where('tgl_kembali', '<', $now)->count(),
            'total_denda'    => (float) Pinjam::sum('total_denda'),
        ];

        // ---- Filter grafik (FITUR TAMBAHAN) ----
        // ?periode=3|6|12|tahun   -> rentang grafik sirkulasi (bawaan: 6 bulan terakhir)
        // ?kategori_data=judul|stok|dipinjam|sirkulasi -> isi grafik Buku per Kategori (bawaan: judul)
        $pilihanPeriode = [
            '3'     => '3 Bulan Terakhir',
            '6'     => '6 Bulan Terakhir',
            '12'    => '12 Bulan Terakhir',
            'tahun' => 'Tahun ' . $now->year,
        ];
        $periode = (string) request()->query('periode', '6');
        if (!array_key_exists($periode, $pilihanPeriode)) {
            $periode = '6';
        }

        $pilihanKategori = [
            'judul'     => 'Jumlah judul buku',
            'stok'      => 'Eksemplar tersedia (stok)',
            'dipinjam'  => 'Sedang dipinjam',
            'sirkulasi' => 'Peminjaman pada periode grafik',
        ];
        $kategoriData = (string) request()->query('kategori_data', 'judul');
        if (!array_key_exists($kategoriData, $pilihanKategori)) {
            $kategoriData = 'judul';
        }

        // ---- Grafik peminjaman & pengembalian sesuai periode ----
        Carbon::setLocale('id');
        if ($periode === 'tahun') {
            $mulai = $now->copy()->startOfYear();
            $jumlahBulan = 12;
        } else {
            $jumlahBulan = (int) $periode;
            $mulai = $now->copy()->startOfMonth()->subMonths($jumlahBulan - 1);
        }
        $selesai = $mulai->copy()->addMonths($jumlahBulan - 1)->endOfMonth();

        $grafik = ['label' => [], 'pinjam' => [], 'kembali' => []];
        for ($i = 0; $i < $jumlahBulan; $i++) {
            $awal = $mulai->copy()->addMonths($i)->startOfMonth();
            $akhir = $awal->copy()->endOfMonth();
            $grafik['label'][] = $awal->translatedFormat('M Y');
            $grafik['pinjam'][] = DB::table('pinjam_detail as d')
                ->join('pinjam as p', 'p.no_pinjam', '=', 'd.no_pinjam')
                ->whereBetween('p.tgl_pinjam', [$awal, $akhir])->count();
            $grafik['kembali'][] = PinjamDetail::whereBetween('tgl_pengembalian', [$awal, $akhir])->count();
        }
        $judulSirkulasi = 'Sirkulasi ' . $pilihanPeriode[$periode];

        // ---- Komposisi buku per kategori sesuai pilihan ----
        if ($kategoriData === 'judul') {
            $kategoriChart = DB::table('kategori as k')
                ->leftJoin('buku as b', 'b.id_kategori', '=', 'k.id')
                ->select('k.nama_kategori', DB::raw('COUNT(b.id) as nilai'));
        } elseif ($kategoriData === 'stok' || $kategoriData === 'dipinjam') {
            $kolom = $kategoriData === 'stok' ? 'b.stok' : 'b.dipinjam';
            $kategoriChart = DB::table('kategori as k')
                ->leftJoin('buku as b', 'b.id_kategori', '=', 'k.id')
                ->select('k.nama_kategori', DB::raw("COALESCE(SUM({$kolom}), 0) as nilai"));
        } else {
            $kategoriChart = DB::table('kategori as k')
                ->leftJoin('buku as b', 'b.id_kategori', '=', 'k.id')
                ->leftJoin('pinjam_detail as d', 'd.id_buku', '=', 'b.id')
                ->leftJoin('pinjam as p', function ($join) use ($mulai, $selesai) {
                    $join->on('p.no_pinjam', '=', 'd.no_pinjam')
                        ->whereBetween('p.tgl_pinjam', [$mulai, $selesai]);
                })
                ->select('k.nama_kategori', DB::raw('COUNT(p.id) as nilai'));
        }
        $kategoriChart = $kategoriChart->groupBy('k.id', 'k.nama_kategori')
            ->orderByDesc('nilai')
            ->get()
            ->map(function ($row) {
                $row->nilai = (int) $row->nilai;
                return $row;
            });
        $kategoriAdaData = $kategoriChart->sum('nilai') > 0;
        $keteranganKategori = $pilihanKategori[$kategoriData]
            . ($kategoriData === 'sirkulasi' ? ' (' . $pilihanPeriode[$periode] . ')' : '');

        // ---- 5 buku terpopuler (paling sering dipinjam) ----
        $bukuPopuler = DB::table('pinjam_detail as d')
            ->join('buku as b', 'b.id', '=', 'd.id_buku')
            ->select('b.id', 'b.judul_buku', 'b.pengarang', 'b.image', DB::raw('COUNT(d.id) as total'))
            ->groupBy('b.id', 'b.judul_buku', 'b.pengarang', 'b.image')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ---- Peminjaman terlambat / jatuh tempo 3 hari ke depan ----
        $jatuhTempo = DB::table('pinjam_detail as d')
            ->join('pinjam as p', 'p.no_pinjam', '=', 'd.no_pinjam')
            ->join('buku as b', 'b.id', '=', 'd.id_buku')
            ->join('users as u', 'u.id', '=', 'p.id_user')
            ->where('d.status', 'Pinjam')
            ->where('d.tgl_kembali', '<=', $now->copy()->addDays(3)->endOfDay())
            ->select('p.no_pinjam', 'u.nama', 'b.judul_buku', 'd.tgl_kembali', 'd.denda')
            ->orderBy('d.tgl_kembali')
            ->limit(8)
            ->get();

        // ---- Booking terbaru ----
        $bookingTerbaru = Booking::with('anggota')->withCount('booking_detail')->latest('tgl_booking')->limit(5)->get();

        $view->with(compact(
            'statistik', 'grafik', 'kategoriChart', 'bukuPopuler', 'jatuhTempo', 'bookingTerbaru',
            'pilihanPeriode', 'periode', 'judulSirkulasi',
            'pilihanKategori', 'kategoriData', 'kategoriAdaData', 'keteranganKategori'
        ));
    }
}
