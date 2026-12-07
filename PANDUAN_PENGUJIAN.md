# Panduan Pengujian — E-Library Kompleks TNI

Dokumen ini memetakan **tiga kelompok fitur Final Project** ke fitur di aplikasi, lengkap dengan langkah uji
dan hasil yang diharapkan.

## Persiapan
```bash
php artisan migrate:fresh --seed            # struktur + admin
php artisan db:seed --class=DemoSeeder      # data contoh untuk pengujian
php artisan storage:link
php artisan serve
```

| Akun | Email | Password | Kondisi data demo |
|---|---|---|---|
| Admin | admin@example.com | password | — |
| Member | budi@example.com | password | Bersih, untuk uji alur dari awal |
| Member | siti@example.com | password | Pinjaman terlambat (jatuh tempo 5 hari lalu) + 1 buku di keranjang |
| Member | andi@example.com | password | Pinjaman jatuh tempo besok |
| Member | dewi@example.com | password | Booking aktif + pinjaman jatuh tempo hari ini |
| Member | rina@example.com | password | Akun **nonaktif** |

Data demo berisi 6 kategori, 16 buku bercover (1 stok habis), 8 transaksi pinjam dalam 75 hari terakhir
(tepat waktu, terlambat dengan denda, dan masih dipinjam), 1 booking aktif, dan 1 isi keranjang.

---

## 01 · Login, Autentikasi, dan Manajemen Profil

| No | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| 1.1 | Login admin | Buka `/login`, isi admin@example.com / password | Masuk ke Dashboard admin |
| 1.2 | Login admin gagal | Password salah | Muncul toastr "Login gagal..." |
| 1.3 | Member login di halaman admin | Login `/login` dengan budi@example.com | Ditolak: "Anda harus login sebagai admin." |
| 1.4 | Registrasi member | Katalog → Login → *Daftar di sini*, isi form (password < 8 karakter dulu) | Muncul pesan validasi di bawah input; setelah benar muncul "Akun berhasil didaftarkan" |
| 1.5 | Login member | Katalog → Login → budi@example.com | Kembali ke katalog, menu Keranjang/Booking/Pinjam muncul |
| 1.6 | Akun nonaktif | Login dengan rina@example.com | Ditolak: "Akun Anda tidak aktif." |
| 1.7 | Proteksi role | Saat login member, buka `/admin/dashboard` | Diarahkan ke katalog dengan pesan "Akses ditolak." |
| 1.8 | Proteksi login | Logout, klik *Tambah ke keranjang* | Pesan "Akses ditolak, Anda belum login." |
| 1.9 | Proteksi data member lain | Login budi, buka `/member/data-keranjang/{id siti}` | Error 403 |
| 1.10 | Ubah profil | Menu profil → *Klik untuk Ubah Profil* → ganti nama & foto (> 1 MB untuk uji validasi) | Foto > 1 MB ditolak; foto valid tersimpan & tampil di navbar |
| 1.11 | Ganti password | Menu → Ganti Password, isi password saat ini salah | "Gagal, password saat ini salah"; jika benar → berhasil, login ulang dengan password baru |
| 1.12 | Kartu anggota | Member: menu profil → Kartu Anggota | PDF kartu berisi foto, nama, nomor TNI-xxxxxx |
| 1.13 | Logout | Menu → Logout | Kembali ke katalog, pesan "Anda telah logout." |

## 02 · Manajemen Data Master (Admin)

| No | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| 2.1 | Tambah kategori | Master → Kategori → *Tambah Kategori* | Kategori baru muncul (jumlah buku 0) |
| 2.2 | Kategori kembar | Tambah kategori "Pemrograman" | Ditolak: "Nama kategori sudah ada!" |
| 2.3 | Ubah kategori | Klik kartu kategori → ubah nama | Nama berubah |
| 2.4 | Hapus kategori terpakai | Klik "Pemrograman" → Hapus | Ditolak karena masih dipakai buku |
| 2.5 | Hapus kategori kosong | Hapus kategori dari 2.1 | Terhapus (konfirmasi SweetAlert) |
| 2.6 | Tambah buku | Master → Buku → Tambah, kosongkan kategori | Validasi "Kategori buku harus dipilih"; isian lain tidak hilang |
| 2.7 | Tambah buku + cover | Isi lengkap + gambar | Buku tampil di tabel dan di katalog member |
| 2.8 | Detail & edit buku | Ikon mata / pensil | Data tampil; perubahan tersimpan; cover lama diganti |
| 2.9 | Hapus buku | Ikon hapus pada buku yang belum pernah dipinjam | Terhapus; buku yang ada di riwayat pinjam ditolak dengan pesan |
| 2.10 | Tambah user | Master → User → Tambah User tanpa memilih role | Ditolak "Role wajib dipilih"; jika lengkap, password default `password` |
| 2.11 | Edit / nonaktifkan user | Edit user → Status *Tidak Aktif* | User tidak bisa login |
| 2.12 | Reset password | Ikon gembok | Password user kembali `password` |
| 2.13 | Cetak kartu anggota | Ikon kartu (hijau) | PDF kartu anggota user tersebut |
| 2.14 | Pencarian tabel | Ketik di kolom *Search* DataTables | Tabel tersaring |

## 03 · Manajemen Transaksi dan Laporan

### Alur member (pakai budi@example.com)
| No | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| 3.1 | Cari & filter katalog | Ketik "data", pilih kategori, urutkan *Terpopuler*, centang *Hanya tersedia* | Hasil sesuai filter, jumlah hasil tampil |
| 3.2 | Detail buku | Klik *Detail* | Modal berisi data buku + tombol keranjang |
| 3.3 | Tambah ke keranjang | Tambah 1 buku | Badge Keranjang bertambah |
| 3.4 | Buku dobel | Tambah buku yang sama lagi | Ditolak "Buku sudah ada di keranjang..." |
| 3.5 | Batas 3 buku | Tambah sampai 4 buku | Buku ke-4 ditolak |
| 3.6 | Buku stok habis | Cari "Kecerdasan Buatan" | Label *Tidak Tersedia*, tanpa tombol keranjang |
| 3.7 | Selesai booking | Keranjang → *Selesai Booking* | Booking tersimpan, stok buku berkurang, keranjang kosong |
| 3.8 | Bukti booking | Menu Booking → *Cetak Bukti* | PDF bukti booking; hitung mundur sisa waktu ambil tampil |
| 3.9 | Booking ganda | Coba tambah keranjang lagi | Ditolak "Masih ada buku yang belum diambil..." |

### Alur admin
| No | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| 3.10 | Proses pinjam | Transaksi → Booking → Detail → isi denda/hari & lama pinjam → *Proses Pinjam* | Booking hilang, muncul di Peminjaman; stok "dibooking" pindah ke "dipinjam" |
| 3.11 | Validasi proses pinjam | Kosongkan lama pinjam | Ditolak (wajib diisi, minimal 1 hari) |
| 3.12 | Hapus booking | Booking → Hapus | Booking terhapus, stok buku kembali |
| 3.13 | Pengembalian | Peminjaman → *Kembalikan* pada pinjaman siti (terlambat) | Pindah ke Pengembalian, denda terhitung, stok kembali +1 |
| 3.14 | Filter & export | Peminjaman → pilih tanggal → Filter / Export PDF / Export Excel | Data tersaring, file PDF & XLSX terunduh |
| 3.15 | Laporan sirkulasi | Laporan → pilih periode → *Cetak PDF* | Ringkasan, buku/anggota teraktif, detail & PDF berkop |
| 3.16 | Dashboard | Buka Dashboard | Statistik, grafik 6 bulan, grafik kategori, buku populer, daftar terlambat/jatuh tempo, booking terbaru |
| 3.17 | Notifikasi | Klik lonceng di navbar | Jumlah booking menunggu, terlambat, jatuh tempo hari ini |

### Pengingat & otomatisasi
| No | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| 3.18 | Pengingat terlambat | Login siti@example.com | Banner merah "terlambat ... hari" + denda berjalan |
| 3.19 | Pengingat jatuh tempo | Login andi / dewi | Banner kuning jatuh tempo; dewi juga melihat banner booking |
| 3.20 | Sedang pinjam & riwayat | Menu Sedang Pinjam / Riwayat (siti, budi) | Data, denda & keterlambatan tampil benar |
| 3.21 | Hapus booking otomatis | Ubah `batas_ambil` booking dewi ke waktu lampau di phpMyAdmin, lalu buka katalog atau jalankan `php artisan booking:hapus-kadaluarsa` | Booking terhapus, stok buku kembali |
