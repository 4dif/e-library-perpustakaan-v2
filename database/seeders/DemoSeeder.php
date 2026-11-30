<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Buku;
use App\Models\Temp;
use App\Models\User;
use App\Models\Pinjam;
use App\Models\Booking;
use App\Models\Kategori;
use App\Models\PinjamDetail;
use App\Models\BookingDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * FITUR TAMBAHAN: data contoh untuk pengujian aplikasi.
 * Tidak mengubah struktur database, hanya mengisi data.
 *
 * Jalankan:  php artisan db:seed --class=DemoSeeder
 * (setelah php artisan migrate --seed / import perpustakaan.sql)
 *
 * Skenario yang dihasilkan:
 *  - 6 kategori, 16 buku bercover (1 buku stok habis)
 *  - 5 member (password: password), 1 di antaranya NONAKTIF
 *  - Riwayat pinjam 75 hari terakhir: kembali tepat waktu & terlambat (ada denda)
 *  - Pinjaman aktif: terlambat, jatuh tempo hari ini, jatuh tempo besok
 *  - 1 booking aktif & 1 isi keranjang
 */
class DemoSeeder extends Seeder
{
    private $admin;
    private $buku = [];

    public function run(): void
    {
        if (Kategori::count() > 0 || Buku::count() > 0) {
            $this->command->warn('Data kategori/buku sudah ada. DemoSeeder dibatalkan agar data tidak dobel.');
            $this->command->warn('Untuk mengulang dari awal: php artisan migrate:fresh --seed lalu php artisan db:seed --class=DemoSeeder');
            return;
        }

        $this->admin = User::where('role_id', 1)->orderBy('id')->first();
        if (!$this->admin) {
            $this->call(UserSeeder::class);
            $this->admin = User::where('role_id', 1)->orderBy('id')->first();
        }

        DB::transaction(function () {
            $this->buatKategoriDanBuku();
            $member = $this->buatMember();
            $this->buatTransaksi($member);
        });

        $this->command->info('Data demo berhasil dibuat.');
        $this->command->table(['Role', 'Email', 'Password', 'Kondisi'], [
            ['Admin', $this->admin->email, 'password', '-'],
            ['Member', 'budi@example.com', 'password', 'Bersih, cocok untuk uji alur booking dari awal'],
            ['Member', 'siti@example.com', 'password', 'Pinjaman TERLAMBAT + 1 buku di keranjang'],
            ['Member', 'andi@example.com', 'password', 'Pinjaman jatuh tempo BESOK'],
            ['Member', 'dewi@example.com', 'password', 'Booking aktif + jatuh tempo HARI INI'],
            ['Member', 'rina@example.com', 'password', 'Akun NONAKTIF (login harus ditolak)'],
        ]);
    }

    private function buatKategoriDanBuku(): void
    {
        $now = Carbon::now();
        $kategori = [];
        foreach (['Pemrograman', 'Basis Data', 'Jaringan Komputer', 'Sistem Informasi', 'Desain & Multimedia', 'Bisnis Digital'] as $nama) {
            $kategori[$nama] = Kategori::create(['nama_kategori' => $nama, 'created_at' => $now, 'updated_at' => $now])->id;
        }

        // [judul, kategori, pengarang, penerbit, tahun, stok awal]
        $data = [
            ['Pemrograman Web Laravel', 'Pemrograman', 'Rizky Ananda', 'Informatika Bandung', 2024, 5],
            ['Belajar PHP Dasar', 'Pemrograman', 'Dian Kurniawan', 'Elex Media', 2022, 4],
            ['JavaScript Modern', 'Pemrograman', 'Fajar Nugroho', 'Andi Publisher', 2023, 4],
            ['Algoritma & Struktur Data', 'Pemrograman', 'Hendra Wijaya', 'Informatika Bandung', 2021, 3],
            ['Python Data Science', 'Pemrograman', 'Maya Sari', 'Elex Media', 2024, 3],
            ['Basis Data MySQL', 'Basis Data', 'Agus Setiawan', 'Andi Publisher', 2022, 5],
            ['Desain Basis Data', 'Basis Data', 'Lina Marlina', 'Graha Ilmu', 2020, 3],
            ['Jaringan Komputer', 'Jaringan Komputer', 'Bambang Susilo', 'Graha Ilmu', 2021, 4],
            ['Keamanan Siber', 'Jaringan Komputer', 'Yoga Prasetyo', 'Informatika Bandung', 2023, 2],
            ['Analisis Sistem Informasi', 'Sistem Informasi', 'Ratna Dewi', 'Andi Publisher', 2022, 4],
            ['Manajemen Proyek TI', 'Sistem Informasi', 'Irfan Hakim', 'Graha Ilmu', 2023, 3],
            ['UI/UX Design', 'Desain & Multimedia', 'Nadia Putri', 'Elex Media', 2024, 3],
            ['Desain Grafis Digital', 'Desain & Multimedia', 'Tono Saputra', 'Andi Publisher', 2021, 2],
            ['Bisnis Digital', 'Bisnis Digital', 'Wulan Sari', 'Graha Ilmu', 2024, 4],
            ['Startup Teknologi', 'Bisnis Digital', 'Kevin Halim', 'Elex Media', 2023, 3],
            ['Kecerdasan Buatan', 'Pemrograman', 'Sri Wahyuni', 'Informatika Bandung', 2024, 0], // stok habis
        ];

        foreach ($data as $i => $b) {
            $this->buku[$i + 1] = Buku::create([
                'judul_buku'   => $b[0],
                'id_kategori'  => $kategori[$b[1]],
                'pengarang'    => $b[2],
                'penerbit'     => $b[3],
                'tahun_terbit' => $b[4],
                'isbn'         => '978-602-' . str_pad(1000 + $i * 37, 4, '0', STR_PAD_LEFT) . '-' . ($i % 9 + 1),
                'stok'         => $b[5],
                'dipinjam'     => 0,
                'dibooking'    => 0,
                'image'        => sprintf('cover-buku/demo/buku-%02d.jpg', $i + 1),
                'created_at'   => $now->copy()->subDays(90 - $i),
                'updated_at'   => $now->copy()->subDays(90 - $i),
            ])->id;
        }
    }

    private function buatMember(): array
    {
        $daftar = [
            'budi' => ['Budi Santoso', 'Jl. Kramat Raya No. 18, Jakarta Pusat', 1, 120],
            'siti' => ['Siti Aminah', 'Jl. Margonda Raya No. 5, Depok', 1, 100],
            'andi' => ['Andi Pratama', 'Jl. Raya Bogor Km 20, Jakarta Timur', 1, 80],
            'dewi' => ['Dewi Lestari', 'Jl. Pemuda No. 7, Bekasi', 1, 60],
            'rina' => ['Rina Marlina', 'Jl. Sudirman No. 3, Tangerang', 0, 30],
        ];

        $member = [];
        foreach ($daftar as $kode => $m) {
            $member[$kode] = User::forceCreate([ // forceCreate agar created_at (anggota sejak) ikut tersimpan
                'nama'       => $m[0],
                'alamat'     => $m[1],
                'email'      => $kode . '@example.com',
                'image'      => 'profil-pic/default.jpg',
                'password'   => Hash::make('password'),
                'role_id'    => 2,
                'is_active'  => $m[2],
                'created_at' => Carbon::now()->subDays($m[3]),
                'updated_at' => Carbon::now()->subDays($m[3]),
            ]);
        }
        return $member;
    }

    /**
     * @param array $item [nomor buku, lama pinjam (hari), denda/hari, kembali setelah X hari (null = belum kembali)]
     */
    private function pinjam(User $user, Carbon $tglPinjam, array $items): void
    {
        $no = 'P' . $tglPinjam->format('ymd') . str_pad(Pinjam::whereDate('tgl_pinjam', $tglPinjam->toDateString())->count() + 1, 3, '0', STR_PAD_LEFT);
        $totalDenda = 0;

        Pinjam::create([
            'no_pinjam'         => $no,
            'tgl_pinjam'        => $tglPinjam,
            'id_booking'        => 'B' . $tglPinjam->format('ymd') . '001',
            'id_user'           => $user->id,
            'total_denda'       => 0,
            'id_petugas_pinjam' => $this->admin->id,
            'created_at'        => $tglPinjam,
            'updated_at'        => $tglPinjam,
        ]);

        foreach ($items as [$nomorBuku, $lama, $denda, $kembaliSetelah]) {
            $idBuku = $this->buku[$nomorBuku];
            $tglKembali = $tglPinjam->copy()->addDays($lama);
            $tglPengembalian = is_null($kembaliSetelah) ? null : $tglPinjam->copy()->addDays($kembaliSetelah);

            PinjamDetail::create([
                'no_pinjam'          => $no,
                'id_buku'            => $idBuku,
                'tgl_kembali'        => $tglKembali,
                'tgl_pengembalian'   => $tglPengembalian,
                'status'             => is_null($tglPengembalian) ? 'Pinjam' : 'Kembali',
                'denda'              => $denda,
                'lama_pinjam'        => $lama,
                'id_petugas_kembali' => is_null($tglPengembalian) ? null : $this->admin->id,
                'created_at'         => $tglPinjam,
                'updated_at'         => $tglPengembalian ?? $tglPinjam,
            ]);

            if (is_null($tglPengembalian)) {
                // Buku masih dipinjam: stok berkurang
                Buku::where('id', $idBuku)->update(['stok' => DB::raw('stok - 1'), 'dipinjam' => DB::raw('dipinjam + 1')]);
            } elseif ($tglPengembalian->gt($tglKembali)) {
                $totalDenda += $denda * $tglKembali->diffInDays($tglPengembalian);
            }
        }

        if ($totalDenda > 0) {
            Pinjam::where('no_pinjam', $no)->update(['total_denda' => $totalDenda]);
        }
    }

    private function buatTransaksi(array $m): void
    {
        $now = Carbon::now();

        // ---- Riwayat (sudah dikembalikan) -> mengisi grafik & laporan ----
        $this->pinjam($m['budi'], $now->copy()->subDays(75)->setTime(9, 15), [[1, 7, 1000, 6], [5, 7, 1000, 7]]);
        $this->pinjam($m['dewi'], $now->copy()->subDays(45)->setTime(10, 30), [[6, 7, 1000, 10]]);           // terlambat 3 hari
        $this->pinjam($m['andi'], $now->copy()->subDays(30)->setTime(13, 0), [[1, 5, 1000, 4], [12, 5, 500, 5]]);
        $this->pinjam($m['budi'], $now->copy()->subDays(20)->setTime(14, 45), [[2, 7, 1000, 10], [9, 7, 1000, 7]]); // 1 terlambat 3 hari
        $this->pinjam($m['siti'], $now->copy()->subDays(16)->setTime(8, 30), [[8, 3, 2000, 3]]);

        // ---- Pinjaman aktif ----
        $this->pinjam($m['siti'], $now->copy()->subDays(12)->setTime(9, 0), [[1, 7, 1000, null]]);          // terlambat (jatuh tempo 5 hari lalu)
        $this->pinjam($m['andi'], $now->copy()->subDays(6)->setTime(23, 0), [[4, 7, 1000, null]]);          // jatuh tempo besok
        $this->pinjam($m['dewi'], $now->copy()->subDays(3)->setTime(23, 30), [[14, 3, 1000, null]]);        // jatuh tempo hari ini

        // ---- Booking aktif (dewi) ----
        $tglBooking = $now->copy()->subHours(2);
        $idBooking = 'B' . $tglBooking->format('ymd') . '001';
        Booking::create([
            'id_booking'  => $idBooking,
            'tgl_booking' => $tglBooking,
            'batas_ambil' => $tglBooking->copy()->addDay(),
            'id_user'     => $m['dewi']->id,
            'created_at'  => $tglBooking,
            'updated_at'  => $tglBooking,
        ]);
        foreach ([3, 7] as $nomorBuku) {
            BookingDetail::create(['id_booking' => $idBooking, 'id_buku' => $this->buku[$nomorBuku], 'created_at' => $tglBooking, 'updated_at' => $tglBooking]);
            Buku::where('id', $this->buku[$nomorBuku])->update(['stok' => DB::raw('stok - 1'), 'dibooking' => DB::raw('dibooking + 1')]);
        }

        // ---- Keranjang (siti) ----
        Temp::create(['id_buku' => $this->buku[10], 'id_user' => $m['siti']->id]);
    }
}
