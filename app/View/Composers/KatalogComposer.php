<?php

namespace App\View\Composers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

/**
 * FITUR TAMBAHAN: data hero, filter kategori & buku terpopuler di halaman katalog.
 */
class KatalogComposer
{
    public function compose(View $view): void
    {
        $kategoriList = Kategori::withCount('buku')->orderBy('nama_kategori')->get();

        $statKatalog = [
            'judul'    => Buku::count(),
            'tersedia' => (int) Buku::sum('stok'),
            'kategori' => $kategoriList->count(),
        ];

        // Populer = paling sering dipinjam + dibooking
        $skor = DB::table('pinjam_detail')->select('id_buku', DB::raw('COUNT(*) as total'))->groupBy('id_buku');
        $bukuPopuler = Buku::with('kategori')
            ->leftJoinSub($skor, 's', 's.id_buku', '=', 'buku.id')
            ->select('buku.*', DB::raw('COALESCE(s.total, 0) as total_pinjam'))
            ->orderByDesc('total_pinjam')
            ->orderByDesc('buku.dibooking')
            ->orderByDesc('buku.id')
            ->limit(4)
            ->get();

        $view->with(compact('kategoriList', 'statKatalog', 'bukuPopuler'));
    }
}
