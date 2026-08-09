@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- ================= HEADER ================= -->

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <div>

            <h2 class="text-2xl font-semibold text-gray-800">

                Data Reservasi

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                Kelola semua reservasi pelanggan

            </p>

        </div>

    </div>

    <!-- ================= SUCCESS ALERT ================= -->

    @if(session('success'))

    <div class="mb-5 px-5 py-4 rounded-2xl
        bg-green-100 text-green-700
        border border-green-200 shadow-sm">

        <div class="flex items-center gap-2">

            <span>✅</span>

            <span>{{ session('success') }}</span>

        </div>

    </div>

    @endif

    <form method="GET" class="flex flex-wrap gap-2">

        <select name="period" onchange="this.form.submit()"
            class="border border-gray-200 rounded-2xl px-4 py-2 text-sm">

            <option value="today" {{ $period == 'today' ? 'selected' : '' }}>

                Hari Ini

            </option>

            <option value="this_week" {{ $period == 'this_week' ? 'selected' : '' }}>

                Minggu Ini

            </option>

            <option value="this_month" {{ $period == 'this_month' ? 'selected' : '' }}>

                Bulan Ini

            </option>

            <option value="next_month" {{ $period == 'next_month' ? 'selected' : '' }}>

                Bulan Depan

            </option>

            <option value="next_year" {{ $period == 'next_year' ? 'selected' : '' }}>

                Tahun Depan

            </option>

            <option value="all" {{ $period == 'all' ? 'selected' : '' }}>

                Semua Reservasi

            </option>

        </select>

    </form>

    <!-- ================= CARD ================= -->

    <div class="bg-white rounded-3xl
        shadow-xl border border-gray-200
        overflow-hidden">

        <!-- TOP -->

        <div class="px-6 py-5 border-b border-gray-100
            flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <h3 class="font-semibold text-gray-800">

                    List Reservasi

                </h3>

                <p class="text-sm text-gray-500 mt-1">

                    Total {{ $reservations->count() }} reservasi

                </p>

            </div>

            <!-- SEARCH -->

            <div class="relative w-full md:w-72">

                <input type="text" placeholder="Cari reservasi..." class="w-full border border-gray-200
                    rounded-2xl py-2.5 pl-11 pr-4
                    text-sm focus:outline-none
                    focus:ring-2 focus:ring-pink-200">

                <span class="absolute left-4 top-1/2
                    -translate-y-1/2 text-gray-400">

                    🔍

                </span>

            </div>

        </div>

        <!-- ================= DESKTOP TABLE ================= -->

        <div class="hidden md:block overflow-x-auto">

            <table class="w-full text-[13px]">

                <!-- HEAD -->

                <thead class="bg-gray-50 text-gray-500">

                    <tr>

                        <th class="px-5 py-4 text-left font-semibold">

                            User

                        </th>

                        <th class="px-5 py-4 text-left font-semibold">

                            Service

                        </th>

                        <th class="px-5 py-4 text-left font-semibold">

                            Tanggal

                        </th>

                        <th class="px-5 py-4 text-left font-semibold">

                            Jam

                        </th>

                        <th class="px-5 py-4 text-left font-semibold">

                            Status

                        </th>

                        <th class="px-5 py-4 text-left font-semibold">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <!-- BODY -->

                <tbody class="divide-y divide-gray-100">

                    @forelse($reservations as $r)

                    <tr class="hover:bg-gray-50/80
                        transition-all duration-200">

                        <!-- USER -->

                        <td class="px-5 py-4">

                            <div class="flex items-center gap-3">

                                <!-- AVATAR -->

                                <div class="w-10 h-10 rounded-2xl
                                    bg-gradient-to-br
                                    from-pink-500 to-purple-600
                                    text-white flex items-center
                                    justify-center text-sm
                                    font-semibold shadow-sm">

                                    {{ strtoupper(substr($r->user->name,0,1)) }}

                                </div>

                                <!-- NAME -->

                                <div>

                                    <p class="font-semibold text-gray-800">

                                        {{ $r->user->name }}

                                    </p>

                                </div>

                            </div>

                        </td>

                        <!-- SERVICE -->

                        <td class="px-5 py-4 text-gray-600">

                            {{ $r->service->name }}

                        </td>

                        <!-- DATE -->

                        <td class="px-5 py-4 text-gray-600">

                            {{ $r->reservation_date }}

                        </td>

                        <!-- TIME -->

                        <td class="px-5 py-4 text-gray-600">

                            {{ $r->reservation_time ?? '-' }}

                        </td>

                        <!-- STATUS -->

                        <td class="px-5 py-4">

                            <span class="px-3 py-1 rounded-xl
        text-[11px] font-semibold text-white

        {{ $r->status == 'pending' ? 'bg-yellow-500' : '' }}
        {{ $r->status == 'approved' ? 'bg-green-500' : '' }}
        {{ $r->status == 'rejected' ? 'bg-red-500' : '' }}">

                                @if($r->status == 'pending')
                                Menunggu
                                @elseif($r->status == 'approved')
                                Disetujui
                                @elseif($r->status == 'rejected')
                                Ditolak
                                @else
                                {{ ucfirst($r->status) }}
                                @endif

                            </span>

                        </td>

                        <!-- ACTION -->

                        <td class="px-5 py-4">

                            @php
                            $payment = $r->payments->sortByDesc('id')->first();
                            @endphp

                            <div class="flex items-center gap-1.5">

                                @if($r->status == 'pending')

                                {{-- ================= MENUNGGU KONFIRMASI ADMIN ================= --}}
                                @if($payment && $payment->payment_status == 'waiting_confirmation')

                                <!-- <a href="/admin/reservation/{{ $r->id }}/approved"
                                    onclick="return confirm('Apakah Anda yakin ingin menyetujui pembayaran ini?')"
                                    class="px-3 py-2 bg-green-500 text-white rounded-lg">

                                    Terima

                                </a> -->

                                <!-- <a href="/admin/reservation/{{ $r->id }}/rejected"
                                    onclick="return confirm('Apakah Anda yakin ingin menolak pembayaran ini?')"
                                    class="px-3 py-2 bg-red-500 text-white rounded-lg">

                                    Tolak

                                </a> -->

                                {{-- ================= BELUM MEMILIH PEMBAYARAN ================= --}}
                                @elseif(!$payment)

                                <!-- <span class="px-3 py-2 bg-gray-100 text-gray-600 rounded-lg text-sm">

                                    Belum Memilih Pembayaran

                                </span> -->

                                {{-- ================= BELUM BAYAR ================= --}}
                                @elseif($payment->payment_status == 'pending')

                                <!-- <span class="px-3 py-2 bg-yellow-100 text-yellow-700 rounded-lg text-sm">

                                    Menunggu Pembayaran

                                </span> -->

                                {{-- ================= DP SUDAH DISETUJUI ================= --}}
                                @elseif($payment->payment_status == 'dp_paid')

                                <!-- <span class="px-3 py-2 bg-blue-100 text-blue-700 rounded-lg text-sm">

                                    DP Disetujui

                                </span> -->

                                {{-- ================= SUDAH LUNAS ================= --}}
                                @elseif($payment->payment_status == 'paid')

                                <!-- <span class="px-3 py-2 bg-green-100 text-green-700 rounded-lg text-sm">

                                    Sudah Lunas

                                </span> -->

                                {{-- ================= PEMBAYARAN DITOLAK ================= --}}
                                @elseif($payment->payment_status == 'rejected')

                                <!-- <span class="px-3 py-2 bg-red-100 text-red-700 rounded-lg text-sm">

                                    Pembayaran Ditolak

                                </span> -->

                                @endif

                                {{-- ================= DETAIL ================= --}}
                                <a href="{{ route('admin.reservation.show', $r->id) }}"
                                    class="px-3 py-2 bg-blue-500 text-white rounded-lg">

                                    Detail

                                </a>

                                {{-- ================= HAPUS ================= --}}
                                <form action="/admin/reservation/{{ $r->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus reservasi ini?')"
                                        class="px-3 py-2 bg-gray-900 text-white rounded-lg">

                                        Hapus

                                    </button>

                                </form>

                                @elseif($r->status == 'rejected')

                                {{-- ================= DETAIL ================= --}}
                                <a href="{{ route('admin.reservation.show', $r->id) }}"
                                    class="px-3 py-2 bg-blue-500 text-white rounded-lg">

                                    Detail

                                </a>

                                {{-- ================= HAPUS ================= --}}
                                <form action="/admin/reservation/{{ $r->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus reservasi ini?')"
                                        class="px-3 py-2 bg-gray-900 text-white rounded-lg">

                                        Hapus

                                    </button>

                                </form>

                                @elseif($r->status == 'approved')

                                <!-- <span class="text-green-600 font-semibold text-sm">

                                    ✓ Reservasi telah disetujui

                                </span> -->

                                {{-- ================= DETAIL ================= --}}
                                <a href="{{ route('admin.reservation.show', $r->id) }}"
                                    class="px-3 py-2 bg-blue-500 text-white rounded-lg">

                                    Detail

                                </a>

                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="py-14 text-center text-gray-400">

                            Belum ada reservasi

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- ================= MOBILE CARD ================= -->

        <div class="md:hidden p-4 space-y-5">

            @forelse($reservations as $r)

            <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">

                <!-- HEADER -->

                <div class="p-5">

                    <div class="flex items-center gap-3">

                        <div class="w-12 h-12 rounded-2xl
                    bg-gradient-to-br from-pink-500 to-purple-600
                    flex items-center justify-center
                    text-white font-semibold shadow">

                            {{ strtoupper(substr($r->user->name,0,1)) }}

                        </div>

                        <div class="flex-1">

                            <h3 class="font-semibold text-gray-800">

                                {{ $r->user->name }}

                            </h3>

                            <p class="text-sm text-gray-500">

                                {{ $r->service->name }}

                            </p>

                        </div>

                    </div>

                    <!-- DETAIL -->

                    <div class="mt-5 space-y-4">

                        <div class="flex justify-between items-center">

                            <span class="text-gray-500">

                                Tanggal

                            </span>

                            <span class="font-medium text-gray-800">

                                {{ $r->reservation_date }}

                            </span>

                        </div>

                        <div class="flex justify-between items-center">

                            <span class="text-gray-500">

                                Jam

                            </span>

                            <span class="font-medium text-gray-800">

                                {{ $r->reservation_time ?? '-' }}

                            </span>

                        </div>

                        <div class="flex justify-between items-center">

                            <span class="text-gray-500">

                                Status

                            </span>

                            <span class="px-3 py-1 rounded-full
                        text-xs font-semibold text-white

                        {{ $r->status == 'pending' ? 'bg-yellow-500' : '' }}
                        {{ $r->status == 'approved' ? 'bg-green-500' : '' }}
                        {{ $r->status == 'rejected' ? 'bg-red-500' : '' }}">

                                @if($r->status == 'pending')

                                Menunggu

                                @elseif($r->status == 'approved')

                                Disetujui

                                @elseif($r->status == 'rejected')

                                Ditolak

                                @endif

                            </span>

                        </div>

                    </div>

                </div>

                <!-- BUTTON -->

                <div class="border-t border-gray-100 p-5">

                    <div class="grid gap-3">

                        <!-- @if($r->status == 'pending')

                        <a href="/admin/reservation/{{ $r->id }}/approved"
                            onclick="return confirm('Apakah Anda yakin ingin menyetujui reservasi ini?')" class="w-full py-3 rounded-2xl
                        bg-green-500 hover:bg-green-600
                        text-white text-center font-medium
                        transition">

                            ✅ Setujui

                        </a> -->

                        <!-- <a href="/admin/reservation/{{ $r->id }}/rejected"
                            onclick="return confirm('Apakah Anda yakin ingin menolak reservasi ini?')" class="w-full py-3 rounded-2xl
                        bg-red-500 hover:bg-red-600
                        text-white text-center font-medium
                        transition">

                            ❌ Tolak

                        </a> -->

                        <a href="{{ route('admin.reservation.show', $r->id) }}"
                            class="px-3 py-2 bg-blue-500 text-white rounded-lg text-center">

                            Detail

                        </a>

                        @endif

                        @if($r->status != 'approved')

                        <form action="/admin/reservation/{{ $r->id }}" method="POST">

                            @csrf
                            @method('DELETE')

                            <button type="submit" onclick="return confirm('Yakin ingin menghapus reservasi ini?')"
                                class="w-full py-3 rounded-2xl
                            bg-gray-900 hover:bg-black
                            text-white font-medium
                            transition">

                                Hapus

                            </button>

                        </form>

                        @endif

                    </div>

                </div>

            </div>

            @empty

            <div class="bg-white rounded-3xl border border-gray-200 p-8 text-center">

                <div class="text-5xl mb-3">

                    📅

                </div>

                <h3 class="font-semibold text-gray-700">

                    Belum ada reservasi

                </h3>

                <p class="text-sm text-gray-500 mt-1">

                    Reservasi pelanggan akan muncul di sini.

                </p>

            </div>

            @endforelse

        </div>
    </div>

</div>

@endsection