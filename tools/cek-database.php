<?php
/**
 * Dipakai oleh JALANKAN.bat / jalankan.sh (tidak perlu dijalankan manual).
 *
 * Membaca pengaturan database dari file .env, membuat database jika belum ada,
 * lalu memberi kode keluar:
 *   0 = database sudah berisi tabel aplikasi (tidak perlu migrate --seed lagi)
 *   1 = database masih kosong (perlu migrate --seed)
 *   2 = MySQL tidak bisa dihubungi (belum dinyalakan / pengaturan salah)
 *   3 = database berisi tabel dengan struktur LAMA / berbeda dari proyek ini
 *       (misalnya database dari latihan modul sebelumnya) -> perlu direset
 */

/**
 * Membaca daftar kolom tiap tabel aplikasi dari database/sql/perpustakaan.sql,
 * yang strukturnya sama dengan file migration proyek.
 */
function skemaProyek(): array
{
    $sql = file_get_contents(__DIR__ . '/../database/sql/perpustakaan.sql');
    $tabelApp = ['users', 'kategori', 'buku', 'temp', 'booking', 'booking_detail', 'pinjam', 'pinjam_detail'];
    $hasil = [];
    preg_match_all('/CREATE TABLE `(\w+)` \((.*?)\n\)/s', $sql, $m, PREG_SET_ORDER);
    foreach ($m as $blok) {
        if (!in_array($blok[1], $tabelApp, true)) {
            continue;
        }
        preg_match_all('/^\s*`(\w+)`\s/m', $blok[2], $kolom);
        $hasil[$blok[1]] = $kolom[1];
    }
    return $hasil;
}

if (($argv[1] ?? '') === '--skema') {
    foreach (skemaProyek() as $t => $k) {
        echo $t . ': ' . implode(', ', $k) . "\n";
    }
    exit(0);
}

$envFile = __DIR__ . '/../.env';
if (!is_file($envFile)) {
    fwrite(STDERR, "File .env tidak ditemukan.\n");
    exit(2);
}

$env = [];
foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
        continue;
    }
    [$key, $value] = explode('=', $line, 2);
    $env[trim($key)] = trim(trim($value), "\"'");
}

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '3306';
$name = $env['DB_DATABASE'] ?? 'perpustakaan';
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';

if (!preg_match('/^[A-Za-z0-9_]+$/', $name)) {
    fwrite(STDERR, "Nama database di .env tidak valid: {$name}\n");
    exit(2);
}

try {
    $pdo = new PDO("mysql:host={$host};port={$port}", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 3,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $cek = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = ? AND table_name = ?'
    );
    $cek->execute([$name, 'users']);
    $adaTabel = (int) $cek->fetchColumn() > 0;
    if (!$adaTabel) {
        exit(1);
    }

    // Bandingkan struktur tabel di database dengan struktur proyek
    $ambil = $pdo->prepare(
        'SELECT COLUMN_NAME FROM information_schema.columns WHERE table_schema = ? AND table_name = ?'
    );
    $beda = [];
    foreach (skemaProyek() as $tabel => $kolomProyek) {
        $ambil->execute([$name, $tabel]);
        $kolomDb = $ambil->fetchAll(PDO::FETCH_COLUMN);
        if (!$kolomDb) {
            $beda[] = "tabel `{$tabel}` belum ada";
            continue;
        }
        $lebih = array_diff($kolomDb, $kolomProyek);
        $kurang = array_diff($kolomProyek, $kolomDb);
        if ($lebih) {
            $beda[] = "tabel `{$tabel}` punya kolom yang tidak dipakai proyek: " . implode(', ', $lebih);
        }
        if ($kurang) {
            $beda[] = "tabel `{$tabel}` kekurangan kolom: " . implode(', ', $kurang);
        }
    }
    if ($beda) {
        echo "Struktur database `{$name}` berbeda dengan proyek ini:\n";
        foreach ($beda as $baris) {
            echo "  - {$baris}\n";
        }
        exit(3);
    }
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(2);
}
