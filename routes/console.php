<?php

use App\Models\Booking;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// TAMBAHAN: hapus otomatis booking yang sudah lewat 1x24 jam (Kebutuhan Sistem no. 4)
Artisan::command('booking:hapus-kadaluarsa', function () {
    $jumlah = Booking::hapusKadaluarsa();
    $this->info("{$jumlah} booking kadaluarsa dihapus.");
})->purpose('Hapus booking yang sudah lewat batas ambil 1x24 jam');

Schedule::command('booking:hapus-kadaluarsa')->everyMinute();
