@echo off
setlocal EnableExtensions EnableDelayedExpansion
title E-Library Kompleks TNI - Menjalankan aplikasi
cd /d "%~dp0"
set "MODE_RESET=0"
if /i "%~1"=="reset" set "MODE_RESET=1"

echo ==========================================================
echo   E-LIBRARY KOMPLEKS TNI  -  Klik sekali, langsung jalan
echo ==========================================================
echo.

rem ---------------------------------------------------------
rem 1. Cari PHP (PATH, Laragon, atau XAMPP)
rem ---------------------------------------------------------
where php >nul 2>nul && goto php_ok

set "PHPDIR="
for /d %%D in ("C:\laragon\bin\php\php-*") do set "PHPDIR=%%~fD"
if not defined PHPDIR for /d %%D in ("D:\laragon\bin\php\php-*") do set "PHPDIR=%%~fD"
if defined PHPDIR if exist "!PHPDIR!\php.exe" (
    set "PATH=!PHPDIR!;!PATH!"
    goto php_ok
)
if exist "C:\xampp\php\php.exe" (
    set "PATH=C:\xampp\php;!PATH!"
    goto php_ok
)
if exist "D:\xampp\php\php.exe" (
    set "PATH=D:\xampp\php;!PATH!"
    goto php_ok
)
echo [GAGAL] PHP tidak ditemukan.
echo         Pasang Laragon atau XAMPP terlebih dahulu, lalu klik file ini lagi.
goto selesai_gagal

:php_ok
php -r "exit(version_compare(PHP_VERSION, '8.2.0', '<') ? 1 : 0);"
if errorlevel 1 (
    echo [GAGAL] Versi PHP terlalu lama. Dibutuhkan PHP 8.2 atau lebih baru.
    php -v
    goto selesai_gagal
)
echo [OK] PHP ditemukan.

rem ---------------------------------------------------------
rem 1b. Aktifkan ekstensi PHP yang dibutuhkan (gd, zip, dll.)
rem ---------------------------------------------------------
php tools\aktifkan-ekstensi.php
if errorlevel 1 goto selesai_gagal
php -r "foreach (['gd','zip','mbstring','fileinfo','openssl','pdo_mysql'] as $e) { if (extension_loaded($e) === false) { echo 'Ekstensi belum aktif: '.$e.PHP_EOL; exit(1); } } exit(0);"
if errorlevel 1 (
    echo [GAGAL] Ekstensi PHP di atas belum aktif. Buka php.ini lalu hapus tanda ; di depan baris extension=nama_ekstensi.
    goto selesai_gagal
)
echo [OK] Ekstensi PHP siap.

rem ---------------------------------------------------------
rem 2. Pasang library Laravel (hanya saat pertama kali)
rem ---------------------------------------------------------
if exist "vendor\autoload.php" goto vendor_ok

set "COMPOSER_CMD="
where composer >nul 2>nul && set "COMPOSER_CMD=composer"
if not defined COMPOSER_CMD if exist "C:\laragon\bin\composer\composer.bat" set "COMPOSER_CMD=C:\laragon\bin\composer\composer.bat"
if not defined COMPOSER_CMD if exist "C:\laragon\bin\composer\composer.phar" set "COMPOSER_CMD=php C:\laragon\bin\composer\composer.phar"
if not defined COMPOSER_CMD if exist "composer.phar" set "COMPOSER_CMD=php composer.phar"
if not defined COMPOSER_CMD (
    echo [GAGAL] Composer tidak ditemukan.
    echo         Pasang Composer dari https://getcomposer.org lalu klik file ini lagi.
    goto selesai_gagal
)

echo.
echo [..] Memasang library Laravel. Pertama kali butuh internet, sekitar 1-5 menit...
call %COMPOSER_CMD% install --no-interaction --prefer-dist --no-dev
if not exist "vendor\autoload.php" (
    echo [GAGAL] composer install tidak berhasil. Periksa koneksi internet lalu coba lagi.
    goto selesai_gagal
)

:vendor_ok
echo [OK] Library Laravel siap.

rem ---------------------------------------------------------
rem 3. File .env dan kunci aplikasi
rem ---------------------------------------------------------
if not exist ".env" (
    copy /y ".env.example" ".env" >nul
    php artisan key:generate --force
)
findstr /r /c:"^APP_KEY=base64:" ".env" >nul || php artisan key:generate --force
echo [OK] File .env siap.

rem ---------------------------------------------------------
rem 4. Pastikan MySQL menyala dan database tersedia
rem ---------------------------------------------------------
set "SUDAH_COBA_START=0"

:cek_db
php tools\cek-database.php
set "DBSTAT=!errorlevel!"
if "!DBSTAT!"=="1" goto db_kosong
if "!MODE_RESET!"=="1" if "!DBSTAT!"=="0" goto db_reset_tanya
if "!DBSTAT!"=="0" goto db_terisi
if "!DBSTAT!"=="3" goto db_beda

if "!SUDAH_COBA_START!"=="0" (
    set "SUDAH_COBA_START=1"
    if exist "C:\xampp\mysql_start.bat" (
        echo [..] Mencoba menyalakan MySQL XAMPP...
        start "MySQL XAMPP" /min "C:\xampp\mysql_start.bat"
        timeout /t 6 /nobreak >nul
        goto cek_db
    )
)
echo.
echo [PERINGATAN] MySQL belum menyala.
echo     Buka Laragon lalu klik "Start All", atau buka XAMPP lalu klik "Start" pada MySQL.
echo     Setelah MySQL menyala, tekan tombol apa saja di jendela ini.
pause >nul
goto cek_db

:db_kosong
echo [..] Database masih kosong. Membuat tabel dan data awal...
php artisan migrate --seed --force
if errorlevel 1 (
    echo [GAGAL] Gagal membuat tabel database.
    goto selesai_gagal
)
echo [..] Mengisi data contoh untuk pengujian...
php artisan db:seed --class=DemoSeeder --force
goto db_ok

:db_beda
echo.
echo [PERINGATAN] Database lama terdeteksi. Strukturnya berbeda dengan proyek ini
echo              (lihat daftar di atas), sehingga menyimpan data bisa error.

:db_reset_tanya
echo.
echo   Reset database: SEMUA data di database "perpustakaan" akan DIHAPUS,
echo   lalu diisi ulang dengan akun admin dan data contoh.
choice /c YN /m "  Reset database sekarang"
if errorlevel 2 goto db_tanpa_reset
echo [..] Mereset database...
php artisan migrate:fresh --seed --force
if errorlevel 1 (
    echo [GAGAL] Reset database tidak berhasil.
    goto selesai_gagal
)
echo [..] Mengisi data contoh untuk pengujian...
php artisan db:seed --class=DemoSeeder --force
goto db_ok

:db_tanpa_reset
if "!DBSTAT!"=="3" echo [PERINGATAN] Lanjut tanpa reset. Fitur yang memakai tabel di atas bisa error.
goto db_ok

:db_terisi
php artisan migrate --force >nul 2>nul

:db_ok
echo [OK] Database siap.

rem ---------------------------------------------------------
rem 5. Folder gambar dan cache
rem ---------------------------------------------------------
if not exist "public\storage" php artisan storage:link >nul 2>nul
php artisan optimize:clear >nul 2>nul
echo [OK] Penyimpanan gambar siap.

rem ---------------------------------------------------------
rem 6. Jalankan aplikasi dan buka browser
rem ---------------------------------------------------------
echo.
echo ==========================================================
echo   APLIKASI BERJALAN di  http://127.0.0.1:8000
echo.
echo   Admin  : http://127.0.0.1:8000/login
echo            admin@example.com / password
echo   Member : budi@example.com, siti@example.com, andi@example.com,
echo            dewi@example.com (semua password: password)
echo.
echo   JANGAN tutup jendela ini selama aplikasi dipakai.
echo   Untuk berhenti: tutup jendela ini atau tekan Ctrl+C.
echo ==========================================================
echo.

start "" powershell -NoProfile -WindowStyle Hidden -Command "Start-Sleep -Seconds 3; Start-Process 'http://127.0.0.1:8000'"
php artisan serve --host=127.0.0.1 --port=8000
goto :eof

:selesai_gagal
echo.
echo Tekan tombol apa saja untuk menutup jendela ini.
pause >nul
exit /b 1
