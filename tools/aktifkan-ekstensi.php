<?php
/**
 * Dipakai oleh JALANKAN.bat / jalankan.sh (tidak perlu dijalankan manual).
 *
 * Mengaktifkan ekstensi PHP yang dibutuhkan aplikasi (gd, zip, dll.) di php.ini
 * yang sedang dipakai, dengan membuang tanda ";" di depan baris extension=...
 * Salinan php.ini asli disimpan sebagai php.ini.bak-elibrary.
 *
 * Kode keluar: 0 = semua ekstensi sudah/berhasil diaktifkan, 1 = gagal.
 * Opsional: argumen pertama = path php.ini (untuk pengujian).
 */

$wajib = ['gd', 'zip', 'mbstring', 'fileinfo', 'openssl', 'pdo_mysql'];

$kurang = array_values(array_filter($wajib, fn ($e) => !extension_loaded($e)));
$iniFile = $argv[1] ?? php_ini_loaded_file();

if (!$kurang && !isset($argv[1])) {
    echo "Semua ekstensi PHP yang dibutuhkan sudah aktif.\n";
    exit(0);
}

if (!$iniFile || !is_file($iniFile)) {
    fwrite(STDERR, "php.ini tidak ditemukan. Aktifkan manual: " . implode(', ', $kurang) . "\n");
    exit(1);
}
if (!is_writable($iniFile)) {
    fwrite(STDERR, "php.ini tidak bisa diubah ({$iniFile}). Jalankan sebagai Administrator,\n"
        . "atau buka file itu dan hapus tanda ; di depan: extension=" . implode(', extension=', $kurang) . "\n");
    exit(1);
}

$isi = file_get_contents($iniFile);
$asli = $isi;
$target = isset($argv[1]) ? $wajib : $kurang;

foreach ($target as $ext) {
    // Sudah aktif di php.ini (tanpa ;) -> lewati
    if (preg_match('/^[ \t]*extension[ \t]*=[ \t]*"?(php_)?' . $ext . '(\.dll|\.so)?"?[ \t]*\r?$/mi', $isi)) {
        continue;
    }
    $pola = '/^[ \t]*;[ \t]*extension[ \t]*=[ \t]*"?(php_)?' . $ext . '(\.dll|\.so)?"?[ \t]*(\r?)$/mi';
    if (preg_match($pola, $isi)) {
        $isi = preg_replace($pola, 'extension=' . $ext . '$3', $isi, 1);
    } else {
        $isi = rtrim($isi) . PHP_EOL . 'extension=' . $ext . PHP_EOL;
    }
    echo "Mengaktifkan ekstensi: {$ext}\n";
}

if ($isi !== $asli) {
    copy($iniFile, $iniFile . '.bak-elibrary');
    file_put_contents($iniFile, $isi);
    echo "php.ini diperbarui: {$iniFile}\n";
}
exit(0);
