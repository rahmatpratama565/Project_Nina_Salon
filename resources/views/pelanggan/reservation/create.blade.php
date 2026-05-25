@extends('layouts.app')

@section('title','Booking Service')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-6 col-md-8">

            <!-- ================= BOOKING CARD ================= -->

            <div class="glass booking-card p-4 p-lg-5 soft-shadow position-relative overflow-hidden" data-aos="zoom-in">

                <!-- BG GLOW -->

                <div class="booking-glow"></div>

                <!-- ================= HEADER ================= -->

                <div class="text-center mb-4 position-relative z-2">

                    <!-- ICON -->

                    <div class="mb-4">

                        <div
                            class="booking-icon mx-auto d-flex align-items-center justify-content-center rounded-circle">

                            <i class="bi bi-calendar-check-fill"></i>

                        </div>

                    </div>

                    <!-- TITLE -->

                    <h2 class="fw-bold text-primary mb-2">

                        Reservasi Layanan

                    </h2>

                    <!-- SUBTITLE -->

                    <p class="text-muted mb-0">

                        Silakan pilih tanggal dan jam Reservasi

                    </p>

                </div>

                <!-- ================= ALERT ERROR ================= -->

                @if(session('error'))

                <div class="alert alert-danger border-0 rounded-4 mb-4 position-relative z-2">

                    <div class="d-flex align-items-center">

                        <i class="bi bi-exclamation-circle-fill me-2"></i>

                        {{ session('error') }}

                    </div>

                </div>

                @endif

                <!-- ================= ALERT SUCCESS ================= -->

                @if(session('success'))

                <div class="alert alert-success border-0 rounded-4 mb-4 position-relative z-2">

                    <div class="d-flex align-items-center">

                        <i class="bi bi-check-circle-fill me-2"></i>

                        {{ session('success') }}

                    </div>

                </div>

                @endif

                <!-- ================= SERVICE INFO ================= -->

                <div class="service-box p-4 mb-4 position-relative z-2">

                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                        <!-- INFO -->

                        <div>

                            <small class="text-muted d-block mb-1">

                                Layanan Dipilih

                            </small>

                            <h5 class="fw-bold mb-0">

                                {{ $service->name }}

                            </h5>

                        </div>

                        <!-- BADGE -->

                        <div>

                            <span class="badge bg-primary rounded-pill px-4 py-2">

                                Reservasi

                            </span>

                        </div>

                    </div>

                </div>

                <!-- ================= FORM ================= -->

                <form method="POST" action="/reservation" class="position-relative z-2">

                    @csrf

                    <!-- SERVICE ID -->

                    <input type="hidden" name="service_id" value="{{ $service->id }}">

                    <!-- ================= DATE ================= -->

                    <div class="mb-4">

                        <label class="fw-semibold mb-2">

                            <i class="bi bi-calendar-event me-2 text-primary"></i>

                            Tanggal Reservasi

                        </label>

                        <input type="date" name="reservation_date" class="form-control custom-input py-3" required>

                        <!-- INFO -->

                        <small class="text-muted mt-2 d-block">

                            Maksimal 10 reservasi per hari

                        </small>

                    </div>

                    <!-- ================= TIME ================= -->

                    <div class="mb-4">

                        <label class="fw-semibold mb-2">

                            <i class="bi bi-clock-fill me-2 text-primary"></i>

                            Jam Reservasi

                        </label>

                        <input type="time" name="reservation_time" class="form-control custom-input py-3">

                    </div>

                    <!-- ================= BUTTON ================= -->

                    <div class="d-grid gap-3">

                        <!-- BOOKING -->

                        <button class="btn btn-blue booking-btn py-3 rounded-pill fw-semibold">

                            <i class="bi bi-check-circle-fill me-2"></i>

                            Reservasi Sekarang

                        </button>

                        <!-- BACK -->

                        <a href="/service/{{ $service->id }}"
                            class="btn btn-light border py-3 rounded-pill fw-semibold">

                            <i class="bi bi-arrow-left me-2"></i>

                            Kembali ke Detail

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- ================= STYLE ================= -->

<style>
/* CARD */

.booking-card {

    border-radius: 32px;

    backdrop-filter: blur(18px);

    border:
        1px solid rgba(255, 255, 255, 0.12);
}

/* GLOW */

.booking-glow {

    position: absolute;

    width: 260px;
    height: 260px;

    background:
        radial-gradient(rgba(244, 114, 182, 0.16),
            transparent 70%);

    top: -120px;
    right: -120px;

    border-radius: 50%;

    z-index: 1;
}

/* ICON */

.booking-icon {

    width: 85px;
    height: 85px;

    background:
        linear-gradient(135deg,
            rgba(244, 114, 182, 0.15),
            rgba(219, 39, 119, 0.12));

    border:
        1px solid rgba(244, 114, 182, 0.12);

    color: #db2777;

    font-size: 2.2rem;

    box-shadow:
        0 12px 30px rgba(244, 114, 182, 0.14);
}

/* SERVICE BOX */

.service-box {

    border-radius: 24px;

    background:
        rgba(255, 255, 255, 0.45);

    border:
        1px solid rgba(244, 114, 182, 0.08);

    backdrop-filter: blur(10px);
}

/* INPUT */

.custom-input {

    border-radius: 18px;

    border:
        1px solid rgba(244, 114, 182, 0.12);

    transition: 0.3s;

    box-shadow: none;
}

.custom-input:focus {

    border-color: #f472b6;

    box-shadow:
        0 0 0 4px rgba(244, 114, 182, 0.08);
}

/* BUTTON */

.booking-btn {

    transition: 0.35s;

    box-shadow:
        0 10px 24px rgba(244, 114, 182, 0.18);
}

.booking-btn:hover {

    transform:
        translateY(-2px);

    box-shadow:
        0 14px 28px rgba(244, 114, 182, 0.24);
}

/* DARK MODE */

body.dark-mode .booking-card {

    background:
        rgba(30, 12, 24, 0.82);

    border:
        1px solid rgba(255, 255, 255, 0.05);
}

body.dark-mode .service-box {

    background:
        rgba(255, 255, 255, 0.04);

    border:
        1px solid rgba(255, 255, 255, 0.05);
}

body.dark-mode .custom-input {

    background:
        rgba(255, 255, 255, 0.04);

    color: white;

    border:
        1px solid rgba(255, 255, 255, 0.05);
}

body.dark-mode .custom-input::placeholder {

    color:
        rgba(255, 255, 255, 0.4);
}

body.dark-mode .text-muted {

    color:
        #fbcfe8 !important;
}

/* MOBILE */

@media(max-width:768px) {

    .booking-card {

        border-radius: 24px;
    }

    .booking-icon {

        width: 75px;
        height: 75px;

        font-size: 2rem;
    }
}
</style>

@endsection