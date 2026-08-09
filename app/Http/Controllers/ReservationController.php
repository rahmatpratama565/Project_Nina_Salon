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
        'service_id'       => 'required|exists:services,id',
        'reservation_date' => 'required|date|after_or_equal:today',
        'reservation_time' => 'nullable',
    ]);

    // ================= BATASI PEMESANAN DINI HARI =================
    $now = Carbon::now();

    // Jika sekarang masih jam 00:00 - 05:59
    // dan pelanggan memilih tanggal hari ini
    if (
        $now->hour < 6 &&
        Carbon::parse($request->reservation_date)->isToday()
    ) {
        return back()
            ->withInput()
            ->with('error', 'Silakan pesan di hari esok.');
    }

    // ================= CEK TOTAL RESERVASI =================
    // HANYA HITUNG PENDING & APPROVED
    $totalReservation = Reservation::where(
        'reservation_date',
        $request->reservation_date
    )
    ->whereIn('status', ['pending', 'approved'])
    ->count();

    // ================= MAX 10 RESERVASI =================
    if ($totalReservation >= 10) {
        return back()
            ->withInput()
            ->with('error', 'Reservasi penuh, silakan pilih hari lain.');
    }

       // ================= SIMPAN DATA =================

$service = Service::findOrFail($request->service_id);

$reservation = Reservation::create([

    'user_id'          => Auth::id(),

    'service_id'       => $service->id,

    'reservation_date' => $request->reservation_date,

    'reservation_time' => $request->reservation_time,

    'total_price'      => $service->price,

    'status'           => 'pending',

]);

// ================= REDIRECT KE PAYMENT =================

return redirect()

    ->route(
        'payment.create',
        $reservation->id
    )

    ->with(
        'success',
        'Reservasi berhasil dibuat. Silakan lanjutkan pembayaran.'
    );
    
    }
// =====================
// CANCEL RESERVATION
// =====================

public function cancel($id)
{
    // ================= CARI RESERVASI =================

    $reservation = Reservation::with('payments')
        ->findOrFail($id);

    // ================= CEK PEMILIK =================

    if ($reservation->user_id != Auth::id()) {

        return back()->with(
            'error',
            'Anda tidak memiliki akses.'
        );
    }

    // ================= CEK SOFT DELETE =================

    if ($reservation->trashed()) {

        return back()->with(
            'error',
            'Reservasi sudah dihapus.'
        );
    }

    // ================= CEK STATUS =================

    if ($reservation->status !== 'pending') {

        return back()->with(
            'error',
            'Hanya reservasi yang masih pending yang dapat dibatalkan.'
        );
    }

    // ================= CEK TANGGAL =================

    $reservationDate = Carbon::parse(
        $reservation->reservation_date
    );

    if ($reservationDate->lt(Carbon::today())) {

        return back()->with(
            'error',
            'Reservasi yang sudah lewat tidak dapat dibatalkan.'
        );
    }

    // ================= CEK PEMBAYARAN =================

    $payment = $reservation->payments()
        ->latest()
        ->first();

    if ($payment) {

        if (in_array($payment->payment_status, [

            'waiting_confirmation',
            'dp_paid',
            'paid'

        ])) {

            return back()->with(
                'error',
                'Reservasi tidak dapat dibatalkan karena pembayaran sudah diproses.'
            );
        }

    }

    // ================= UPDATE STATUS =================

    $reservation->update([

        'status' => 'cancel'

        // Jika nanti Anda menyeragamkan status,
        // ubah menjadi 'cancelled'

    ]);

    // ================= REDIRECT =================

    return back()->with(
        'success',
        'Reservasi berhasil dibatalkan.'
    );
}

 // =====================
// HAPUS RESERVASI
// =====================

public function destroy($id)
{
    // ================= CARI RESERVASI =================

    $reservation = Reservation::with('payments')
        ->findOrFail($id);

    // ================= CEK PEMILIK =================

    if ($reservation->user_id != Auth::id()) {

        return back()->with(
            'error',
            'Anda tidak memiliki akses.'
        );
    }

    // ================= CEK SOFT DELETE =================

    if ($reservation->trashed()) {

        return back()->with(
            'error',
            'Reservasi sudah dihapus.'
        );
    }

    // ================= CEK STATUS =================

    if ($reservation->status !== 'pending') {

        return back()->with(
            'error',
            'Hanya reservasi yang masih pending yang dapat dihapus.'
        );
    }

    // ================= CEK TANGGAL =================

    $reservationDate = Carbon::parse(
        $reservation->reservation_date
    );

    if ($reservationDate->lt(Carbon::today())) {

        return back()->with(
            'error',
            'Reservasi yang sudah lewat tidak dapat dihapus.'
        );
    }

    // ================= CEK PEMBAYARAN =================

    $payment = $reservation->payments()
        ->latest()
        ->first();

    if (
        $payment &&
        in_array($payment->payment_status, [
            'waiting_confirmation',
            'dp_paid',
            'paid'
        ])
    ) {

        return back()->with(
            'error',
            'Reservasi tidak dapat dihapus karena pembayaran sudah diproses.'
        );
    }

    // ================= SOFT DELETE =================

    $reservation->delete();

    // ================= REDIRECT =================

    return back()->with(
        'success',
        'Reservasi berhasil dihapus.'
    );
}

public function history()
{
    $reservations = Reservation::with([
            'service',
            'payments'
        ])
        ->where('user_id', Auth::id())
        ->latest('created_at')
        ->paginate(10);

    $reservations->getCollection()->transform(function ($reservation) {

        $reservation->latestPayment = $reservation->payments
            ->sortByDesc('created_at')
            ->first();

        return $reservation;
    });

    return view(
        'pelanggan.reservation.history',
        compact('reservations')
    );
}

public function detail($id)
{
    $reservation = Reservation::with([
            'service',
            'user',
            'payments'
        ])
        ->findOrFail($id);

    // ================= CEK PEMILIK =================

    if ($reservation->user_id !== Auth::id()) {

        abort(403);
    }

    // ================= AMBIL PEMBAYARAN TERBARU =================

    $payment = $reservation->payments
        ->sortByDesc('created_at')
        ->first();

    return view(
        'pelanggan.payment.detail',
        compact(
            'reservation',
            'payment'
        )
    );
}

}