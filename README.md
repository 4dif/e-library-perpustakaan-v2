# E-Library Kompleks TNI — Project Perpustakaan (Laravel 12)

> **Pembaruan nama:** identitas aplikasi diganti dari *E-Library UNM* menjadi **E-Library Kompleks TNI**, lengkap
> dengan logo baru (`public/assets/custom/logo-tni.png`) di halaman login, sidebar admin, navbar member, favicon,
> kop laporan PDF, dan kartu anggota (nomor anggota kini berawalan `TNI-`).

> **Pembaruan:** proyek dinaikkan dari Laravel 11 ke **Laravel 12** (`laravel/framework ^12.71`). Laravel 11 sudah
> tidak mendapat perbaikan keamanan sejak Maret 2026, dan Composer terbaru menolak memasangnya karena ada
> catatan keamanan (security advisory). Kode aplikasi tidak berubah; Laravel 12 memakai struktur yang sama.
> `JALANKAN.bat` juga otomatis mengaktifkan ekstensi PHP `gd` dan `zip` di `php.ini` (salinan asli disimpan
> sebagai `php.ini.bak-elibrary`).

Project ini dibuat mengikuti **Modul Web Programming (Pertemuan 1–9)**: studi kasus E-Library
dengan halaman Admin (AdminLTE 3) dan halaman Member (katalog, keranjang, booking, pinjam).
Script yang rusak/bermasalah di modul sudah diperbaiki (daftar lengkap di bawah).

## Yang sudah termasuk
- Seluruh kode modul: routes, controller, model, middleware, migration, seeder, views.
- Template **AdminLTE 3.2** sudah ada di `public/assets/dist` dan `public/assets/plugins`
  (tidak perlu download dari Google Drive lagi).
- Gambar default: `storage/app/public/profil-pic/default.jpg` dan
  `storage/app/public/cover-buku/book-default-cover.jpg`.
- File database: `database/sql/perpustakaan.sql`.
- File `.env.example` sudah dikonfigurasi (MySQL `perpustakaan`, `Asia/Jakarta`, locale `id`, `FILESYSTEM_DISK=public`).
  File `.env` sengaja **tidak** disertakan agar `APP_KEY` tidak ikut tersebar; `setup.bat` akan membuatnya otomatis.

> Folder `vendor/` **tidak** disertakan (ukurannya besar), jadi wajib menjalankan `composer install`.

## Kebutuhan
- Laragon / XAMPP (MySQL/MariaDB aktif)
- PHP 8.2 atau lebih baru (ekstensi `gd`, `zip`, `mbstring`, `pdo_mysql` aktif)
- Composer 2.2 atau lebih baru
- Koneksi internet (untuk `composer install`)

## Cara menjalankan
### Paling cepat: 1 klik (Windows)
1. Ekstrak folder ini, misalnya ke `C:\laragon\www\e-library-perpustakaan-v2`.
2. Nyalakan MySQL (Laragon: *Start All*; XAMPP: *Start* pada MySQL).
3. Klik dua kali **`JALANKAN.bat`**.

Skrip akan mencari PHP (PATH, Laragon, atau XAMPP), menjalankan `composer install` bila folder `vendor`
belum ada, membuat `.env` + `APP_KEY`, membuat database `perpustakaan` bila belum ada, mengisi tabel dan
data contoh **hanya saat database masih kosong**, lalu menjalankan server dan membuka browser ke
http://127.0.0.1:8000. Klik berikutnya langsung menjalankan aplikasi tanpa setup ulang.
Jalankan pertama kali butuh internet (untuk `composer install`). macOS/Linux: `./jalankan.sh`.

Jika database `perpustakaan` di komputer Anda berasal dari proyek/latihan lain (struktur tabelnya berbeda),
`JALANKAN.bat` akan memberi tahu dan menawarkan **reset database**. Untuk mereset kapan saja
(semua data dihapus, diganti akun admin + data contoh), klik dua kali **`RESET-DATABASE.bat`**.

### Cara cepat (Windows / Laragon)
1. Ekstrak ke `C:\laragon\www\project-perpustakaan`.
2. Start Apache & MySQL di Laragon.
3. Buka **Terminal Laragon** di folder project, jalankan `setup.bat`.
4. Jalankan `php artisan serve`.

### Cara manual
```bash
composer install
cp .env.example .env            # Windows CMD: copy .env.example .env
php artisan key:generate
php artisan migrate --seed      # jawab "yes" jika diminta membuat database perpustakaan
php artisan storage:link
php artisan serve
```
**Alternatif database:** buat database lewat phpMyAdmin/HeidiSQL dengan import
`database/sql/perpustakaan.sql` (sudah berisi semua tabel + admin). Jika memakai cara ini,
**jangan** jalankan `php artisan migrate --seed` lagi.

### Akun
| Role  | URL | Email | Password |
|---|---|---|---|
| Admin | http://127.0.0.1:8000/login | admin@example.com | password |
| Member | http://127.0.0.1:8000 → Login → *Daftar di sini* | (daftar sendiri) | min. 8 karakter |

User baru yang ditambah admin di Master User mendapat password default: `password`.

### Hapus booking otomatis (opsional)
Booking yang lewat 1x24 jam otomatis dihapus setiap halaman katalog atau Transaksi Booking dibuka.
Bisa juga dijalankan terjadwal dengan `php artisan schedule:work`, atau manual
`php artisan booking:hapus-kadaluarsa`.

## Fitur Tambahan (tanpa mengubah struktur database & script modul)
Semua fitur ini **hanya membaca** tabel yang sudah ada. Migration, model, dan controller modul tidak diubah.
Data untuk tampilan baru disuplai lewat *View Composer* (`app/View/Composers`) dan controller **baru**.
Bagian yang ditambahkan di view diberi komentar `FITUR TAMBAHAN`.

### Admin
| Fitur | Keterangan |
|---|---|
| Dashboard interaktif | Kartu statistik (judul buku, anggota, booking aktif, sedang dipinjam), grafik sirkulasi 6 bulan (Chart.js), grafik buku per kategori, 5 buku terpopuler, daftar terlambat & jatuh tempo 3 hari + denda berjalan, booking terbaru, total denda, aksi cepat |
| Notifikasi | Ikon lonceng di navbar: jumlah booking menunggu, buku terlambat, jatuh tempo hari ini, dan 5 booking terbaru |
| Laporan Sirkulasi | Menu baru **Laporan**: filter periode, ringkasan (transaksi, dikembalikan, terlambat, denda masuk & berjalan), 5 buku & 5 anggota teraktif, tabel detail, **cetak PDF** dengan kop & tanda tangan |
| Kartu Anggota | Tombol kartu (ikon hijau) di Master User → PDF kartu anggota berfoto dengan nomor `TNI-000001` |
| Mode gelap & layar penuh | Tombol di navbar, pilihan mode gelap tersimpan di browser |
| Tampilan | Tema ungu-gradasi, sidebar baru, preloader, animasi, halaman login baru, konfirmasi hapus/reset password memakai SweetAlert2 |

### Member / Pengunjung
| Fitur | Keterangan |
|---|---|
| Hero katalog | Banner dengan statistik koleksi |
| Pencarian & filter | Cari judul/pengarang/penerbit/ISBN, filter kategori (dropdown & chip), urutkan (terbaru, terpopuler, judul A-Z, tahun), hanya yang tersedia (route baru `/katalog`) |
| Buku terpopuler | 4 buku paling sering dipinjam di halaman utama |
| Pengingat otomatis | Banner merah/kuning jika ada buku terlambat atau jatuh tempo ≤ 2 hari (lengkap dengan denda berjalan), dan banner booking yang belum diambil |
| Hitung mundur | Sisa waktu ambil booking (jam:menit:detik) di halaman Data Booking |
| Kartu Anggota | Menu dropdown profil → cetak kartu anggota sendiri (PDF) |
| Tampilan | Kartu buku dengan efek hover, tampilan saat hasil kosong, tombol kembali ke atas, lihat/sembunyikan password |

### File baru
```
app/Providers/ViewServiceProvider.php          (didaftarkan di bootstrap/providers.php)
app/View/Composers/DashboardComposer.php
app/View/Composers/AdminNotifikasiComposer.php
app/View/Composers/KatalogComposer.php
app/View/Composers/MemberPengingatComposer.php
app/Http/Controllers/Admin/LaporanController.php
app/Http/Controllers/Member/KatalogController.php
resources/views/admin/laporan/index.blade.php, pdf.blade.php, kartu_anggota.blade.php
public/assets/custom/elibrary.css, elibrary.js
```
Route baru ditambahkan di **bagian bawah** `routes/web.php` (route lama tidak diubah).

## Data Demo & Pengujian
Untuk menguji semua fitur (dashboard, grafik, laporan, denda, pengingat) tanpa input manual:
```bash
php artisan db:seed --class=DemoSeeder
```
Hasilnya: 6 kategori, 16 buku bercover, 5 member (`budi`, `siti`, `andi`, `dewi`, `rina` @example.com, password `password`),
riwayat & pinjaman aktif (terlambat, jatuh tempo), 1 booking, 1 keranjang. Seeder ini **tidak** dijalankan oleh
`php artisan migrate --seed`, jadi data modul tetap sama persis. Skenario uji lengkap per kelompok fitur ada di
**`PANDUAN_PENGUJIAN.md`**.

## Struktur database (`perpustakaan`)
| Tabel | Pertemuan | Keterangan |
|---|---|---|
| users | 1 | nama, alamat, email, image, password, role_id (1=admin, 2=member), is_active |
| kategori | 3 | nama_kategori |
| buku | 3 | judul, id_kategori, pengarang, penerbit, tahun_terbit, isbn, stok, dipinjam, dibooking, image |
| temp | 6 | keranjang (id_buku, id_user) |
| booking, booking_detail | 6 | data booking + buku yang dibooking |
| pinjam, pinjam_detail | 6 | transaksi peminjaman + detail per buku (status Pinjam/Kembali, denda, lama pinjam) |
| sessions, cache, jobs, dll | bawaan Laravel 11 | |

## Daftar perbaikan dari script modul
Setiap perbaikan di kode diberi komentar `PERBAIKAN` supaya mudah dicari.

| No | Lokasi | Masalah di modul | Perbaikan |
|---|---|---|---|
| 1 | `config/app.php` | Di Laravel 11 terbaru `timezone` di-hardcode `'UTC'`, jadi `APP_TIMEZONE=Asia/Jakarta` di .env tidak berpengaruh (jam booking/pinjam selisih 7 jam) | `'timezone' => env('APP_TIMEZONE', 'UTC')` |
| 2 | `vendor/.../Authenticate.php` | Modul menyuruh mengedit file di folder **vendor** (hilang saat `composer install`) | Dibuat `app/Http/Middleware/Authenticate.php` dengan isi yang sama, didaftarkan sebagai alias `auth` |
| 3 | `AuthController@login` | Member bisa login lewat halaman login admin, lalu ditolak dalam keadaan sudah login | Cek `role_id == 1` sebelum login |
| 4 | `routes/web.php` | Nama route `ganti-password` dipakai 2 kali (GET & POST/PUT), dan `data-keranjang` ditulis 2 kali | Nama hanya di route GET, duplikat dihapus |
| 5 | `admin/layout/footer` | Tag `<strong>` tidak ditutup | Ditutup |
| 6 | `admin/layout/sidebar` | Link menu **Buku** mengarah ke `kategori.index` | Diarahkan ke `buku.index` |
| 7 | `admin/user/index` | `<tfoot>` 6 kolom sedangkan `<thead>` 8 kolom (DataTables error) | Disamakan 8 kolom |
| 8 | `UserController@store` | `role_id` tidak divalidasi → error SQL jika role tidak dipilih | Validasi `required` |
| 9 | `UserController@edit` | Memanggil view `users.edit` yang tidak ada | Redirect ke index (edit lewat modal) |
| 10 | `UserController@destroy`, `BukuController@destroy` | `User::destroy('id', $id)` / `Buku::destroy('id', $id)` keliru; error FK jika masih ada pinjaman | `$model->delete()` + pesan error yang jelas |
| 11 | `KategoriController@update` | Cek nama kembar ikut menghitung kategori itu sendiri → tidak bisa simpan tanpa mengganti nama | Kecualikan id sendiri |
| 12 | `KategoriController@destroy` | Kategori yang masih dipakai buku bisa dihapus → halaman Buku & Katalog error | Ditolak dengan pesan |
| 13 | `admin/kategori/index` | Form hapus disisipkan **di dalam** form ubah (form bersarang) dan action-nya tidak berganti saat membuka kategori lain → bisa menghapus kategori yang salah | Form hapus dipisah & action selalu diperbarui |
| 14 | `admin/buku/create, edit` | Option `-- Pilih Kategori --` tanpa `value` → teksnya ikut tersimpan (error SQL); tidak ada validasi; isian hilang saat gagal | `value=""`, validasi `required/exists`, `old()` |
| 15 | `admin/buku/index` | `title="Edit""` (kutip ganda) & tag `<I>` | Dirapikan |
| 16 | `member/index` | Tombol *Tambah ke keranjang* di modal detail berupa link GET ke `/member/tambah-ke-keranjang/{id}`, padahal route-nya POST tanpa parameter (error 405) | Diganti form POST |
| 17 | `member/index` | `$buku->links()` di Laravel 11 memakai Tailwind → pagination berantakan di Bootstrap 4 | `links('pagination::bootstrap-4')` |
| 18 | Modul P7 | Instruksi mengubah navbar di `admin/layout`, padahal yang benar `member/layout` | Diterapkan di `member/layout/navbar` |
| 19 | `User::totalSedangPinjam()` | Filter `status` di tabel `pinjam` padahal kolom `status` ada di `pinjam_detail` → **SQL error di semua halaman member** | Query diperbaiki |
| 20 | `BookingController@bookingPdf` | Mengambil **semua** booking semua member | Hanya booking milik user login |
| 21 | Halaman member (keranjang, booking, pinjam) | Member bisa membuka data member lain dengan mengganti id di URL | `abort_if` jika bukan miliknya; `simpanBooking` memakai id user login |
| 22 | `member/sedang_pinjam`, `riwayat_pinjam`, `admin/pinjam/pengembalian_index` | `<td>` Keterangan tidak ditutup; `diffInDays(..., false)` di Carbon 3 hasilnya **negatif** → denda minus | Tag ditutup, perhitungan terlambat diperbaiki |
| 23 | `PinjamController@sedangPinjam` | Tanpa `whereHas` → transaksi yang semua bukunya sudah kembali tetap muncul kosong | Ditambah `whereHas` |
| 24 | Transaksi Booking (admin) | Tombol Hapus memanggil `destroy` yang belum dibuat | Dibuat; stok buku dikembalikan |
| 25 | `admin/booking/show` | Semua input memakai `id="denda"`/`id="lama"` yang sama; tanpa validasi | Id unik + validasi di `PinjamController@store` |
| 26 | `PinjamController@kembalikanBuku` | Stok buku **tidak pernah kembali** setelah buku dikembalikan; buku bisa dikembalikan 2x; denda tidak dihitung | `stok+1`, `dipinjam-1`, hanya status Pinjam, `total_denda` diisi |
| 27 | Export PDF/Excel | Tombol Export Excel tidak punya id/script; tanggal akhir tidak ikut (jam 00:00); detail berstatus Kembali ikut terbawa | Script ditambah, `endOfDay()`, filter status |
| 28 | Ajax kembalikan buku | Dikirim dengan `method: PUT` langsung | POST + `_method=PUT` (method spoofing Laravel) |
| 29 | `DatabaseSeeder` & `UserFactory` bawaan | Masih memakai kolom `name` (sudah tidak ada) → `db:seed` error | Disesuaikan, `DatabaseSeeder` memanggil `UserSeeder` |
| 30 | Kebutuhan Sistem no. 4 | "Hapus otomatis booking > 1x24 jam" tidak ada di modul | Ditambahkan `Booking::hapusKadaluarsa()` + command terjadwal |
