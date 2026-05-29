<!-- resources/views/dashboard.blade.php -->

@extends('layouts.app')

@section('title','Dashboard')

@section('content')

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

            <div>

                <a href="/" class="btn dashboard-home-btn rounded-pill px-4 py-2 fw-semibold">

                    <i class="bi bi-house-door-fill me-2"></i>

                    Kembali ke Home

                </a>

            </div>

        </div>

    </div>

    <!-- ================= STATS ================= -->

    <div class="row g-4 mb-4">

        <!-- TOTAL BOOKING -->

        <div class="col-md-4">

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

        <div class="col-md-4">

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

        <!-- SUCCESS -->

        <div class="col-md-4">

            <div class="glass stat-card p-4 h-100" data-aos="zoom-in" data-aos-delay="200">

                <div class="d-flex align-items-center justify-content-between">

                    <div>

                        <small class="text-muted d-block mb-2">

                            Success

                        </small>

                        <h3 class="fw-bold text-success mb-0">

                            {{ $reservations->where('status','success')->count() }}

                        </h3>

                    </div>

                    <div class="stat-icon success-icon">

                        <i class="bi bi-check-circle-fill"></i>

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

                {{ $reservations->count() }} Booking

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

                        <td class="text-center">

                            @if($r->status == 'pending')

                            <span class="status-badge pending-badge">

                                <i class="bi bi-hourglass-split me-1"></i>

                                Menunggu

                            </span>

                            @elseif($r->status == 'approved')

                            <span class="status-badge success-badge">

                                <i class="bi bi-check-circle-fill me-1"></i>

                                Diterima

                            </span>

                            @elseif($r->status == 'rejected')

                            <span class="status-badge cancel-badge">

                                <i class="bi bi-x-circle-fill me-1"></i>

                                Ditolak/Full

                            </span>

                            @elseif($r->status == 'cancel')

                            <span class="status-badge cancel-badge">

                                <i class="bi bi-x-circle-fill me-1"></i>

                                Batal

                            </span>

                            @else

                            <span class="status-badge secondary-badge">

                                {{ ucfirst($r->status) }}

                            </span>

                            @endif

                        </td>

                        <!-- AKSI -->

                        <td class="text-center">

                            @if($r->status == 'pending')

                            <!-- CANCEL -->

                            <form action="/reservation/{{ $r->id }}/cancel" method="POST" class="mb-2">

                                @csrf

                                <button type="submit" class="btn btn-danger btn-sm rounded-pill"
                                    onclick="return confirm('Yakin ingin membatalkan reservasi ini?')">

                                    Cancel

                                </button>

                            </form>

                            <!-- DELETE -->

                            <form action="/reservation/{{ $r->id }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-dark btn-sm rounded-pill"
                                    onclick="return confirm('Yakin ingin menghapus reservasi ini?')">

                                    Hapus

                                </button>

                            </form>

                            @else

                            -

                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center py-5">

                            Belum ada booking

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

                    Pending

                </span>

                @elseif($r->status == 'success')

                <span class="status-badge success-badge mb-3 d-inline-block">

                    Success

                </span>

                @elseif($r->status == 'cancel')

                <span class="status-badge cancel-badge mb-3 d-inline-block">

                    Cancel

                </span>

                @endif

                <!-- BUTTON -->

                @if($r->status == 'pending')

                <div class="d-grid gap-2">

                    <!-- CANCEL -->

                    <form action="/reservation/{{ $r->id }}/cancel" method="POST">

                        @csrf

                        <button type="submit" class="btn btn-danger rounded-pill"
                            onclick="return confirm('Yakin ingin membatalkan reservasi ini?')">

                            Cancel

                        </button>

                    </form>

                    <!-- DELETE -->

                    <form action="/reservation/{{ $r->id }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-dark rounded-pill"
                            onclick="return confirm('Yakin ingin menghapus reservasi ini?')">

                            Hapus

                        </button>

                    </form>

                </div>

                @endif

            </div>

            @empty

            <div class="text-center py-5">

                Belum ada booking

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