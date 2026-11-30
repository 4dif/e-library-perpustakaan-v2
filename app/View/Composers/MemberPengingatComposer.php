<?php

namespace App\View\Composers;

use Carbon\Carbon;
use App\Models\Booking;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/**
 * FITUR TAMBAHAN: pengingat jatuh tempo & batas ambil booking untuk member.
 */
class MemberPengingatComposer
{
    public function compose(View $view): void
    {
        $pengingat = collect();
        $bookingAktif = null;

        if (Auth::check() && Auth::user()->role_id == 2) {
            $now = Carbon::now();

            $pengingat = DB::table('pinjam_detail as d')
                ->join('pinjam as p', 'p.no_pinjam', '=', 'd.no_pinjam')
                ->join('buku as b', 'b.id', '=', 'd.id_buku')
                ->where('p.id_user', Auth::id())
                ->where('d.status', 'Pinjam')
                ->where('d.tgl_kembali', '<=', $now->copy()->addDays(2)->endOfDay())
                ->select('b.judul_buku', 'd.tgl_kembali', 'd.denda')
                ->orderBy('d.tgl_kembali')
                ->get()
                ->map(function ($row) use ($now) {
                    $tgl = Carbon::parse($row->tgl_kembali);
                    $row->terlambat = $now->gt($tgl);
                    $row->hari = (int) ceil(abs($now->diffInDays($tgl)));
                    return $row;
                });

            $bookingAktif = Booking::where('id_user', Auth::id())->first();
        }

        $view->with(compact('pengingat', 'bookingAktif'));
    }
}
