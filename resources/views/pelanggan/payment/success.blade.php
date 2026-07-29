@extends('layouts.app')

@section('title','Pembayaran Berhasil')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="glass booking-card p-4 p-lg-5 soft-shadow position-relative overflow-hidden">

                {{-- Glow --}}
                <div class="booking-glow"></div>

                {{-- ================= HEADER ================= --}}
                <div class="text-center mb-5">

                    <div
                        class="booking-icon mx-auto d-flex align-items-center justify-content-center rounded-circle mb-4 bg-warning text-white">

                        <i class="bi bi-hourglass-split fs-1"></i>

                    </div>

                    <h2 class="fw-bold text-warning">

                        Pembayaran Berhasil Dikirim

                    </h2>

                    <p class="text-muted mb-0">

                        Pembayaran Anda telah berhasil diterima oleh sistem.

                    </p>

                    <p class="text-muted">

                        Saat ini pembayaran sedang menunggu konfirmasi dari Admin.

                    </p>

                </div>

                {{-- ================= ALERT ================= --}}
                <div class="alert alert-warning border-0 rounded-4">

                    <div class="d-flex align-items-start">

                        <i class="bi bi-info-circle-fill fs-4 me-3 mt-1"></i>

                        <div>

                            <strong>

                                Menunggu Konfirmasi Admin

                            </strong>

                            <br>

                            Pembayaran Anda telah berhasil masuk ke sistem.
                            Admin akan melakukan pengecekan pembayaran sebelum
                            reservasi disetujui.

                        </div>

                    </div>

                </div>

                {{-- ================= DETAIL RESERVASI ================= --}}
                <div class="service-box p-4 my-4">

                    <h5 class="fw-bold mb-4">

                        <i class="bi bi-calendar-check-fill text-primary me-2"></i>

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

                                Tanggal Reservasi

                            </small>

                            <div class="fw-semibold">

                                {{ \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('d F Y') }}

                            </div>

                        </div>

                        {{-- Jam --}}
                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Jam Reservasi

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

                            <div class="fw-bold text-primary">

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

                            @case('waiting_confirmation')

                            <span class="badge bg-warning text-dark px-3 py-2">

                                Menunggu Konfirmasi Admin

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

                                Pending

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

                {{-- ================= INFORMASI ================= --}}
                <div class="alert alert-light border rounded-4">

                    <h6 class="fw-bold mb-3">

                        <i class="bi bi-lightbulb-fill text-warning me-2"></i>

                        Apa yang terjadi selanjutnya?

                    </h6>

                    <ul class="mb-0">

                        <li>

                            Admin akan memverifikasi pembayaran Anda.

                        </li>

                        <li>

                            Setelah pembayaran dikonfirmasi, status reservasi akan berubah menjadi
                            <strong>Disetujui</strong>.

                        </li>

                        <li>

                            Jika terdapat kendala pada pembayaran, Admin dapat menghubungi Anda.

                        </li>

                        <li>

                            Anda dapat memantau perkembangan pembayaran melalui halaman Detail Pembayaran atau Riwayat
                            Reservasi.

                        </li>

                    </ul>

                </div>

                {{-- ================= BUTTON ================= --}}
                <div class="d-grid gap-3 mt-4">

                    <a href="{{ route('payment.detail',$reservation->id) }}"
                        class="btn btn-blue booking-btn rounded-pill py-3">

                        <i class="bi bi-credit-card-fill me-2"></i>

                        Lihat Detail Pembayaran

                    </a>

                    <a href="{{ route('reservation.history') }}" class="btn btn-outline-primary rounded-pill py-3">

                        <i class="bi bi-clock-history me-2"></i>

                        Riwayat Reservasi

                    </a>

                    <a href="{{ route('dashboard') }}" class="btn btn-light border rounded-pill py-3">

                        <i class="bi bi-house-fill me-2"></i>

                        Kembali ke Dashboard

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection