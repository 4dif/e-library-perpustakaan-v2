<?php

namespace App\Http\Controllers\Member;

use App\Models\Buku;
use App\Models\User;
use App\Models\Booking;
use App\Models\BookingDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Bagian Member
    |--------------------------------------------------------------------------
    */
    public function dataBooking(User $user)
    {
        // PERBAIKAN: member hanya boleh melihat booking miliknya sendiri
        abort_if($user->id != auth()->id(), 403);

        $data_booking = Booking::with('booking_detail', 'booking_detail.buku')->where('id_user', $user->id)->get();

        if (count($data_booking) == 0) {
            return redirect()->route('member.index')->with('info', 'Tidak ada buku yang dibooking');
        }
        return view('member.data_booking', compact('data_booking'));
    }

    public function bookingPdf(User $user)
    {
        abort_if($user->id != auth()->id(), 403);

        // PERBAIKAN: modul mengambil SEMUA data booking (semua member).
        // Seharusnya hanya booking milik user yang login.
        $data_booking = Booking::with('booking_detail', 'booking_detail.buku', 'booking_detail.buku.kategori')
            ->where('id_user', $user->id)
            ->get();

        if (count($data_booking) == 0) {
            return redirect()->route('member.index')->with('info', 'Tidak ada buku yang dibooking');
        }

        $pdf = Pdf::loadView('member.booking_pdf', compact('data_booking'));

        return $pdf->stream('data_booking.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | Bagian Admin (Transaksi Booking)
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        Booking::hapusKadaluarsa(); // hapus booking yang lewat 1x24 jam

        $booking = Booking::with('anggota')->get();
        return view('admin.booking.index', compact('booking'));
    }

    public function show(string $id)
    {
        $data_booking = Booking::with(['booking_detail' => function ($query) {
            $query->orderBy('id');
        }, 'booking_detail.buku', 'anggota'])->where('id', $id)->get();

        if (count($data_booking) == 0) {
            return redirect()->route('admin.transaksi.booking.index')->with('error', 'Data booking tidak ditemukan.');
        }
        return view('admin.booking.show', compact('data_booking'));
    }

    // PERBAIKAN: di modul tombol Hapus pada halaman Transaksi Booking memanggil fungsi destroy
    // yang belum dibuat. Saat booking dihapus, stok buku dikembalikan.
    public function destroy(string $id)
    {
        $booking = Booking::findOrFail($id);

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

        return redirect()->back()->with('success', 'Booking berhasil dihapus dan stok buku dikembalikan.');
    }
}
