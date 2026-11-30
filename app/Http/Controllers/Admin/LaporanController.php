<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

/**
 * FITUR TAMBAHAN: Laporan Sirkulasi & Denda + Kartu Anggota.
 * Hanya membaca data dari tabel yang sudah ada (tanpa mengubah struktur database).
 */
class LaporanController extends Controller
{
    private function ambilData(Request $request): array
    {
        $mulai = $request->filled('start_date')
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();
        $akhir = $request->filled('end_date')
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfDay();
        $now = Carbon::now();

        $rows = DB::table('pinjam_detail as d')
            ->join('pinjam as p', 'p.no_pinjam', '=', 'd.no_pinjam')
            ->join('buku as b', 'b.id', '=', 'd.id_buku')
            ->join('users as u', 'u.id', '=', 'p.id_user')
            ->whereBetween('p.tgl_pinjam', [$mulai, $akhir])
            ->select(
                'p.no_pinjam', 'p.tgl_pinjam', 'u.nama as anggota', 'b.judul_buku',
                'd.tgl_kembali', 'd.tgl_pengembalian', 'd.status', 'd.denda', 'd.lama_pinjam'
            )
            ->orderByDesc('p.tgl_pinjam')
            ->get()
            ->map(function ($r) use ($now) {
                $batas = Carbon::parse($r->tgl_kembali);
                $selesai = $r->tgl_pengembalian ? Carbon::parse($r->tgl_pengembalian) : $now;
                $r->terlambat = $selesai->gt($batas) ? (int) ceil($batas->diffInDays($selesai)) : 0;
                $r->total_denda = $r->terlambat * $r->denda;
                // Keterangan: denda "berjalan" untuk buku yang belum dikembalikan
                $r->keterangan = $r->status == 'Kembali'
                    ? ($r->terlambat > 0 ? 'Kembali terlambat' : 'Kembali tepat waktu')
                    : ($r->terlambat > 0 ? 'Belum kembali (terlambat)' : 'Sedang dipinjam');
                return $r;
            });

        $ringkasan = [
            'transaksi'     => $rows->pluck('no_pinjam')->unique()->count(),
            'buku_dipinjam' => $rows->count(),
            'dikembalikan'  => $rows->where('status', 'Kembali')->count(),
            'masih_pinjam'  => $rows->where('status', 'Pinjam')->count(),
            'terlambat'     => $rows->where('terlambat', '>', 0)->count(),
            'denda_masuk'   => $rows->where('status', 'Kembali')->sum('total_denda'),
            'denda_berjalan'=> $rows->where('status', 'Pinjam')->sum('total_denda'),
        ];

        $topBuku = $rows->groupBy('judul_buku')->map->count()->sortDesc()->take(5);
        $topAnggota = $rows->groupBy('anggota')->map->count()->sortDesc()->take(5);

        return compact('rows', 'ringkasan', 'topBuku', 'topAnggota', 'mulai', 'akhir');
    }

    public function index(Request $request)
    {
        return view('admin.laporan.index', $this->ambilData($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->ambilData($request);
        $pdf = Pdf::loadView('admin.laporan.pdf', $data)->setPaper('a4', 'landscape');
        return $pdf->stream('laporan-sirkulasi-' . $data['mulai']->format('Ymd') . '-' . $data['akhir']->format('Ymd') . '.pdf');
    }

    /**
     * Kartu anggota (PDF) - bisa dicetak admin untuk user mana pun.
     */
    public function kartuAnggota(User $user)
    {
        return self::cetakKartu($user);
    }

    public static function cetakKartu(User $user)
    {
        $foto = null;
        $path = storage_path('app/public/' . $user->image);
        if ($user->image && is_file($path)) {
            $mime = mime_content_type($path) ?: 'image/jpeg';
            $foto = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        }

        $pdf = Pdf::loadView('admin.laporan.kartu_anggota', compact('user', 'foto'))
            ->setPaper([0, 0, 260, 400], 'landscape');

        return $pdf->stream('kartu-anggota-' . $user->id . '.pdf');
    }
}
