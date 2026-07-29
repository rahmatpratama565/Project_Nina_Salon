@extends('layouts.app')

@section('title','Pembayaran COD')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="glass booking-card p-5 text-center position-relative overflow-hidden">

                {{-- Background Glow --}}
                <div class="booking-glow"></div>

                {{-- Icon --}}
                <div class="booking-icon mx-auto mb-4">

                    <i class="bi bi-cash-coin"></i>

                </div>

                {{-- Title --}}
                <h2 class="fw-bold text-primary mb-3">

                    Pembayaran COD

                </h2>

                <p class="text-muted mb-4">

                    Silakan lakukan pembayaran secara langsung (Cash On Delivery)
                    kepada petugas sesuai nominal berikut.

                </p>

                {{-- Detail --}}
                <div class="service-box text-start p-4 mb-4">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <small class="text-muted">

                                Layanan

                            </small>

                            <div class="fw-semibold">

                                {{ $reservation->service->name }}

                            </div>

                        </div>

                        <div class="col-md-6 text-md-end">

                            <small class="text-muted">

                                Jenis Pembayaran

                            </small>

                            <div class="fw-semibold text-primary text-uppercase">

                                {{ strtoupper($paymentType) }}

                            </div>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted">

                                Metode

                            </small>

                            <div class="fw-semibold">

                                Cash On Delivery (COD)

                            </div>

                        </div>

                        <div class="col-md-6 text-md-end">

                            <small class="text-muted">

                                Total Bayar

                            </small>

                            <div class="fw-bold text-primary fs-5">

                                Rp
                                {{ number_format(
                                    $paymentType == 'full'
                                        ? $nominal['total_amount']
                                        : $nominal['dp_amount'],
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Informasi --}}
                <div class="alert alert-warning text-start rounded-4 mb-4">

                    <strong>Informasi</strong>

                    <ul class="mb-0 mt-2">

                        <li>Pembayaran dilakukan saat bertemu petugas.</li>

                        <li>Admin akan melakukan verifikasi pembayaran.</li>

                        <li>Status pembayaran berubah setelah diverifikasi.</li>

                    </ul>

                </div>

                {{-- Form --}}
                <form method="POST" action="{{ $isPelunasan
                    ? route('payment.cod.pelunasan', $payment->id)
                    : route('payment.cod.store') }}">

                    @csrf

                    <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">

                    <input type="hidden" name="payment_type" value="{{ $paymentType }}">

                    <button type="submit" class="btn btn-success btn-lg rounded-pill px-5">

                        <i class="bi bi-check-circle-fill me-2"></i>

                        {{ $isPelunasan
                        ? 'Konfirmasi Pelunasan COD'
                        : 'Konfirmasi Pembayaran COD' }}

                    </button>

                </form>

                <div class="mt-4">

                    <a href="{{ route('payment.detail',$reservation->id) }}"
                        class="btn btn-light border rounded-pill px-4">

                        Kembali

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')

<style>
.booking-card {

    border-radius: 30px;

    backdrop-filter: blur(18px);

    border: 1px solid rgba(255, 255, 255, .12);

}

.booking-glow {

    position: absolute;

    width: 250px;

    height: 250px;

    right: -120px;

    top: -120px;

    border-radius: 50%;

    background: radial-gradient(rgba(16, 185, 129, .18),
            transparent 70%);

}

.booking-icon {

    width: 90px;

    height: 90px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: auto;

    border-radius: 50%;

    font-size: 38px;

    color: #fff;

    background: linear-gradient(135deg,
            #10b981,
            #059669);

    box-shadow: 0 15px 35px rgba(16, 185, 129, .25);

}

.service-box {

    border-radius: 20px;

    background: rgba(255, 255, 255, .45);

    backdrop-filter: blur(12px);

}
</style>

@endpush