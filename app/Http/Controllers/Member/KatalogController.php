<?php

namespace App\Http\Controllers\Member;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\LaporanController;

/**
 * FITUR TAMBAHAN: pencarian & filter katalog, serta kartu anggota member.
 * Halaman katalog asli (MemberController@index) tetap dipakai untuk route "/".
 */
class KatalogController extends Controller
{
    public function cari(Request $request)
    {
        $query = Buku::with('kategori');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('judul_buku', 'like', "%{$q}%")
                    ->orWhere('pengarang', 'like', "%{$q}%")
                    ->orWhere('penerbit', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->tersedia == '1') {
            $query->where('stok', '>', 0);
        }

        switch ($request->urut) {
            case 'judul':
                $query->orderBy('judul_buku');
                break;
            case 'tahun':
                $query->orderByDesc('tahun_terbit');
                break;
            case 'populer':
                $skor = DB::table('pinjam_detail')->select('id_buku', DB::raw('COUNT(*) as total'))->groupBy('id_buku');
                $query->leftJoinSub($skor, 's', 's.id_buku', '=', 'buku.id')
                    ->select('buku.*')
                    ->orderByRaw('COALESCE(s.total, 0) DESC');
                break;
            default:
                $query->orderByDesc('buku.id');
        }

        $buku = $query->paginate(12)->withQueryString();

        return view('member.index', compact('buku'));
    }

    public function kartuSaya()
    {
        return LaporanController::cetakKartu(auth()->user());
    }
}
