@extends('layouts.app')

@section('title','Pembayaran Reservasi')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7 col-md-10">

            {{-- ================= PAYMENT CARD ================= --}}

            <div class="glass booking-card p-4 p-lg-5 soft-shadow position-relative overflow-hidden" data-aos="zoom-in">

                {{-- GLOW --}}

                <div class="booking-glow"></div>

                {{-- ================= HEADER ================= --}}

                <div class="text-center mb-5 position-relative z-2">

                    <div class="mb-4">

                        <div
                            class="booking-icon mx-auto d-flex align-items-center justify-content-center rounded-circle">

                            <i class="bi bi-credit-card-fill"></i>

                        </div>

                    </div>

                    <h2 class="fw-bold text-primary">

                        Pembayaran Reservasi

                    </h2>

                    <p class="text-muted">

                        Silakan pilih metode pembayaran Anda.

                    </p>

                </div>

                {{-- ================= SERVICE INFO ================= --}}

                <div class="service-box p-4 mb-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">

                                Layanan

                            </small>

                            <h5 class="fw-bold mb-0">

                                {{ $reservation->service->name }}

                            </h5>

                        </div>

                        <span class="badge bg-primary rounded-pill px-3 py-2">

                            Reservasi

                        </span>

                    </div>

                    <hr>

                    <div class="row">

                        <div class="col-6">

                            <small class="text-muted">

                                Tanggal

                            </small>

                            <div class="fw-semibold">

                                {{ \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('d F Y') }}

                            </div>

                        </div>

                        <div class="col-6">

                            <small class="text-muted">

                                Jam

                            </small>

                            <div class="fw-semibold">

                                {{ $reservation->reservation_time }}

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ================= FORM ================= --}}

                <form action="{{ route('payment.store') }}" method="POST">

                    @csrf

                    <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">

                    <input type="hidden" name="payment_phase" value="{{ request('payment_phase', 'first') }}">

                    <input type="hidden" id="servicePrice" value="{{ $reservation->service->price }}">
                    {{-- ================= METODE PEMBAYARAN ================= --}}

                    <div class="service-box p-4 mb-4">

                        <h5 class="fw-bold mb-4">

                            <i class="bi bi-wallet2 text-primary me-2"></i>

                            Metode Pembayaran

                        </h5>

                        <div class="form-check payment-option mb-3">

                            <input class="form-check-input" type="radio" name="payment_method" id="midtrans"
                                value="midtrans" checked>

                            <label class="form-check-label w-100" for="midtrans">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <strong>

                                            Midtrans

                                        </strong>

                                        <br>

                                        <small class="text-muted">

                                            QRIS • Virtual Account • E-Wallet

                                        </small>

                                    </div>

                                    <i class="bi bi-credit-card-2-front-fill fs-3 text-primary"></i>

                                </div>

                            </label>

                        </div>

                        <div class="form-check payment-option">

                            <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod">

                            <label class="form-check-label w-100" for="cod">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <strong>

                                            Cash On Delivery (COD)

                                        </strong>

                                        <br>

                                        <small class="text-muted">

                                            Bayar langsung di lokasi

                                        </small>

                                    </div>

                                    <i class="bi bi-cash-coin fs-3 text-success"></i>

                                </div>

                            </label>

                        </div>

                    </div>

                    {{-- ================= JENIS PEMBAYARAN ================= --}}

                    <div class="service-box p-4 mb-4">

                        <h5 class="fw-bold mb-4">

                            <i class="bi bi-percent text-primary me-2"></i>

                            Jenis Pembayaran

                        </h5>

                        <div class="form-check payment-option mb-3">

                            <input class="form-check-input payment-type" type="radio" name="payment_type" id="dp"
                                value="dp" checked>

                            <label class="form-check-label w-100" for="dp">

                                <div class="d-flex justify-content-between">

                                    <div>

                                        <strong>

                                            DP 50%

                                        </strong>

                                        <br>

                                        <small class="text-muted">

                                            Bayar 50% sekarang, sisanya saat datang.

                                        </small>

                                    </div>

                                    <span class="badge bg-warning">

                                        50%

                                    </span>

                                </div>

                            </label>

                        </div>

                        <div class="form-check payment-option">

                            <input class="form-check-input payment-type" type="radio" name="payment_type" id="full"
                                value="full">

                            <label class="form-check-label w-100" for="full">

                                <div class="d-flex justify-content-between">

                                    <div>

                                        <strong>

                                            Bayar Penuh

                                        </strong>

                                        <br>

                                        <small class="text-muted">

                                            Pembayaran lunas sekarang.

                                        </small>

                                    </div>

                                    <span class="badge bg-success">

                                        100%

                                    </span>

                                </div>

                            </label>

                        </div>

                    </div>
                    {{-- ================= RINGKASAN PEMBAYARAN ================= --}}

                    <div class="service-box p-4 mb-4">

                        <h5 class="fw-bold mb-4">

                            <i class="bi bi-receipt text-primary me-2"></i>

                            Ringkasan Pembayaran

                        </h5>

                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-muted">

                                Total Harga

                            </span>

                            <strong id="totalPrice">

                                Rp {{ number_format($reservation->service->price,0,',','.') }}

                            </strong>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">

                            <span class="text-muted">

                                DP 50%

                            </span>

                            <strong class="text-warning" id="dpPrice">

                                Rp {{ number_format($reservation->service->price / 2,0,',','.') }}

                            </strong>

                        </div>

                        <div class="d-flex justify-content-between">

                            <span class="text-muted">

                                Sisa Pembayaran

                            </span>

                            <strong class="text-danger" id="remainingPrice">

                                Rp {{ number_format($reservation->service->price / 2,0,',','.') }}

                            </strong>

                        </div>

                    </div>

                    {{-- ================= BUTTON ================= --}}

                    <div class="d-grid gap-3">

                        <button type="button" id="btnPayment"
                            class="btn btn-blue booking-btn py-3 rounded-pill fw-semibold">

                            <i class="bi bi-credit-card-fill me-2"></i>

                            Lanjut Pembayaran

                        </button>

                        <a href="{{ url()->previous() }}" class="btn btn-light border py-3 rounded-pill fw-semibold">

                            <i class="bi bi-arrow-left me-2"></i>

                            Kembali

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@push('scripts')

<script>
document
    .getElementById('btnPayment')
    .addEventListener('click', function() {

        const method = document.querySelector(
            'input[name="payment_method"]:checked'
        ).value;

        const paymentType = document.querySelector(
            'input[name="payment_type"]:checked'
        ).value;

        const reservation = "{{ $reservation->id }}";

        if (method === 'cod') {

            window.location.href =
                "{{ url('/payment') }}/" +
                reservation +
                "/cod?payment_type=" +
                paymentType;

            return;

        }

        document.querySelector('form').submit();

    });
</script>

@endpush