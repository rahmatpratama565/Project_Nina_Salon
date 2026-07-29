@extends('layouts.app')

@section('title','Detail Reservasi')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8">

            <div class="glass booking-card p-4 p-lg-5 soft-shadow position-relative overflow-hidden">

                <div class="booking-glow"></div>

                <div class="text-center mb-5">

                    <div
                        class="booking-icon mx-auto d-flex align-items-center justify-content-center rounded-circle mb-4">

                        <i class="bi bi-file-earmark-text-fill"></i>

                    </div>

                    <h2 class="fw-bold text-primary">

                        Detail Reservasi

                    </h2>

                    <p class="text-muted">

                        Informasi lengkap reservasi dan pembayaran Anda.

                    </p>

                </div>

                <div class="service-box p-4 mb-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">

                                Layanan

                            </small>

                            <h4 class="fw-bold">

                                {{ $reservation->service->name }}

                            </h4>

                        </div>

                        @switch($reservation->status)

                        @case('pending')

                        <span class="badge bg-warning">

                            Pending

                        </span>

                        @break

                        @case('approved')

                        <span class="badge bg-primary">

                            Approved

                        </span>

                        @break

                        @case('success')

                        <span class="badge bg-success">

                            Selesai

                        </span>

                        @break

                        @case('cancel')

                        <span class="badge bg-danger">

                            Dibatalkan

                        </span>

                        @break

                        @endswitch

                    </div>

                </div>
                {{-- ================= INFORMASI RESERVASI ================= --}}

                <div class="service-box p-4 mb-4">

                    <h5 class="fw-bold mb-4">

                        <i class="bi bi-calendar-check-fill text-primary me-2"></i>

                        Informasi Reservasi

                    </h5>

                    <div class="row gy-4">

                        {{-- Tanggal Reservasi --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Tanggal Reservasi

                            </small>

                            <div class="fw-semibold fs-6">

                                <i class="bi bi-calendar-event-fill text-primary me-2"></i>

                                {{ \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('d F Y') }}

                            </div>

                        </div>

                        {{-- Jam Reservasi --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Jam Reservasi

                            </small>

                            <div class="fw-semibold fs-6">

                                <i class="bi bi-clock-fill text-primary me-2"></i>

                                {{ $reservation->reservation_time ?? '-' }}

                            </div>

                        </div>

                        {{-- Nama Pelanggan --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Nama Pelanggan

                            </small>

                            <div class="fw-semibold fs-6">

                                <i class="bi bi-person-fill text-primary me-2"></i>

                                {{ $reservation->user->name }}

                            </div>

                        </div>

                        {{-- Email --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Email

                            </small>

                            <div class="fw-semibold fs-6">

                                <i class="bi bi-envelope-fill text-primary me-2"></i>

                                {{ $reservation->user->email }}

                            </div>

                        </div>

                        {{-- Harga Layanan --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Harga Layanan

                            </small>

                            <div class="fw-bold text-success fs-5">

                                <i class="bi bi-cash-stack me-2"></i>

                                Rp {{ number_format($reservation->service->price,0,',','.') }}

                            </div>

                        </div>

                        {{-- Status Reservasi --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Status Reservasi

                            </small>

                            <div>

                                @switch($reservation->status)

                                @case('pending')

                                <span class="badge bg-warning rounded-pill px-3 py-2">

                                    Pending

                                </span>

                                @break

                                @case('approved')

                                <span class="badge bg-primary rounded-pill px-3 py-2">

                                    Dikonfirmasi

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

                        </div>

                        {{-- Catatan --}}

                        <div class="col-12">

                            <small class="text-muted d-block">

                                Catatan

                            </small>

                            <div class="border rounded-4 p-3 bg-light">

                                {{ $reservation->notes ?? 'Tidak ada catatan.' }}

                            </div>

                        </div>

                    </div>

                </div>

                {{-- ================= INFORMASI PEMBAYARAN ================= --}}

                <div class="service-box p-4 mb-4">

                    <h5 class="fw-bold mb-4">

                        <i class="bi bi-credit-card-fill text-primary me-2"></i>

                        Informasi Pembayaran

                    </h5>

                    <div class="row gy-4">

                        {{-- Metode Pembayaran --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Metode Pembayaran

                            </small>

                            <div class="fw-semibold">

                                @if($payment)

                                @if($payment->payment_method == 'midtrans')

                                <span class="badge bg-primary rounded-pill px-3 py-2">

                                    Midtrans

                                </span>

                                @else

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    COD

                                </span>

                                @endif

                                @else

                                <span class="badge bg-secondary rounded-pill">

                                    Belum Dipilih

                                </span>

                                @endif

                            </div>

                        </div>

                        {{-- Jenis Pembayaran --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Jenis Pembayaran

                            </small>

                            <div class="fw-semibold">

                                @if($payment)

                                @if($payment->payment_type == 'dp')

                                <span class="badge bg-warning rounded-pill px-3 py-2">

                                    DP 50%

                                </span>

                                @else

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    Bayar Penuh

                                </span>

                                @endif

                                @else

                                -

                                @endif

                            </div>

                        </div>

                        {{-- Status Pembayaran --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Status Pembayaran

                            </small>

                            <div>

                                @if($payment)

                                @switch($payment->payment_status)

                                @case('pending')

                                <span class="badge bg-warning rounded-pill px-3 py-2">

                                    Belum Dibayar

                                </span>

                                @break

                                @case('waiting_confirmation')

                                <span class="badge bg-info rounded-pill px-3 py-2">

                                    Menunggu Konfirmasi Admin

                                </span>

                                @break

                                @case('dp_paid')

                                <span class="badge bg-primary rounded-pill px-3 py-2">

                                    DP Disetujui

                                </span>

                                @break

                                @case('paid')

                                <span class="badge bg-success rounded-pill px-3 py-2">

                                    Lunas

                                </span>

                                @break

                                @case('rejected')

                                <span class="badge bg-danger rounded-pill px-3 py-2">

                                    Pembayaran Ditolak

                                </span>

                                @break

                                @case('cancelled')

                                <span class="badge bg-secondary rounded-pill px-3 py-2">

                                    Dibatalkan

                                </span>

                                @break

                                @default

                                <span class="badge bg-secondary rounded-pill px-3 py-2">

                                    -

                                </span>

                                @endswitch

                                @else

                                <span class="badge bg-secondary">

                                    Belum Ada Pembayaran

                                </span>

                                @endif

                            </div>

                        </div>

                        <div class="row g-4">

                            {{-- ================= TOTAL HARGA ================= --}}
                            <div class="col-md-4">

                                <small class="text-muted d-block">

                                    Total Harga

                                </small>

                                <div class="fw-bold text-success fs-5">

                                    Rp {{ number_format($reservation->service->price,0,',','.') }}

                                </div>

                            </div>

                            {{-- ================= SUDAH DIBAYAR ================= --}}
                            <div class="col-md-4">

                                <small class="text-muted d-block">

                                    Sudah Dibayar

                                </small>

                                <div class="fw-bold text-primary fs-5">

                                    @if($payment)

                                    @switch($payment->payment_status)

                                    {{-- Belum bayar --}}
                                    @case('pending')
                                    Rp 0
                                    @break

                                    {{-- Menunggu konfirmasi admin --}}
                                    @case('waiting_confirmation')

                                    @if($payment->payment_type == 'dp')

                                    Rp {{ number_format($payment->dp_amount,0,',','.') }}

                                    @else

                                    Rp {{ number_format($payment->total_amount,0,',','.') }}

                                    @endif

                                    @break

                                    {{-- DP sudah disetujui --}}
                                    @case('dp_paid')

                                    Rp {{ number_format($payment->dp_amount,0,',','.') }}

                                    @break

                                    {{-- Lunas --}}
                                    @case('paid')

                                    Rp {{ number_format($payment->total_amount,0,',','.') }}

                                    @break

                                    {{-- Ditolak --}}
                                    @case('rejected')

                                    Rp 0

                                    @break

                                    {{-- Dibatalkan --}}
                                    @case('cancelled')

                                    Rp 0

                                    @break

                                    @default

                                    Rp 0

                                    @endswitch

                                    @else

                                    Rp 0

                                    @endif

                                </div>

                            </div>

                            {{-- ================= SISA PEMBAYARAN ================= --}}
                            <div class="col-md-4">

                                <small class="text-muted d-block">

                                    Sisa Pembayaran

                                </small>

                                <div class="fw-bold text-danger fs-5">

                                    @if($payment)

                                    @switch($payment->payment_status)

                                    {{-- Belum bayar --}}
                                    @case('pending')

                                    Rp {{ number_format($payment->total_amount,0,',','.') }}

                                    @break

                                    {{-- Menunggu konfirmasi admin --}}
                                    @case('waiting_confirmation')

                                    @if($payment->payment_type == 'dp')

                                    Rp {{ number_format($payment->remaining_amount,0,',','.') }}

                                    @else

                                    Rp 0

                                    @endif

                                    @break

                                    {{-- DP disetujui --}}
                                    @case('dp_paid')

                                    Rp {{ number_format($payment->remaining_amount,0,',','.') }}

                                    @break

                                    {{-- Lunas --}}
                                    @case('paid')

                                    Rp 0

                                    @break

                                    {{-- Ditolak --}}
                                    @case('rejected')

                                    Rp {{ number_format($payment->total_amount,0,',','.') }}

                                    @break

                                    {{-- Dibatalkan --}}
                                    @case('cancelled')

                                    Rp {{ number_format($payment->total_amount,0,',','.') }}

                                    @break

                                    @default

                                    Rp {{ number_format($payment->total_amount,0,',','.') }}

                                    @endswitch

                                    @else

                                    Rp {{ number_format($reservation->service->price,0,',','.') }}

                                    @endif

                                </div>

                            </div>

                        </div>

                        {{-- Kode Transaksi --}}

                        <div class="col-md-6">

                            <small class="text-muted d-block">

                                Kode Transaksi

                            </small>

                            <div>

                                {{ $payment->transaction_code ?? '-' }}

                            </div>

                        </div>

                    </div>

                </div>
                {{-- ================= AKSI ================= --}}

                <div class="service-box p-4">

                    <h5 class="fw-bold mb-4">

                        <i class="bi bi-lightning-charge-fill text-primary me-2"></i>

                        Aksi

                    </h5>

                    <div class="d-grid gap-3">

                        {{-- ========================================= --}}
                        {{-- BELUM ADA DATA PEMBAYARAN --}}
                        {{-- ========================================= --}}

                        @if(!$payment)

                        <a href="{{ route('payment.create', $reservation->id) }}"
                            class="btn btn-primary rounded-pill py-3 fw-semibold">

                            <i class="bi bi-credit-card-fill me-2"></i>

                            Pilih Metode Pembayaran

                        </a>

                        @else

                        {{-- ========================================= --}}
                        {{-- PENDING (BELUM BAYAR) --}}
                        {{-- ========================================= --}}

                        @if($payment->payment_status == 'pending')

                        @if($payment->payment_method == 'midtrans')

                        <a href="{{ route('payment.midtrans', $payment->id) }}"
                            class="btn btn-warning rounded-pill py-3 fw-semibold">

                            <i class="bi bi-wallet2 me-2"></i>

                            Lanjutkan Pembayaran

                        </a>

                        @elseif($payment->payment_method == 'cod')

                        <a href="{{ route('payment.cod.create', [
                'reservation' => $reservation->id,
                'payment_type' => $payment->payment_type
            ]) }}" class="btn btn-success rounded-pill py-3 fw-semibold">

                            <i class="bi bi-cash-coin me-2"></i>

                            Lanjutkan Pembayaran COD

                        </a>

                        @endif

                        @endif

                        {{-- ========================================= --}}
                        {{-- MENUNGGU KONFIRMASI ADMIN --}}
                        {{-- ========================================= --}}

                        @if($payment->payment_status == 'waiting_confirmation')

                        <button class="btn btn-info rounded-pill py-3 fw-semibold" disabled>

                            <i class="bi bi-hourglass-split me-2"></i>

                            Menunggu Konfirmasi Admin

                        </button>

                        @endif

                        @if(
                        $payment->payment_status == 'dp_paid'
                        &&
                        $payment->remaining_amount > 0
                        )

                        @if($payment->payment_method == 'midtrans')

                        <a href="{{ route('payment.create', [
                'reservation' => $reservation->id,
                'payment_phase' => 'full'
            ]) }}" class="btn btn-success rounded-pill py-3 fw-semibold">

                            <i class="bi bi-credit-card-fill me-2"></i>

                            Bayar Pelunasan

                        </a>

                        @elseif($payment->payment_method == 'cod')

                        <a href="{{ route('payment.cod.create', [
                'reservation' => $reservation->id,
                'payment_type' => 'full'
            ]) }}" class="btn btn-success rounded-pill py-3 fw-semibold">

                            <i class="bi bi-cash-coin me-2"></i>

                            Bayar Pelunasan COD

                        </a>

                        @endif

                        @endif
                        {{-- ========================================= --}}
                        {{-- SUDAH LUNAS --}}
                        {{-- ========================================= --}}

                        @if($payment->payment_status == 'paid')

                        <button class="btn btn-success rounded-pill py-3 fw-semibold" disabled>

                            <i class="bi bi-check-circle-fill me-2"></i>

                            Pembayaran Lunas

                        </button>

                        @endif

                        {{-- ========================================= --}}
                        {{-- DITOLAK ADMIN --}}
                        {{-- ========================================= --}}

                        @if($payment->payment_status == 'rejected')

                        <a href="{{ route('payment.create',$reservation->id) }}"
                            class="btn btn-danger rounded-pill py-3 fw-semibold">

                            <i class="bi bi-arrow-repeat me-2"></i>

                            Bayar Ulang

                        </a>

                        @endif

                        {{-- ========================================= --}}
                        {{-- DIBATALKAN / EXPIRED --}}
                        {{-- ========================================= --}}

                        @if($payment->payment_status == 'cancelled')

                        <a href="{{ route('payment.create',$reservation->id) }}"
                            class="btn btn-secondary rounded-pill py-3 fw-semibold">

                            <i class="bi bi-arrow-clockwise me-2"></i>

                            Bayar Lagi

                        </a>

                        @endif

                        @endif

                        {{-- ========================================= --}}
                        {{-- BATALKAN RESERVASI --}}
                        {{-- ========================================= --}}

                        @if(in_array($reservation->status, ['pending','approved']))

                        <form action="{{ route('reservation.cancel',$reservation->id) }}" method="POST">

                            @csrf

                            <button type="submit" class="btn btn-outline-danger rounded-pill py-3 w-100 fw-semibold"
                                onclick="return confirm('Yakin ingin membatalkan reservasi ini?')">

                                <i class="bi bi-x-circle-fill me-2"></i>

                                Batalkan Reservasi

                            </button>

                        </form>

                        @endif

                    </div>

                </div>

                {{-- ========================================= --}}
                {{-- NAVIGASI --}}
                {{-- ========================================= --}}

                <div class="d-grid gap-3 mt-4">

                    {{-- RIWAYAT --}}
                    <a href="{{ route('reservation.history') }}"
                        class="btn btn-outline-primary rounded-pill py-3 fw-semibold shadow-sm">

                        <i class="bi bi-clock-history me-2"></i>

                        Lihat Riwayat Reservasi

                    </a>

                    {{-- KEMBALI --}}
                    <a href="{{ url()->previous() }}"
                        class="btn btn-light border rounded-pill py-3 fw-semibold shadow-sm">

                        <i class="bi bi-arrow-left-circle me-2"></i>

                        Kembali

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

</div>

<style>
/* ============================= */
/* PAYMENT ACTION */
/* ============================= */

.booking-btn {

    transition: .35s;

    box-shadow: 0 12px 30px rgba(244, 114, 182, .18);

}

.booking-btn:hover {

    transform: translateY(-2px);

}

.service-box {

    border-radius: 24px;

}

.service-box .btn {

    transition: .3s;

}

.service-box .btn:hover {

    transform: translateY(-2px);

}
</style>

@endsection