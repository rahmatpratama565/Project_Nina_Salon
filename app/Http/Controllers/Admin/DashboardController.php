<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\Category;
use App\Models\Setting;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
       // =====================
// FILTER TAHUN
// =====================
$year = $request->year ?? now()->year;

// =====================
// STATISTIK
// =====================
$total     = Reservation::count();
$pending   = Reservation::where('status', 'pending')->count();
$approved  = Reservation::where('status', 'approved')->count();
$rejected  = Reservation::where('status', 'rejected')->count();

$services   = Service::count();
$categories = Category::count();

// =====================
// CHART DATA RESERVASI (12 BULAN)
// =====================
$reservasiRaw = Reservation::selectRaw("
        MONTH(reservation_date) as month,
        COUNT(*) as total
    ")
    ->whereYear('reservation_date', $year)
    ->groupBy('month')
    ->pluck('total', 'month')
    ->toArray();

// =====================
// CHART DATA PENDAPATAN
// HANYA RESERVASI APPROVED
// =====================
$incomeRaw = [];

$reservations = Reservation::with('payments')
    ->where('status', 'approved')
    ->whereYear('reservation_date', $year)
    ->get();

foreach ($reservations as $reservation) {

    $payment = $reservation->payments
        ->sortByDesc('created_at')
        ->first();

    if (!$payment) {
        continue;
    }

    $month = \Carbon\Carbon::parse($reservation->reservation_date)->month;

    if (!isset($incomeRaw[$month])) {
        $incomeRaw[$month] = 0;
    }

    switch ($payment->payment_status) {

        case 'dp_paid':
            $incomeRaw[$month] += $payment->dp_amount;
            break;

        case 'paid':
            $incomeRaw[$month] += $payment->total_amount;
            break;
    }
}

// =====================
// 12 BULAN FULL
// =====================
$chartReservasi = [];
$chartIncome    = [];

for ($i = 1; $i <= 12; $i++) {

    $chartReservasi[] = $reservasiRaw[$i] ?? 0;
    $chartIncome[]    = $incomeRaw[$i] ?? 0;
}

// =====================
// RECENT RESERVATION
// =====================
$recent = Reservation::with([
        'service',
        'payments'
    ])
    ->latest()
    ->take(5)
    ->get();

// =====================
// CALENDAR EVENTS
// =====================

$calendarEvents = Reservation::with([
    'user',
    'service'
])
->whereIn('status', ['pending', 'approved'])
->get()
->map(function ($r) {

    return [
        'title' => $r->user->name . ' - ' . $r->service->name,
        'start' => $r->reservation_date,
        'color' => $r->status == 'approved'
            ? '#22c55e'
            : '#f59e0b',
    ];

});


        // =====================
        // RETURN VIEW
        // =====================
       return view('admin.dashboard', compact(
            'total',
            'pending',
            'approved',
            'rejected',
            'services',
            'categories',
            'chartReservasi',
            'chartIncome',
            'recent',
            'year',
            'calendarEvents'
        ));
    }

    public function toggleMaintenance(Request $request)
{
    $setting = Setting::first();

    if (!$setting) {
        $setting = Setting::create([
            'server_down' => false,
            'maintenance_message' => 'Server sedang maintenance. Silakan coba kembali beberapa saat lagi.',
        ]);
    }

    $setting->update([
        'server_down' => !$setting->server_down,
    ]);

    return back()->with(
        'success',
        $setting->server_down
            ? 'Maintenance berhasil diaktifkan.'
            : 'Maintenance berhasil dinonaktifkan.'
    );
}

}