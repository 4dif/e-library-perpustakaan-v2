#!/usr/bin/env bash
# E-Library Kompleks TNI - jalankan dengan satu perintah (macOS / Linux):  ./jalankan.sh
set -e
cd "$(dirname "$0")"

command -v php >/dev/null || { echo "[GAGAL] PHP tidak ditemukan. Pasang PHP 8.2+ terlebih dahulu."; exit 1; }
php -r "exit(version_compare(PHP_VERSION, '8.2.0', '<') ? 1 : 0);" || { echo "[GAGAL] Dibutuhkan PHP 8.2 atau lebih baru."; exit 1; }
php tools/aktifkan-ekstensi.php || exit 1
php -r "foreach (['gd','zip','mbstring','fileinfo','openssl','pdo_mysql'] as \$e) { if (!extension_loaded(\$e)) { echo 'Ekstensi belum aktif: '.\$e.PHP_EOL; exit(1); } }" || exit 1

if [ ! -f vendor/autoload.php ]; then
  command -v composer >/dev/null || { echo "[GAGAL] Composer tidak ditemukan. Pasang dari https://getcomposer.org"; exit 1; }
  echo "[..] Memasang library Laravel (butuh internet)..."
  composer install --no-interaction --prefer-dist --no-dev
fi

if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --force
fi
grep -q '^APP_KEY=base64:' .env || php artisan key:generate --force

while true; do
  set +e
  php tools/cek-database.php
  status=$?
  set -e
  if [ "$status" = "3" ] || { [ "$status" = "0" ] && [ "${1:-}" = "reset" ]; }; then
    echo "Reset database: SEMUA data di database perpustakaan akan dihapus lalu diisi ulang."
    read -r -p "Reset sekarang? [y/N] " jawab
    if [ "$jawab" = "y" ] || [ "$jawab" = "Y" ]; then
      php artisan migrate:fresh --seed --force
      php artisan db:seed --class=DemoSeeder --force
    fi
    break
  fi
  if [ "$status" = "0" ]; then php artisan migrate --force >/dev/null 2>&1 || true; break; fi
  if [ "$status" = "1" ]; then
    echo "[..] Membuat tabel dan data awal..."
    php artisan migrate --seed --force
    php artisan db:seed --class=DemoSeeder --force
    break
  fi
  echo "[!] MySQL belum menyala. Nyalakan MySQL, lalu tekan Enter."
  read -r _
done

[ -e public/storage ] || php artisan storage:link >/dev/null 2>&1 || true
php artisan optimize:clear >/dev/null 2>&1 || true

echo
echo "Aplikasi berjalan di http://127.0.0.1:8000  (admin@example.com / password)"
echo "Tekan Ctrl+C untuk berhenti."
( sleep 3; (command -v open >/dev/null && open http://127.0.0.1:8000) || (command -v xdg-open >/dev/null && xdg-open http://127.0.0.1:8000) ) >/dev/null 2>&1 &
php artisan serve --host=127.0.0.1 --port=8000
