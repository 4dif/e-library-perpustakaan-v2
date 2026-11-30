# 📚 E-Library Perpustakaan v2

Sistem Informasi Perpustakaan (E-Library) berbasis **Laravel 12** dan **AdminLTE 3.2**.
Proyek ini dibuat untuk memenuhi tugas UAS *Final Project* mata kuliah **Web Programming**,
Program Studi Informatika (S1), Fakultas Teknologi Informasi, **Universitas Nusa Mandiri**.

![Dashboard Admin](docs/screenshots/dashboard.jpg)

## 👥 Tim Penyusun

| No | NIM      | Nama Lengkap       |
|----|----------|--------------------|
| 1  | 12250157 | Muhamad Adif Rizal |
| 2  | 12250163 | Hermi Kuswarini    |

---

## ✨ Fitur

### Admin
- **Dashboard interaktif**: kartu statistik, grafik sirkulasi 6 bulan terakhir dan grafik buku per kategori (dengan filter), buku terpopuler, daftar pinjaman terlambat dan jatuh tempo.
- **Notifikasi lonceng**: booking menunggu, buku terlambat, dan jatuh tempo hari ini.
- **Master Data**: kategori, buku (dengan sampul), dan user/anggota.
- **Transaksi**: proses booking menjadi peminjaman, pengembalian, serta perhitungan denda otomatis.
- **Laporan Sirkulasi**: filter periode, ringkasan, dan **cetak PDF** lengkap dengan kop dan tanda tangan.
- **Kartu Anggota** dalam format PDF dengan nomor `UNM-000001`.
- Mode gelap dan layar penuh.

### Member
- Katalog buku dengan pencarian, filter kategori, dan pengurutan.
- Keranjang, **booking buku**, dan bukti booking.
- Hitung mundur batas waktu pengambilan booking (1×24 jam).
- Pengingat otomatis untuk buku terlambat atau yang mendekati jatuh tempo.
- Halaman Sedang Pinjam, Riwayat Pinjam, dan cetak kartu anggota sendiri.

---

## 🛠️ Teknologi

| Komponen       | Versi / Library                               |
|----------------|-----------------------------------------------|
| Framework      | Laravel 12 (PHP ≥ 8.2)                        |
| Template       | AdminLTE 3.2 (Bootstrap 4)                    |
| Database       | MySQL / MariaDB                               |
| PDF            | barryvdh/laravel-dompdf                       |
| Export Excel   | maatwebsite/excel                             |
| Tabel data     | yajra/laravel-datatables                      |
| Grafik         | Chart.js                                      |

---

## 💻 Kebutuhan

- **XAMPP** atau **Laragon** (MySQL harus menyala)
- **PHP 8.2** atau lebih baru (ekstensi `gd`, `zip`, `mbstring`, `pdo_mysql`)
- **Composer** 2.x ([getcomposer.org](https://getcomposer.org))
- Koneksi internet saat pertama kali dijalankan (untuk `composer install`)

---

## 🚀 Cara Menjalankan

### Cara 1 — Sekali klik (Windows, disarankan)

1. Unduh proyek: klik tombol **Code → Download ZIP**, lalu ekstrak. Bisa juga dengan `git clone`.
2. Nyalakan **MySQL** di XAMPP atau Laragon.
3. Klik dua kali **`JALANKAN.bat`**.

Skrip akan otomatis memasang dependensi, membuat `.env` dan `APP_KEY`, membuat database `perpustakaan`
beserta data contoh, lalu membuka aplikasi di **http://127.0.0.1:8000**.
Jangan tutup jendela CMD selama aplikasi dipakai.

> Untuk mengosongkan dan mengisi ulang database, klik dua kali **`RESET-DATABASE.bat`**.
> Pengguna macOS/Linux bisa menjalankan `./jalankan.sh`.

### Cara 2 — Manual (terminal)

```bash
git clone https://github.com/USERNAME/e-library-perpustakaan-v2.git
cd e-library-perpustakaan-v2

composer install
copy .env.example .env          # macOS/Linux: cp .env.example .env
php artisan key:generate
php artisan migrate --seed      # jawab "yes" jika diminta membuat database
php artisan db:seed --class=DemoSeeder   # opsional: data contoh
php artisan storage:link
php artisan serve
```

Setelah itu buka **http://127.0.0.1:8000** di browser.

> Pengaturan database ada di file `.env`. Bawaannya: `DB_DATABASE=perpustakaan`, `DB_USERNAME=root`, password kosong.

---

## 🔑 Akun Demo

| Role   | Email               | Password   | Keterangan                              |
|--------|---------------------|------------|-----------------------------------------|
| Admin  | admin@example.com   | `password` | Login di http://127.0.0.1:8000/login    |
| Member | budi@example.com    | `password` | Akun bersih, cocok untuk uji booking    |
| Member | siti@example.com    | `password` | Memiliki pinjaman terlambat             |
| Member | andi@example.com    | `password` | Pinjaman jatuh tempo besok              |
| Member | dewi@example.com    | `password` | Booking aktif dan jatuh tempo hari ini  |
| Member | rina@example.com    | `password` | Akun nonaktif (login harus ditolak)     |

> Akun member di atas hanya ada jika data demo (`DemoSeeder`) dijalankan.
> Pengguna juga bisa mendaftar sendiri lewat menu **Daftar**.

---

## 📸 Tampilan

| Katalog Buku | Keranjang |
|---|---|
| ![Katalog](docs/screenshots/katalog.jpg) | ![Keranjang](docs/screenshots/keranjang.jpg) |

| Bukti Booking | Kartu Anggota |
|---|---|
| ![Bukti Booking](docs/screenshots/bukti-booking.jpg) | ![Kartu Anggota](docs/screenshots/kartu-anggota.jpg) |

| Notifikasi Admin | Master Buku |
|---|---|
| ![Notifikasi](docs/screenshots/notifikasi.jpg) | ![Master Buku](docs/screenshots/master-buku.jpg) |

| Laporan Sirkulasi | Laporan PDF |
|---|---|
| ![Laporan](docs/screenshots/laporan.jpg) | ![Laporan PDF](docs/screenshots/laporan-pdf.jpg) |

---

## 🗂️ Struktur Database (`perpustakaan`)

| Tabel                    | Keterangan                                                    |
|--------------------------|---------------------------------------------------------------|
| `users`                  | Data admin dan member (`role_id` 1 = admin, 2 = member)       |
| `kategori`               | Kategori buku                                                 |
| `buku`                   | Data buku, stok, jumlah dipinjam/dibooking, sampul            |
| `temp`                   | Keranjang member                                              |
| `booking`, `booking_detail` | Data booking dan buku yang dibooking                       |
| `pinjam`, `pinjam_detail`   | Transaksi peminjaman, status kembali, dan denda            |

---

## ❗ Kendala Umum

| Masalah                                   | Solusi                                                       |
|-------------------------------------------|--------------------------------------------------------------|
| `composer` tidak dikenali                 | Pasang Composer dari getcomposer.org                         |
| `SQLSTATE ... Connection refused`         | Nyalakan MySQL di XAMPP/Laragon                              |
| `composer install` gagal                  | Periksa koneksi internet, lalu jalankan `JALANKAN.bat` lagi  |
| Tabel tidak ditemukan / data tidak sesuai | Jalankan `RESET-DATABASE.bat`                                |
| Gambar sampul/foto tidak muncul           | Jalankan `php artisan storage:link`                          |

---

## 📄 Dokumentasi Lain

- [`docs/CATATAN_TEKNIS.md`](docs/CATATAN_TEKNIS.md): catatan pengembangan, daftar perbaikan dari script modul, dan file yang ditambahkan.
- [`PANDUAN_PENGUJIAN.md`](PANDUAN_PENGUJIAN.md): skenario pengujian tiap fitur.
- [`CHANGELOG.md`](CHANGELOG.md): riwayat perubahan versi.

---

<p align="center">
  © 2026 Muhamad Adif Rizal &amp; Hermi Kuswarini — Universitas Nusa Mandiri
</p>
