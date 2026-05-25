<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\Category;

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
        $total = Reservation::count();

        $pending = Reservation::where('status','pending')->count();
        $approved = Reservation::where('status','approved')->count();
        $rejected = Reservation::where('status','rejected')->count();

        $services = Service::count();
        $categories = Category::count();

        // =====================
        // CHART DATA (12 BULAN FIX)
        // =====================
        $reservasiRaw = Reservation::selectRaw("
            MONTH(reservation_date) as month,
            COUNT(*) as total
        ")
        ->whereYear('reservation_date', $year)
        ->groupBy('month')
        ->pluck('total','month')
        ->toArray();

        $incomeRaw = Reservation::selectRaw("
            MONTH(reservation_date) as month,
            COALESCE(SUM(services.price),0) as total
        ")
        ->join('services','reservations.service_id','=','services.id')
        ->whereYear('reservation_date', $year)
        ->groupBy('month')
        ->pluck('total','month')
        ->toArray();

        // 12 bulan full (biar chart tidak bolong)
        $chartReservasi = [];
        $chartIncome = [];

        for ($i = 1; $i <= 12; $i++) {
            $chartReservasi[] = $reservasiRaw[$i] ?? 0;
            $chartIncome[] = $incomeRaw[$i] ?? 0;
        }

        // =====================
        // RECENT ACTIVITY
        // =====================
        $recent = Reservation::with('service')
            ->latest()
            ->take(5)
            ->get();

        // =====================
        // GROWTH %
        // =====================
        $currentMonth = Reservation::whereMonth('reservation_date', now()->month)->count();
        $lastMonth = Reservation::whereMonth('reservation_date', now()->subMonth()->month)->count();

        $growth = $lastMonth > 0
            ? round((($currentMonth - $lastMonth) / $lastMonth) * 100, 1)
            : 0;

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
            'growth',
            'year'
        ));
    }
}