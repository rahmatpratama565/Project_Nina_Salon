<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;

class ReservationController extends Controller
{
    // =====================
    // TAMPILKAN SEMUA RESERVASI
    // =====================

    public function index()
    {
        $reservations = Reservation::with([
                'user',
                'service'
            ])
            ->latest()
            ->get();

        return view(
            'admin.reservation.index',
            compact('reservations')
        );
    }

    // =====================
    // UPDATE STATUS
    // =====================

    public function updateStatus($id, $status)
    {
        $reservation = Reservation::findOrFail($id);

        // VALIDASI STATUS

        if (
            !in_array(
                $status,
                ['pending', 'approved', 'rejected']
            )
        ) {
            abort(400, 'Status tidak valid');
        }

        // UPDATE STATUS

        $reservation->update([

            'status' => $status
        ]);

        // REDIRECT

        return back()->with(
            'success',
            'Status berhasil diubah'
        );
    }

    // =====================
    // HAPUS RESERVASI
    // =====================

    public function destroy($id)
    {
        // FIND RESERVATION

        $reservation = Reservation::findOrFail($id);

        // DELETE

        $reservation->delete();

        // REDIRECT

        return back()->with(
            'success',
            'Reservasi berhasil dihapus'
        );
    }
}