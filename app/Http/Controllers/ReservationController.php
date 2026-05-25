<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReservationController extends Controller
{
    // =====================
    // FORM BOOKING
    // =====================

    public function create($service_id)
    {
        $service = Service::findOrFail($service_id);

        return view(
            'pelanggan.reservation.create',
            compact('service')
        );
    }

    // =====================
    // SIMPAN BOOKING
    // =====================

    public function store(Request $request)
    {
        // ================= VALIDASI =================

        $request->validate([

            'service_id' => 'required|exists:services,id',

            'reservation_date' => 'required|date',

            'reservation_time' => 'nullable',
        ]);

        // ================= CEK TOTAL RESERVASI =================
        // HANYA HITUNG PENDING & APPROVED

        $totalReservation = Reservation::where(
            'reservation_date',
            $request->reservation_date
        )
        ->whereIn(
            'status',
            ['pending', 'approved']
        )
        ->count();

        // ================= MAX 10 RESERVASI =================

        if ($totalReservation >= 10) {

            return back()->with(
                'error',
                'Reservasi penuh, silakan pilih hari lain'
            );
        }

        // ================= SIMPAN DATA =================

        Reservation::create([

            'user_id' => Auth::id(),

            'service_id' => $request->service_id,

            'reservation_date' => $request->reservation_date,

            'reservation_time' => $request->reservation_time,

            'status' => 'pending',
        ]);

        // ================= REDIRECT =================

        return redirect('/dashboard')->with(
            'success',
            'Booking berhasil dibuat'
        );
    }

    // =====================
    // CANCEL RESERVATION
    // =====================

    public function cancel($id)
    {
        // ================= CARI RESERVASI =================

        $reservation = Reservation::findOrFail($id);

        // ================= CEK PEMILIK =================

        if ($reservation->user_id != Auth::id()) {

            return back()->with(
                'error',
                'Anda tidak memiliki akses'
            );
        }

        // ================= CEK STATUS =================

        if ($reservation->status == 'success') {

            return back()->with(
                'error',
                'Reservasi yang sudah selesai tidak bisa dibatalkan'
            );
        }

        // ================= CEK TANGGAL =================
        // JIKA SUDAH LEWAT MAKA TIDAK BISA CANCEL

        $reservationDate = Carbon::parse(
            $reservation->reservation_date
        );

        if ($reservationDate->isPast()) {

            return back()->with(
                'error',
                'Reservasi sudah lewat dan tidak bisa dibatalkan'
            );
        }

        // ================= UPDATE STATUS =================

        $reservation->update([

            'status' => 'cancel'
        ]);

        // ================= REDIRECT =================

        return back()->with(
            'success',
            'Reservasi berhasil dibatalkan'
        );
    }

  // =====================
// HAPUS RESERVASI
// =====================

public function destroy($id)
{
    // ================= CARI DATA =================

    $reservation = Reservation::findOrFail($id);

    // ================= CEK PEMILIK =================

    if ($reservation->user_id != Auth::id()) {

        return back()->with(
            'error',
            'Anda tidak memiliki akses'
        );
    }

    // ================= CEK TANGGAL =================
    // JIKA SUDAH LEWAT MAKA TIDAK BISA HAPUS

    $reservationDate = Carbon::parse(
        $reservation->reservation_date
    );

    if ($reservationDate->isPast()) {

        return back()->with(
            'error',
            'Reservasi yang sudah lewat tidak bisa dihapus'
        );
    }

    // ================= HAPUS DATA =================

    $reservation->delete();

    // ================= REDIRECT =================

    return back()->with(
        'success',
        'Reservasi berhasil dihapus'
    );
}
}