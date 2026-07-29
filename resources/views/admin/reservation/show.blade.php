@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto space-y-6">

    {{-- ========================================= --}}
    {{-- HEADER --}}
    {{-- ========================================= --}}

    <div class="flex items-center justify-between">

        <div>

            <h2 class="text-3xl font-bold text-gray-800">

                Detail Reservasi

            </h2>

            <p class="text-gray-500 mt-1">

                Informasi reservasi dan pembayaran pelanggan.

            </p>

        </div>


    </div>

    {{-- ========================================= --}}
    {{-- GRID --}}
    {{-- ========================================= --}}

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- ========================================= --}}
        {{-- LEFT --}}
        {{-- ========================================= --}}

        <div class="lg:col-span-2 space-y-6">

            {{-- RESERVASI --}}

            <div class="bg-white rounded-3xl shadow border border-gray-100">

                <div class="px-6 py-5 border-b">

                    <h3 class="font-semibold text-lg">

                        📋 Detail Reservasi

                    </h3>

                </div>

                <div class="p-6 grid md:grid-cols-2 gap-5">

                    <div>

                        <small class="text-gray-500">

                            Layanan

                        </small>

                        <p class="font-semibold text-gray-800 mt-1">

                            {{ $reservation->service->name }}

                        </p>

                    </div>

                    <div>

                        <small class="text-gray-500">

                            Status Reservasi

                        </small>

                        <div class="mt-2">

                            @if($reservation->status=='pending')

                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">

                                Menunggu

                            </span>

                            @elseif($reservation->status=='approved')

                            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">

                                Disetujui

                            </span>

                            @else

                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-semibold">

                                Ditolak

                            </span>

                            @endif

                        </div>

                    </div>

                    <div>

                        <small class="text-gray-500">

                            Tanggal

                        </small>

                        <p class="font-semibold">

                            {{ $reservation->reservation_date }}

                        </p>

                    </div>

                    <div>

                        <small class="text-gray-500">

                            Jam

                        </small>

                        <p class="font-semibold">

                            {{ $reservation->reservation_time ?? '-' }}

                        </p>

                    </div>

                </div>

            </div>

            {{-- PEMBAYARAN --}}

            <div class="bg-white rounded-3xl shadow border border-gray-100">

                <div class="px-6 py-5 border-b">

                    <h3 class="font-semibold text-lg">

                        💳 Detail Pembayaran

                    </h3>

                </div>

                <div class="p-6">

                    @if($payment)

                    <div class="grid md:grid-cols-2 gap-6">

                        <div>

                            <small class="text-gray-500">

                                Metode

                            </small>

                            <p class="font-semibold uppercase">

                                {{ $payment->payment_method }}

                            </p>

                        </div>

                        <div>

                            <small class="text-gray-500">

                                Jenis

                            </small>

                            <p class="font-semibold uppercase">

                                {{ $payment->payment_type }}

                            </p>

                        </div>

                        <div>

                            <small class="text-gray-500">

                                Total Pembayaran

                            </small>

                            <p class="font-bold text-blue-600 text-lg">

                                Rp {{ number_format($payment->total_amount,0,',','.') }}

                            </p>

                        </div>

                        @if($payment->payment_type=='dp')

                        <div>

                            <small class="text-gray-500">

                                DP

                            </small>

                            <p class="font-semibold">

                                Rp {{ number_format($payment->dp_amount,0,',','.') }}

                            </p>

                        </div>

                        <div>

                            <small class="text-gray-500">

                                Sisa Pembayaran

                            </small>

                            <p class="font-semibold text-red-600">

                                Rp {{ number_format($payment->remaining_amount,0,',','.') }}

                            </p>

                        </div>

                        @endif

                        <div>

                            <small class="text-gray-500">

                                Status Pembayaran

                            </small>

                            <div class="mt-2">

                                @php

                                $status = $payment->payment_status;

                                @endphp

                                @switch($status)

                                @case('pending')

                                <span
                                    class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">

                                    Pending

                                </span>

                                @break

                                @case('waiting_confirmation')

                                <span
                                    class="px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-sm font-semibold">

                                    Menunggu Konfirmasi Admin

                                </span>

                                @break

                                @case('dp_paid')

                                <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">

                                    DP Dibayar

                                </span>

                                @break

                                @case('paid')

                                <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">

                                    Lunas

                                </span>

                                @break

                                @case('rejected')

                                <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm font-semibold">

                                    Ditolak

                                </span>

                                @break

                                @case('cancelled')

                                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm font-semibold">

                                    Dibatalkan

                                </span>

                                @break

                                @default

                                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm font-semibold">

                                    {{ ucfirst($status) }}

                                </span>

                                @endswitch

                            </div>

                        </div>

                    </div>

                    @else

                    <div class="bg-red-50 border border-red-200 rounded-2xl p-5 text-red-600">

                        Belum ada data pembayaran.

                    </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- ========================================= --}}
        {{-- RIGHT --}}
        {{-- ========================================= --}}

        <div>

            <div class="bg-white rounded-3xl shadow border border-gray-100 sticky top-6">

                <div class="p-6 text-center">

                    <div
                        class="w-20 h-20 mx-auto rounded-full bg-pink-500 text-white flex items-center justify-center text-3xl font-bold">

                        {{ strtoupper(substr($reservation->user->name,0,1)) }}

                    </div>

                    <h3 class="mt-4 font-bold text-lg">

                        {{ $reservation->user->name }}

                    </h3>

                    <p class="text-gray-500">

                        {{ $reservation->user->email }}

                    </p>

                </div>

                <div class="border-t p-6">

                    <h4 class="font-semibold mb-4">

                        ⚙️ Aksi

                    </h4>

                    <div class="space-y-3">

                        @if(
                        $payment &&
                        $payment->payment_status == 'waiting_confirmation'
                        )

                        {{-- ================= TERIMA ================= --}}

                        <a href="{{ url('/admin/reservation/'.$reservation->id.'/approved') }}"
                            onclick="return confirm('Yakin ingin menyetujui pembayaran ini?')"
                            class="w-full flex items-center justify-center py-3 rounded-xl bg-green-500 hover:bg-green-600 text-white font-semibold">

                            ✔ Terima Pembayaran

                        </a>

                        {{-- ================= TOLAK ================= --}}

                        <a href="{{ url('/admin/reservation/'.$reservation->id.'/rejected') }}"
                            onclick="return confirm('Yakin ingin menolak pembayaran ini?')"
                            class="w-full flex items-center justify-center py-3 rounded-xl bg-red-500 hover:bg-red-600 text-white font-semibold">

                            ✖ Tolak Pembayaran

                        </a>

                        @elseif(
                        $payment &&
                        $payment->payment_status == 'dp_paid'
                        )

                        <div class="w-full py-3 rounded-xl bg-blue-100 text-blue-700 text-center font-semibold">

                            DP Telah Disetujui

                        </div>

                        @elseif(
                        $payment &&
                        $payment->payment_status == 'paid'
                        )

                        <div class="w-full py-3 rounded-xl bg-green-100 text-green-700 text-center font-semibold">

                            Pembayaran Sudah Lunas

                        </div>

                        @elseif(
                        $payment &&
                        $payment->payment_status == 'rejected'
                        )

                        <div class="w-full py-3 rounded-xl bg-red-100 text-red-700 text-center font-semibold">

                            Pembayaran Ditolak

                        </div>

                        @elseif(
                        $payment &&
                        $payment->payment_status == 'cancelled'
                        )

                        <div class="w-full py-3 rounded-xl bg-gray-100 text-gray-700 text-center font-semibold">

                            Pembayaran Dibatalkan

                        </div>

                        @else

                        <div class="w-full py-3 rounded-xl bg-yellow-100 text-yellow-700 text-center font-semibold">

                            Menunggu Pembayaran Pelanggan

                        </div>

                        @endif

                        {{-- ================= KEMBALI ================= --}}

                        <a href="{{ route('admin.reservation.index') }}"
                            class="w-full flex items-center justify-center py-3 rounded-xl border border-gray-300 hover:bg-gray-100">

                            Kembali

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection