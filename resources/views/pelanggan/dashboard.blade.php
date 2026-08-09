<!-- resources/views/dashboard.blade.php -->

@extends('layouts.app')

@section('title','Dashboard')

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">

    <i class="bi bi-check-circle-fill me-2"></i>

    {{ session('success') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert">
    </button>

</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">

    <i class="bi bi-exclamation-triangle-fill me-2"></i>

    {{ session('error') }}

    <button type="button" class="btn-close" data-bs-dismiss="alert">
    </button>

</div>
@endif

<div class="container py-4">

    <!-- ================= HEADER ================= -->

    <div class="glass dashboard-header p-4 p-md-5 soft-shadow mb-4 position-relative overflow-hidden"
        data-aos="fade-down">

        <!-- FLOATING ICON -->

        <div class="dashboard-float-icon">

            <i class="bi bi-stars"></i>

        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

            <!-- TEXT -->

            <div>

                <h2 class="fw-bold mb-2 text-primary">

                    <i class="bi bi-person-circle me-2"></i>

                    Dashboard Customer

                </h2>

                <p class="text-muted mb-0">

                    Lihat riwayat reservasi layanan make up kamu

                </p>

            </div>

            <!-- BUTTON -->

            <div class="d-flex gap-2">

                <a href="/" class="btn dashboard-home-btn rounded-pill px-4 py-2 fw-semibold">
                    <i class="bi bi-house-door-fill me-2"></i>
                    Beranda
                </a>

                <a href="{{ route('reservation.history') }}"
                    class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                    <i class="bi bi-clock-history me-2"></i>
                    Riwayat Reservasi
                </a>

            </div>

        </div>

    </div>

    <!-- ================= STATS ================= -->

    <div class="row g-4 mb-4">

        <!-- TOTAL RESERVASI -->

        <div class="col-md-3">

            <div class="glass stat-card p-4 h-100" data-aos="zoom-in">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <small class="text-muted d-block mb-2">
                            Total Reservasi
                        </small>

                        <h3 class="fw-bold text-primary mb-0">
                            {{ $reservations->count() }}
                        </h3>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-calendar-check-fill"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- PENDING -->

        <div class="col-md-3">

            <div class="glass stat-card p-4 h-100" data-aos="zoom-in" data-aos-delay="100">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <small class="text-muted d-block mb-2">
                            Pending
                        </small>

                        <h3 class="fw-bold text-warning mb-0">
                            {{ $reservations->where('status','pending')->count() }}
                        </h3>

                    </div>

                    <div class="stat-icon warning-icon">

                        <i class="bi bi-hourglass-split"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- DITERIMA -->

        <div class="col-md-3">

            <div class="glass stat-card p-4 h-100" data-aos="zoom-in" data-aos-delay="200">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <small class="text-muted d-block mb-2">
                            Diterima
                        </small>

                        <h3 class="fw-bold text-success mb-0">
                            {{ $reservations->where('status','approved')->count() }}
                        </h3>

                    </div>

                    <div class="stat-icon success-icon">

                        <i class="bi bi-check-circle-fill"></i>

                    </div>

                </div>

            </div>

        </div>

        <!-- DITOLAK -->

        <div class="col-md-3">

            <div class="glass stat-card p-4 h-100" data-aos="zoom-in" data-aos-delay="300">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <small class="text-muted d-block mb-2">
                            Ditolak
                        </small>

                        <h3 class="fw-bold text-danger mb-0">
                            {{ $reservations->where('status','rejected')->count() }}
                        </h3>

                    </div>

                    <div class="stat-icon">

                        <i class="bi bi-x-circle-fill text-danger"></i>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- ================= BOOKING HISTORY ================= -->

    <div class="glass booking-history p-4 soft-shadow" data-aos="fade-up">

        <!-- TITLE -->

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

            <div>

                <h4 class="fw-bold text-primary mb-1">

                    <i class="bi bi-calendar-check me-2"></i>

                    Riwayat Reservasi

                </h4>

                <p class="text-muted mb-0">

                    Semua reservasi layanan make up kamu

                </p>

            </div>

            <!-- TOTAL -->

            <span class="booking-badge">

                {{ $reservations->count() }} Reservasi

            </span>

        </div>

        <!-- TABLE -->

        <!-- TABLE DESKTOP -->

        <div class="table-responsive d-none d-md-block">

            <table class="table align-middle custom-table">

                <thead>

                    <tr>

                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($reservations as $r)

                    <tr class="booking-row">

                        <!-- LAYANAN -->

                        <td class="fw-semibold">

                            <div class="d-flex align-items-center">

                                <div class="table-icon me-3">

                                    <i class="bi bi-stars"></i>

                                </div>

                                <div>

                                    {{ $r->service->name }}

                                </div>

                            </div>

                        </td>

                        <!-- TANGGAL -->

                        <td>

                            {{ $r->reservation_date }}

                        </td>

                        <!-- JAM -->

                        <td>

                            {{ $r->reservation_time ?? '-' }}

                        </td>

                        <!-- STATUS -->
                        <td>

                            {{-- ================= STATUS RESERVASI ================= --}}

                            @if($r->status=='pending')

                            <span class="badge bg-warning">

                                Menunggu

                            </span>

                            @elseif($r->status=='approved')

                            <span class="badge bg-success">

                                Diterima

                            </span>

                            @else

                            <span class="badge bg-danger">

                                Ditolak

                            </span>

                            @endif


                            {{-- ================= STATUS PEMBAYARAN ================= --}}

                            @if($r->latestPayment)

                            <div class="mt-2">

                                @switch($r->latestPayment->payment_status)

                                @case('pending')

                                <span class="badge bg-secondary">

                                    Belum Dibayar

                                </span>

                                @break

                                @case('waiting_confirmation')

                                <span class="badge bg-info">

                                    Menunggu Konfirmasi

                                </span>

                                @break

                                @case('dp_paid')

                                <span class="badge bg-primary">

                                    DP Disetujui

                                </span>

                                @break

                                @case('paid')

                                <span class="badge bg-success">

                                    Lunas

                                </span>

                                @break

                                @case('rejected')

                                <span class="badge bg-danger">

                                    Ditolak Admin

                                </span>

                                @break

                                @case('cancelled')

                                <a href="{{ route('payment.midtrans',$r->latestPayment->id) }}"
                                    class="btn btn-secondary btn-sm rounded-pill">

                                    Bayar Lagi

                                </a>

                                @break

                                @endswitch

                            </div>

                            @endif

                        </td>
                        <!-- AKSI -->
                        <td class="text-center" style="min-width:240px;">

                            <div class="d-flex flex-column gap-2">

                                {{-- ================= TOMBOL PEMBAYARAN ================= --}}
                                @if($r->status == 'pending')

                                @if(!$r->latestPayment)

                                <a href="{{ route('payment.create',$r->id) }}"
                                    class="btn btn-primary rounded-pill w-100">
                                    <i class="bi bi-credit-card me-1"></i>
                                    Bayar
                                </a>

                                @else

                                @switch($r->latestPayment->payment_status)

                                @case('pending')
                                <a href="{{ route('payment.midtrans',$r->latestPayment->id) }}"
                                    class="btn btn-warning rounded-pill w-100">
                                    <i class="bi bi-wallet2 me-1"></i>
                                    Lanjut Bayar
                                </a>
                                @break

                                @case('waiting_confirmation')
                                <button class="btn btn-info rounded-pill w-100" disabled>
                                    <i class="bi bi-hourglass-split me-1"></i>
                                    Menunggu Konfirmasi
                                </button>
                                @break

                                @case('dp_paid')
                                <a href="{{ route('payment.midtrans',$r->latestPayment->id) }}"
                                    class="btn btn-success rounded-pill w-100">
                                    <i class="bi bi-cash-coin me-1"></i>
                                    Bayar Pelunasan
                                </a>
                                @break

                                @case('paid')
                                <button class="btn btn-success rounded-pill w-100" disabled>
                                    <i class="bi bi-check-circle me-1"></i>
                                    Lunas
                                </button>
                                @break

                                @case('rejected')
                                <a href="{{ route('payment.midtrans',$r->latestPayment->id) }}"
                                    class="btn btn-danger rounded-pill w-100">
                                    <i class="bi bi-arrow-repeat me-1"></i>
                                    Bayar Ulang
                                </a>
                                @break

                                @case('cancelled')
                                <a href="{{ route('payment.midtrans',$r->latestPayment->id) }}"
                                    class="btn btn-secondary rounded-pill w-100">
                                    <i class="bi bi-arrow-clockwise me-1"></i>
                                    Bayar Lagi
                                </a>
                                @break

                                @endswitch

                                @endif

                                @endif


                                {{-- ================= DETAIL ================= --}}
                                <a href="{{ route('payment.detail',$r->id) }}"
                                    class="btn btn-outline-primary rounded-pill w-100">
                                    <i class="bi bi-eye me-1"></i>
                                    Detail
                                </a>


                                {{-- ================= BATAL & HAPUS ================= --}}
                                @if(in_array($r->status,['pending','approved']))

                                <div class="d-flex gap-2">

                                    {{-- BATAL --}}
                                    @if(
                                    !$r->latestPayment ||
                                    !in_array($r->latestPayment->payment_status, [
                                    'paid',
                                    'dp_paid',
                                    'rejected'
                                    ])
                                    )

                                    <form action="{{ route('reservation.cancel',$r->id) }}" method="POST"
                                        class="flex-fill">

                                        @csrf

                                        <button type="submit" class="btn btn-danger rounded-pill w-100"
                                            onclick="return confirm('Yakin ingin membatalkan reservasi ini?')">

                                            Batal

                                        </button>

                                    </form>

                                    @endif

                                    {{-- HAPUS --}}
                                    @if(
                                    $r->status == 'pending' &&
                                    $r->latestPayment &&
                                    $r->latestPayment->payment_status == 'rejected'
                                    )

                                    <form action="{{ route('reservation.destroy',$r->id) }}" method="POST"
                                        class="flex-fill">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-dark rounded-pill w-100"
                                            onclick="return confirm('Yakin ingin menghapus reservasi ini?')">

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                    @endif

                                </div>

                                @endif

                            </div>

                        </td>
                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center py-5">

                            Belum ada reservasi

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- MOBILE CARD -->

        <div class="d-block d-md-none">

            @forelse($reservations as $r)

            <div class="mobile-booking-card mb-3">

                <h6 class="fw-bold">

                    {{ $r->service->name }}

                </h6>

                <p class="mb-1">

                    {{ $r->reservation_date }}

                </p>

                <p class="mb-3">

                    {{ $r->reservation_time ?? '-' }}

                </p>

                <!-- STATUS -->

                @if($r->status == 'pending')

                <span class="status-badge pending-badge mb-3 d-inline-block">
                    <i class="bi bi-hourglass-split me-1"></i>
                    Menunggu
                </span>

                @elseif($r->status == 'approved')

                <span class="status-badge success-badge mb-3 d-inline-block">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    Diterima
                </span>

                @elseif($r->status == 'rejected')

                <span class="status-badge cancel-badge mb-3 d-inline-block">
                    <i class="bi bi-x-circle-fill me-1"></i>
                    Ditolak / Full
                </span>

                @elseif($r->status == 'cancel')

                <span class="status-badge cancel-badge mb-3 d-inline-block">
                    <i class="bi bi-x-circle-fill me-1"></i>
                    Batal
                </span>

                @else

                <span class="status-badge secondary-badge mb-3 d-inline-block">
                    {{ ucfirst($r->status) }}
                </span>

                @endif

                <!-- BUTTON -->

                @if($r->status == 'pending')

                <div class="d-grid gap-2 mt-3">

                    {{-- ========================================= --}}
                    {{-- BELUM ADA PAYMENT --}}
                    {{-- ========================================= --}}
                    @if(!$r->latestPayment)

                    <a href="{{ route('payment.create',$r->id) }}" class="btn btn-primary rounded-pill">

                        <i class="bi bi-credit-card me-2"></i>

                        Bayar

                    </a>

                    @else

                    @switch($r->latestPayment->payment_status)

                    {{-- ========================================= --}}
                    {{-- BELUM BAYAR --}}
                    {{-- ========================================= --}}
                    @case('pending')

                    <a href="{{ route('payment.midtrans',$r->latestPayment->id) }}"
                        class="btn btn-warning rounded-pill">

                        <i class="bi bi-wallet2 me-2"></i>

                        Lanjut Pembayaran

                    </a>

                    @break

                    {{-- ========================================= --}}
                    {{-- MENUNGGU KONFIRMASI ADMIN --}}
                    {{-- ========================================= --}}
                    @case('waiting_confirmation')

                    <button class="btn btn-info rounded-pill" disabled>

                        <i class="bi bi-hourglass-split me-2"></i>

                        Menunggu Konfirmasi Admin

                    </button>

                    @break

                    {{-- ========================================= --}}
                    {{-- DP SUDAH DISETUJUI --}}
                    {{-- ========================================= --}}
                    @case('dp_paid')

                    <a href="{{ route('payment.midtrans',$r->latestPayment->id) }}"
                        class="btn btn-success rounded-pill">

                        <i class="bi bi-cash-coin me-2"></i>

                        Bayar Pelunasan

                    </a>

                    @break

                    {{-- ========================================= --}}
                    {{-- LUNAS --}}
                    {{-- ========================================= --}}
                    @case('paid')

                    <button class="btn btn-success rounded-pill" disabled>

                        <i class="bi bi-check-circle-fill me-2"></i>

                        Pembayaran Lunas

                    </button>

                    @break

                    {{-- ========================================= --}}
                    {{-- DITOLAK ADMIN --}}
                    {{-- ========================================= --}}
                    @case('rejected')

                    <a href="{{ route('payment.midtrans',$r->latestPayment->id) }}" class="btn btn-danger rounded-pill">

                        <i class="bi bi-arrow-repeat me-2"></i>

                        Bayar Ulang

                    </a>

                    @break

                    {{-- ========================================= --}}
                    {{-- DIBATALKAN --}}
                    {{-- ========================================= --}}
                    @case('cancelled')

                    <a href="{{ route('payment.midtrans',$r->latestPayment->id) }}"
                        class="btn btn-secondary rounded-pill">

                        <i class="bi bi-arrow-clockwise me-2"></i>

                        Bayar Lagi

                    </a>

                    @break

                    @endswitch

                    @endif

                    {{-- ========================================= --}}
                    {{-- CANCEL --}}
                    {{-- ========================================= --}}
                    @if(in_array($r->status,['pending','approved']))

                    <form action="{{ route('reservation.cancel',$r->id) }}" method="POST">

                        @csrf

                        <button type="submit" class="btn btn-danger rounded-pill w-100"
                            onclick="return confirm('Yakin ingin membatalkan reservasi ini?')">

                            <i class="bi bi-x-circle me-2"></i>

                            Batal Reservasi

                        </button>

                    </form>

                    @endif

                    {{-- ========================================= --}}
                    {{-- DELETE --}}
                    {{-- ========================================= --}}
                    @if($r->status=='pending')

                    <form action="/reservation/{{ $r->id }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-dark rounded-pill w-100"
                            onclick="return confirm('Yakin ingin menghapus reservasi ini?')">

                            <i class="bi bi-trash me-2"></i>

                            Hapus

                        </button>

                    </form>

                    @endif

                    {{-- ========================================= --}}
                    {{-- DETAIL --}}
                    {{-- ========================================= --}}
                    <a href="{{ route('payment.detail',$r->id) }}" class="btn btn-outline-primary rounded-pill">

                        <i class="bi bi-eye me-2"></i>

                        Lihat Detail

                    </a>

                </div>

                @endif

            </div>

            @empty

            <div class="text-center py-5">

                Belum ada reservasi

            </div>

            @endforelse

        </div>

    </div>

</div>

</div>

<!-- ================= STYLE ================= -->

<style>
/* HEADER */

.dashboard-header {

    border-radius: 28px;
}

/* FLOAT ICON */

.dashboard-float-icon {

    position: absolute;

    top: 20px;
    right: 20px;

    width: 65px;
    height: 65px;

    border-radius: 50%;

    background:
        linear-gradient(135deg,
            rgba(219, 39, 119, 0.12),
            rgba(244, 114, 182, 0.18));

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 1.4rem;

    color: #db2777;

    animation:
        floatIcon 4s ease-in-out infinite;
}

/* HOME BUTTON */

.dashboard-home-btn {

    background:
        rgba(255, 255, 255, 0.7);

    border:
        1px solid rgba(244, 114, 182, 0.18);

    color: #db2777;

    backdrop-filter: blur(12px);

    transition: 0.3s;
}

.dashboard-home-btn:hover {

    transform:
        translateY(-2px);

    background:
        linear-gradient(135deg,
            #db2777,
            #f472b6);

    color: white;

    box-shadow:
        0 12px 24px rgba(219, 39, 119, 0.16);
}

/* STAT CARD */

.stat-card {

    border-radius: 24px;

    transition: 0.35s;
}

.stat-card:hover {

    transform:
        translateY(-6px);

    box-shadow:
        0 20px 40px rgba(219, 39, 119, 0.12);
}

/* STAT ICON */

.stat-icon {

    width: 60px;
    height: 60px;

    border-radius: 18px;

    background:
        linear-gradient(135deg,
            rgba(219, 39, 119, 0.12),
            rgba(244, 114, 182, 0.18));

    display: flex;
    align-items: center;
    justify-content: center;

    color: #db2777;

    font-size: 1.3rem;
}

.warning-icon {

    color: #f59e0b;
}

.success-icon {

    color: #10b981;
}

/* BOOKING */

.booking-history {

    border-radius: 28px;
}

/* BADGE */

.booking-badge {

    background:
        linear-gradient(135deg,
            #db2777,
            #f472b6);

    color: white;

    padding: 10px 18px;

    border-radius: 999px;

    font-weight: 600;
}

/* TABLE */

.custom-table thead tr {

    background:
        rgba(244, 114, 182, 0.08);
}

.custom-table th {

    border: none;

    padding: 18px;

    color: #db2777;
}

.custom-table td {

    border-color:
        rgba(244, 114, 182, 0.08);

    padding: 18px;
}

/* ROW */

.booking-row {

    transition: 0.3s;
}

.booking-row:hover {

    background:
        rgba(244, 114, 182, 0.04);
}

/* TABLE ICON */

.table-icon {

    width: 42px;
    height: 42px;

    border-radius: 14px;

    background:
        linear-gradient(135deg,
            rgba(219, 39, 119, 0.12),
            rgba(244, 114, 182, 0.18));

    display: flex;
    align-items: center;
    justify-content: center;

    color: #db2777;
}

/* STATUS */

.status-badge {

    padding: 10px 16px;

    border-radius: 999px;

    font-size: 0.85rem;

    font-weight: 600;
}

.pending-badge {

    background:
        rgba(245, 158, 11, 0.12);

    color: #f59e0b;
}

.success-badge {

    background:
        rgba(16, 185, 129, 0.12);

    color: #10b981;
}

.cancel-badge {

    background:
        rgba(239, 68, 68, 0.12);

    color: #ef4444;
}

.secondary-badge {

    background:
        rgba(148, 163, 184, 0.12);

    color: #64748b;
}

/* EMPTY */

.empty-icon {

    width: 100px;
    height: 100px;

    margin: auto;

    border-radius: 50%;

    background:
        linear-gradient(135deg,
            rgba(219, 39, 119, 0.12),
            rgba(244, 114, 182, 0.18));

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 2.5rem;

    color: #db2777;
}

/* ================= DARK MODE ================= */

body.dark-mode .dashboard-home-btn {

    background:
        rgba(255, 255, 255, 0.04);

    color: #f9a8d4;

    border:
        1px solid rgba(244, 114, 182, 0.12);
}

/* TABLE */

body.dark-mode .custom-table {

    color: #fce7f3 !important;

    background: transparent;
}

/* TABLE HEAD */

body.dark-mode .custom-table thead tr {

    background:
        rgba(244, 114, 182, 0.08);
}

/* TABLE HEAD TEXT */

body.dark-mode .custom-table th {

    color: #f9a8d4;

    border-color:
        rgba(255, 255, 255, 0.05);

    background: transparent;
}

/* TABLE BODY */

body.dark-mode .custom-table td {

    color: #fce7f3;

    border-color:
        rgba(255, 255, 255, 0.05);

    background: transparent;
}

/* TABLE ROW */

body.dark-mode .booking-row {

    background: transparent;

    transition: 0.3s;
}

/* TABLE HOVER */

body.dark-mode .booking-row:hover {

    background:
        rgba(255, 255, 255, 0.03);
}

/* TABLE ICON */

body.dark-mode .table-icon {

    background:
        linear-gradient(135deg,
            rgba(219, 39, 119, 0.18),
            rgba(244, 114, 182, 0.10));

    color: #f9a8d4;
}

/* GLASS TABLE */

body.dark-mode .booking-history {

    background:
        rgba(40, 10, 28, 0.82);

    border:
        1px solid rgba(255, 255, 255, 0.04);

    backdrop-filter: blur(18px);
}

/* STATUS BADGE */

body.dark-mode .pending-badge {

    background:
        rgba(245, 158, 11, 0.16);

    color: #fbbf24;
}

body.dark-mode .success-badge {

    background:
        rgba(16, 185, 129, 0.16);

    color: #34d399;
}

body.dark-mode .cancel-badge {

    background:
        rgba(239, 68, 68, 0.16);

    color: #f87171;
}

body.dark-mode .secondary-badge {

    background:
        rgba(148, 163, 184, 0.16);

    color: #cbd5e1;
}

/* EMPTY */

body.dark-mode .empty-box h4 {

    color: white;
}

body.dark-mode .empty-box p {

    color: #f9a8d4;
}

/* STAT CARD */

body.dark-mode .stat-card {

    background:
        rgba(40, 10, 28, 0.82);

    border:
        1px solid rgba(255, 255, 255, 0.04);
}

/* HEADER */

body.dark-mode .dashboard-header {

    background:
        rgba(40, 10, 28, 0.82);

    border:
        1px solid rgba(255, 255, 255, 0.04);
}

/* BADGE */

body.dark-mode .booking-badge {

    color: white;
}

/* ICON */

body.dark-mode .dashboard-float-icon {

    background:
        linear-gradient(135deg,
            rgba(219, 39, 119, 0.18),
            rgba(244, 114, 182, 0.10));

    color: #f9a8d4;
}

/* TABLE RESPONSIVE */

body.dark-mode .table-responsive {

    border-radius: 20px;
}

/* SCROLLBAR */

body.dark-mode .table-responsive::-webkit-scrollbar {

    height: 8px;
}

body.dark-mode .table-responsive::-webkit-scrollbar-thumb {

    background:
        linear-gradient(90deg,
            #db2777,
            #f472b6);

    border-radius: 999px;
}

body.dark-mode .table-responsive::-webkit-scrollbar-track {

    background:
        rgba(255, 255, 255, 0.04);
}

/* ANIMATION */

@keyframes floatIcon {

    0% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-8px);
    }

    100% {
        transform: translateY(0);
    }
}

/* MOBILE */

@media(max-width:768px) {

    .dashboard-float-icon {

        width: 50px;
        height: 50px;

        font-size: 1rem;
    }

    .custom-table th,
    .custom-table td {

        padding: 14px;
    }

    .status-badge {

        padding: 8px 14px;

        font-size: 0.8rem;
    }
}

/* MOBILE CARD */

.mobile-booking-card {

    background:
        rgba(255, 255, 255, 0.05);

    border:
        1px solid rgba(255, 255, 255, 0.06);

    border-radius: 20px;

    padding: 18px;
}
</style>

@endsection