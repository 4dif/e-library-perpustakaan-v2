<?php

namespace App\View\Composers;

use Carbon\Carbon;
use App\Models\Booking;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

/**
 * FITUR TAMBAHAN: lonceng notifikasi di navbar admin.
 */
class AdminNotifikasiComposer
{
    public function compose(View $view): void
    {
        $now = Carbon::now();

        $notifBooking = Booking::with('anggota')->latest('tgl_booking')->limit(5)->get();
        $jumlahBooking = Booking::count();

        $jumlahTerlambat = DB::table('pinjam_detail')
            ->where('status', 'Pinjam')->where('tgl_kembali', '<', $now)->count();

        $jumlahJatuhTempoHariIni = DB::table('pinjam_detail')
            ->where('status', 'Pinjam')
            ->whereBetween('tgl_kembali', [$now->copy()->startOfDay(), $now->copy()->endOfDay()])
            ->count();

        $totalNotif = $jumlahBooking + $jumlahTerlambat + $jumlahJatuhTempoHariIni;

        $view->with(compact('notifBooking', 'jumlahBooking', 'jumlahTerlambat', 'jumlahJatuhTempoHariIni', 'totalNotif'));
    }
}
