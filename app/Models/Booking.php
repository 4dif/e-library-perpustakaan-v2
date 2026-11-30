<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    use HasFactory;
    protected $table = 'booking';

    protected $guarded = [
        'id',
    ];

    public function booking_detail()
    {
        return $this->hasMany(BookingDetail::class, 'id_booking', 'id_booking');
    }

    public function anggota()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * TAMBAHAN (Kebutuhan Sistem no. 4): hapus otomatis booking yang sudah lewat 1x24 jam
     * dan kembalikan stok bukunya. Dipanggil dari command "booking:hapus-kadaluarsa"
     * (scheduler) dan juga setiap halaman katalog / transaksi booking dibuka.
     */
    public static function hapusKadaluarsa(): int
    {
        $kadaluarsa = self::where('batas_ambil', '<', now())->get();

        foreach ($kadaluarsa as $booking) {
            DB::transaction(function () use ($booking) {
                $details = BookingDetail::where('id_booking', $booking->id_booking)->get();
                foreach ($details as $detail) {
                    Buku::where('id', $detail->id_buku)->update([
                        'stok' => DB::raw('stok + 1'),
                        'dibooking' => DB::raw('IF(dibooking > 0, dibooking - 1, 0)'),
                    ]);
                }
                BookingDetail::where('id_booking', $booking->id_booking)->delete();
                $booking->delete();
            });
        }

        return $kadaluarsa->count();
    }
}
