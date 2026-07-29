@extends('layouts.app')

@section('title','Riwayat Reservasi')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-10 col-md-12">

            {{-- ================= HISTORY CARD ================= --}}

            <div class="glass booking-card p-4 p-lg-5 soft-shadow position-relative overflow-hidden" data-aos="fade-up">

                {{-- BG GLOW --}}

                <div class="booking-glow"></div>

                {{-- ================= HEADER ================= --}}

                <div class="text-center mb-5 position-relative z-2">

                    <div class="mb-4">

                        <div
                            class="booking-icon mx-auto d-flex align-items-center justify-content-center rounded-circle">

                            <i class="bi bi-clock-history"></i>

                        </div>

                    </div>

                    <h2 class="fw-bold text-primary mb-2">

                        Riwayat Reservasi

                    </h2>

                    <p class="text-muted mb-0">

                        Lihat seluruh riwayat reservasi dan status pembayaran Anda.

                    </p>

                </div>

                {{-- ================= ALERT SUCCESS ================= --}}

                @if(session('success'))

                <div class="alert alert-success border-0 rounded-4 mb-4">

                    <i class="bi bi-check-circle-fill me-2"></i>

                    {{ session('success') }}

                </div>

                @endif

                {{-- ================= ALERT ERROR ================= --}}

                @if(session('error'))

                <div class="alert alert-danger border-0 rounded-4 mb-4">

                    <i class="bi bi-exclamation-circle-fill me-2"></i>

                    {{ session('error') }}

                </div>

                @endif

                {{-- ================= EMPTY STATE ================= --}}

                @if($reservations->count() == 0)

                <div class="text-center py-5">

                    <div class="mb-4">

                        <i class="bi bi-calendar2-x display-1 text-secondary"></i>

                    </div>

                    <h4 class="fw-bold mb-3">

                        Belum Ada Reservasi

                    </h4>

                    <p class="text-muted mb-4">

                        Anda belum memiliki riwayat reservasi.

                    </p>

                    <a href="{{ route('services.index') }}" class="btn btn-blue rounded-pill px-4 py-3">

                        <i class="bi bi-plus-circle me-2"></i>

                        Reservasi Sekarang

                    </a>

                </div>

                @else

                {{-- ================= LIST RESERVASI ================= --}}

                <div class="row g-4">

                    @foreach($reservations as $reservation)

                    <div class="col-lg-6">

                        <div class="service-box h-100 p-4 position-relative">
                            {{-- ================= HEADER CARD ================= --}}

                            <div class="d-flex justify-content-between align-items-start mb-3">

                                <div>

                                    <small class="text-muted">

                                        Layanan

                                    </small>

                                    <h5 class="fw-bold mb-0">

                                        {{ $reservation->service->name }}

                                    </h5>

                                </div>

                                {{-- STATUS RESERVASI --}}

                                @switch($reservation->status)

                                @case('pending')

                                <span class="badge bg-warning rounded-pill px-3 py-2">

                                    Pending

                                </span>

                                @break

                                @case('approved')

                                <span class="badge bg-primary rounded-pill px-3 py-2">

                                    Approved

                                </span>

                                @break

                                @case('success')

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    Selesai

                                </span>

                                @break

                                @case('cancel')

                                <span class="badge bg-danger rounded-pill px-3 py-2">

                                    Dibatalkan

                                </span>

                                @break

                                @default

                                <span class="badge bg-secondary rounded-pill px-3 py-2">

                                    -

                                </span>

                                @endswitch

                            </div>

                            <hr>

                            {{-- ================= TANGGAL ================= --}}

                            <div class="mb-3 d-flex align-items-center">

                                <i class="bi bi-calendar-event-fill text-primary me-3"></i>

                                <div>

                                    <small class="text-muted d-block">

                                        Tanggal Reservasi

                                    </small>

                                    <strong>

                                        {{ \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('d F Y') }}

                                    </strong>

                                </div>

                            </div>

                            {{-- ================= JAM ================= --}}

                            <div class="mb-3 d-flex align-items-center">

                                <i class="bi bi-clock-fill text-primary me-3"></i>

                                <div>

                                    <small class="text-muted d-block">

                                        Jam Reservasi

                                    </small>

                                    <strong>

                                        {{ $reservation->reservation_time ?? '-' }}

                                    </strong>

                                </div>

                            </div>

                            {{-- ================= PELANGGAN ================= --}}

                            <div class="mb-3 d-flex align-items-center">

                                <i class="bi bi-person-fill text-primary me-3"></i>

                                <div>

                                    <small class="text-muted d-block">

                                        Pelanggan

                                    </small>

                                    <strong>

                                        {{ $reservation->user->name }}

                                    </strong>

                                </div>

                            </div>

                            {{-- ================= HARGA ================= --}}

                            <div class="mb-3 d-flex align-items-center">

                                <i class="bi bi-cash-stack text-primary me-3"></i>

                                <div>

                                    <small class="text-muted d-block">

                                        Total Harga

                                    </small>

                                    <strong class="text-success">

                                        Rp {{ number_format($reservation->service->price,0,',','.') }}

                                    </strong>

                                </div>

                            </div>

                            {{-- ================= STATUS PEMBAYARAN ================= --}}

                            <div class="mb-4 d-flex align-items-center">

                                <i class="bi bi-credit-card-fill text-primary me-3"></i>

                                <div>

                                    <small class="text-muted d-block">

                                        Pembayaran

                                    </small>

                                    <span class="badge bg-secondary rounded-pill">

                                        Belum Tersedia

                                    </span>

                                </div>

                            </div>

                            {{-- ================= BUTTON ================= --}}

                            <div class="d-grid gap-2">

                                <a href="{{ route('reservation.detail', $reservation->id) }}"
                                    class="btn btn-blue rounded-pill py-2">

                                    <i class="bi bi-eye-fill me-2"></i>

                                    Lihat Detail

                                </a>

                                @if($reservation->status == 'pending')

                                <form action="{{ route('reservation.cancel',$reservation->id) }}" method="POST">

                                    @csrf

                                    @method('PUT')

                                    <button class="btn btn-outline-danger rounded-pill w-100">

                                        <i class="bi bi-x-circle-fill me-2"></i>

                                        Batalkan Reservasi

                                    </button>

                                </form>

                                @endif

                            </div>

                        </div>

                    </div>
                    @endforeach

                </div>

                {{-- ================= PAGINATION ================= --}}

                <div class="d-flex justify-content-center mt-5">

                    <nav>

                        {{ $reservations->links() }}

                    </nav>

                </div>

                @endif

            </div>

        </div>

    </div>

</div>

{{-- ================= STYLE ================= --}}

<style>
/* ============================= */
/* HISTORY CARD */
/* ============================= */

.service-box {

    border-radius: 24px;

    background: rgba(255, 255, 255, .45);

    border: 1px solid rgba(244, 114, 182, .08);

    backdrop-filter: blur(10px);

    transition: .35s ease;

}

.service-box:hover {

    transform: translateY(-6px);

    box-shadow: 0 18px 40px rgba(244, 114, 182, .15);

}

/* ============================= */
/* BADGE */
/* ============================= */

.badge {

    font-size: .82rem;

    font-weight: 600;

    letter-spacing: .5px;

}

/* ============================= */
/* ICON */
/* ============================= */

.service-box i {

    font-size: 1rem;

}

/* ============================= */
/* BUTTON */
/* ============================= */

.service-box .btn {

    transition: .3s;

}

.service-box .btn:hover {

    transform: translateY(-2px);

}

/* ============================= */
/* EMPTY STATE */
/* ============================= */

.display-1 {

    opacity: .7;

}

/* ============================= */
/* PAGINATION */
/* ============================= */

.pagination {

    gap: .35rem;

}

.pagination .page-link {

    border: none;

    border-radius: 12px;

    color: #db2777;

    padding: .7rem 1rem;

}

.pagination .active .page-link {

    background: #db2777;

    color: white;

}

/* ============================= */
/* DARK MODE */
/* ============================= */

body.dark-mode .service-box {

    background: rgba(255, 255, 255, .05);

    border: 1px solid rgba(255, 255, 255, .08);

}

body.dark-mode hr {

    border-color: rgba(255, 255, 255, .08);

}

body.dark-mode .page-link {

    background: rgba(255, 255, 255, .05);

    color: white;

}

body.dark-mode .page-item.active .page-link {

    background: #db2777;

}

body.dark-mode .text-muted {

    color: #fbcfe8 !important;

}

/* ============================= */
/* MOBILE */
/* ============================= */

@media(max-width:768px) {

    .service-box {

        padding: 1.3rem;

    }

    .booking-card {

        border-radius: 24px;

    }

    .booking-icon {

        width: 70px;

        height: 70px;

        font-size: 1.8rem;

    }

    .service-box h5 {

        font-size: 1rem;

    }

    .badge {

        font-size: .7rem;

    }

    .pagination {
        justify-content: center;
        flex-wrap: wrap;
        gap: .5rem;
    }

    .pagination .page-item {
        margin: 0;
    }

    .pagination .page-link {
        min-width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-weight: 600;
    }

    @media(max-width:768px) {

        .pagination .page-link {

            min-width: 40px;
            height: 40px;
            font-size: .9rem;

        }

    }

}
</style>

@endsection