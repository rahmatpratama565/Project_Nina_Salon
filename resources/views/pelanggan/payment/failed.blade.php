@extends('layouts.app')

@section('title','Pembayaran Gagal')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="glass booking-card p-4 p-lg-5 soft-shadow position-relative overflow-hidden" data-aos="zoom-in">

                {{-- BG GLOW --}}
                <div class="booking-glow"></div>

                {{-- ================= HEADER ================= --}}
                <div class="text-center mb-5">

                    <div
                        class="booking-icon mx-auto d-flex align-items-center justify-content-center rounded-circle mb-4 bg-danger text-white">

                        <i class="bi bi-x-circle-fill fs-1"></i>

                    </div>

                    <h2 class="fw-bold text-danger">

                        Pembayaran Gagal

                    </h2>

                    <p class="text-muted">

                        Mohon maaf, pembayaran Anda belum berhasil diproses.

                    </p>

                </div>

                {{-- ================= ALERT ================= --}}
                <div class="alert alert-danger rounded-4 border-0">

                    <div class="d-flex align-items-center">

                        <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>

                        <div>

                            <strong>

                                Pembayaran Tidak Berhasil

                            </strong>

                            <br>

                            Silakan lakukan pembayaran kembali atau pilih metode pembayaran lain.

                        </div>

                    </div>

                </div>

                {{-- ================= DETAIL ================= --}}
                <div class="service-box p-4 my-4">

                    <h5 class="fw-bold mb-4">

                        Detail Reservasi

                    </h5>

                    <div class="row gy-4">

                        {{-- Layanan --}}
                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Layanan

                            </small>

                            <div class="fw-semibold">

                                {{ $reservation->service->name }}

                            </div>

                        </div>

                        {{-- Tanggal --}}
                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Tanggal

                            </small>

                            <div class="fw-semibold">

                                {{ \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('d F Y') }}

                            </div>

                        </div>

                        {{-- Jam --}}
                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Jam

                            </small>

                            <div class="fw-semibold">

                                {{ $reservation->reservation_time }}

                            </div>

                        </div>

                        {{-- Total Pembayaran --}}
                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Total Pembayaran

                            </small>

                            <div class="fw-bold text-danger">

                                @if($payment)

                                Rp {{ number_format($payment->total_amount,0,',','.') }}

                                @else

                                -

                                @endif

                            </div>

                        </div>

                        {{-- Status Reservasi --}}
                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Status Reservasi

                            </small>

                            @switch($reservation->status)

                            @case('pending')

                            <span class="badge bg-warning text-dark px-3 py-2">

                                Pending

                            </span>

                            @break

                            @case('approved')

                            <span class="badge bg-primary px-3 py-2">

                                Disetujui

                            </span>

                            @break

                            @case('success')

                            <span class="badge bg-success px-3 py-2">

                                Selesai

                            </span>

                            @break

                            @case('cancel')

                            <span class="badge bg-danger px-3 py-2">

                                Dibatalkan

                            </span>

                            @break

                            @default

                            <span class="badge bg-secondary px-3 py-2">

                                -

                            </span>

                            @endswitch

                        </div>

                        {{-- Status Pembayaran --}}
                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Status Pembayaran

                            </small>

                            @if($payment)

                            @switch($payment->payment_status)

                            @case('pending')

                            <span class="badge bg-warning text-dark px-3 py-2">

                                Pending

                            </span>

                            @break

                            @case('waiting_confirmation')

                            <span class="badge bg-info px-3 py-2">

                                Menunggu Konfirmasi

                            </span>

                            @break

                            @case('dp_paid')

                            <span class="badge bg-primary px-3 py-2">

                                DP Disetujui

                            </span>

                            @break

                            @case('paid')

                            <span class="badge bg-success px-3 py-2">

                                Lunas

                            </span>

                            @break

                            @case('rejected')

                            <span class="badge bg-danger px-3 py-2">

                                Ditolak

                            </span>

                            @break

                            @case('cancelled')

                            <span class="badge bg-secondary px-3 py-2">

                                Dibatalkan

                            </span>

                            @break

                            @default

                            <span class="badge bg-secondary px-3 py-2">

                                -

                            </span>

                            @endswitch

                            @else

                            <span class="badge bg-secondary px-3 py-2">

                                Belum Ada Pembayaran

                            </span>

                            @endif

                        </div>

                    </div>

                </div>

                {{-- ================= BUTTON ================= --}}
                <div class="d-grid gap-3">

                    <a href="{{ route('payment.create',$reservation->id) }}" class="btn btn-danger rounded-pill py-3">

                        <i class="bi bi-arrow-repeat me-2"></i>

                        Coba Bayar Lagi

                    </a>

                    <a href="{{ route('payment.detail',$reservation->id) }}"
                        class="btn btn-outline-primary rounded-pill py-3">

                        <i class="bi bi-eye-fill me-2"></i>

                        Detail Pembayaran

                    </a>

                    <a href="{{ route('reservation.history') }}" class="btn btn-light border rounded-pill py-3">

                        <i class="bi bi-clock-history me-2"></i>

                        Riwayat Reservasi

                    </a>

                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary rounded-pill py-3">

                        <i class="bi bi-house-fill me-2"></i>

                        Kembali ke Dashboard

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection