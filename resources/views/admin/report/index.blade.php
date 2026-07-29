@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- ================= HEADER ================= -->

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <!-- TITLE -->

        <div>

            <h2 class="text-2xl font-semibold text-gray-800">

                Laporan Reservasi

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                Filter dan lihat data pendapatan reservasi

            </p>

        </div>

        <!-- PDF BUTTON -->

        <div>

            <a href="/admin/report/pdf?from={{ request('from') }}&to={{ request('to') }}&status={{ request('status') }}"
                class="inline-flex items-center justify-center gap-2
                bg-red-500 text-white
                px-5 py-3 rounded-2xl
                hover:bg-red-600 transition shadow-sm w-full md:w-auto">

                <span>📄</span>

                <span>Cetak PDF</span>

            </a>

        </div>

    </div>

    <!-- ================= FILTER ================= -->

    <div class="bg-white p-5 rounded-3xl shadow border">

        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <!-- DARI -->

            <div>

                <label class="text-sm text-gray-600 font-medium">

                    Dari

                </label>

                <input type="date" name="from" value="{{ request('from') }}"
                    class="w-full border rounded-2xl px-4 py-3 mt-1">

            </div>

            <!-- SAMPAI -->

            <div>

                <label class="text-sm text-gray-600 font-medium">

                    Sampai

                </label>

                <input type="date" name="to" value="{{ request('to') }}"
                    class="w-full border rounded-2xl px-4 py-3 mt-1">

            </div>

            <!-- STATUS -->

            <div>

                <label class="text-sm text-gray-600 font-medium">

                    Status

                </label>

                <select name="status" class="w-full border rounded-2xl px-4 py-3 mt-1">

                    <option value="">

                        Semua

                    </option>

                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>

                        Pending

                    </option>

                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>

                        Approved

                    </option>

                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>

                        Rejected

                    </option>

                </select>

            </div>

            <!-- BUTTON -->

            <div class="flex items-end">

                <button class="w-full bg-gray-900 text-white
                    px-5 py-3 rounded-2xl
                    hover:bg-black transition">

                    Filter

                </button>

            </div>

        </form>

    </div>

    <!-- ================= TOTAL ================= -->

    <div class="bg-gray-900 text-white
        p-6 rounded-3xl shadow">

        <div class="flex items-center justify-between">

            <div>

                <h3 class="text-sm text-gray-300">

                    Total Pendapatan

                </h3>

                <p class="text-2xl md:text-3xl font-bold mt-2 break-all">

                    Rp {{ number_format($total,0,',','.') }}

                </p>

            </div>

            <!-- ICON -->

            <div class="hidden md:flex
                w-16 h-16 rounded-full
                bg-white/10
                items-center justify-center
                text-2xl">

                💰

            </div>

        </div>

    </div>

    <!-- ================= TABLE CARD ================= -->

    <div class="bg-white rounded-3xl shadow border overflow-hidden">

        <!-- TOP -->

        <div class="px-6 py-5 border-b">

            <h3 class="font-semibold text-gray-800">

                Data Reservasi

            </h3>

            <p class="text-sm text-gray-500 mt-1">

                Total {{ $reservations->count() }} data

            </p>

        </div>

        <!-- ================= DESKTOP TABLE ================= -->

        <div class="hidden md:block overflow-x-auto">

            <table class="w-full text-sm">

                <!-- HEAD -->

                <thead class="bg-gray-100 text-gray-600">

                    <tr>

                        <th class="p-4 text-left font-semibold">

                            Tanggal

                        </th>

                        <th class="p-4 text-left font-semibold">

                            Pelanggan

                        </th>

                        <th class="p-4 text-left font-semibold">

                            No Telepon

                        </th>

                        <th class="p-4 text-left font-semibold">

                            Service

                        </th>

                        <th class="p-4 text-left font-semibold">

                            Harga

                        </th>

                        <th class="p-4 text-left font-semibold">

                            Status

                        </th>

                    </tr>

                </thead>

                <!-- BODY -->

                <tbody class="divide-y">

                    @forelse($reservations as $r)

                    <tr class="hover:bg-gray-50 transition">

                        <!-- DATE -->

                        <td class="p-4 text-gray-600">

                            {{ $r->reservation_date }}

                        </td>

                        <!-- CUSTOMER -->

                        <td class="p-4">

                            <div class="flex items-center gap-3">

                                <!-- AVATAR -->

                                <div class="w-10 h-10 rounded-full
                                    bg-gray-900 text-white
                                    flex items-center justify-center
                                    text-sm font-semibold">

                                    {{ strtoupper(substr($r->user->name,0,1)) }}

                                </div>

                                <!-- NAME -->

                                <div>

                                    <p class="font-medium text-gray-800">

                                        {{ $r->user->name }}

                                    </p>

                                </div>

                            </div>

                        </td>

                        <!-- PHONE -->

                        <td class="p-4 text-gray-600">

                            {{ $r->user->phone ?? '-' }}

                        </td>

                        <!-- SERVICE -->

                        <td class="p-4 font-medium text-gray-800">

                            {{ $r->service->name }}

                        </td>

                        <!-- PRICE -->

                        <td class="p-4 font-semibold text-gray-700">

                            Rp {{ number_format($r->service->price,0,',','.') }}

                        </td>

                        <!-- STATUS -->

                        <td class="p-4">

                            <span class="px-3 py-1 rounded-full
    text-xs font-medium text-white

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

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="p-10 text-center text-gray-400">

                            Tidak ada data

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- ================= MOBILE CARD ================= -->

        <div class="md:hidden p-4 space-y-4">

            @forelse($reservations as $r)

            <div class="border border-gray-200 rounded-3xl p-5 shadow-sm">

                <!-- TOP -->

                <div class="flex items-center gap-4 mb-5">

                    <!-- AVATAR -->

                    <div class="w-14 h-14 rounded-full
                        bg-gray-900 text-white
                        flex items-center justify-center
                        font-semibold text-lg">

                        {{ strtoupper(substr($r->user->name,0,1)) }}

                    </div>

                    <!-- INFO -->

                    <div>

                        <h3 class="font-semibold text-gray-800 text-lg">

                            {{ $r->user->name }}

                        </h3>

                        <p class="text-sm text-gray-500">

                            {{ $r->service->name }}

                        </p>

                    </div>

                </div>

                <!-- DETAIL -->

                <div class="space-y-3 text-sm">

                    <div class="flex justify-between">

                        <span class="text-gray-500">

                            Tanggal

                        </span>

                        <span class="font-medium">

                            {{ $r->reservation_date }}

                        </span>

                    </div>

                    <div class="flex justify-between">

                        <span class="text-gray-500">

                            Telepon

                        </span>

                        <span class="font-medium">

                            {{ $r->user->phone ?? '-' }}

                        </span>

                    </div>

                    <div class="flex justify-between">

                        <span class="text-gray-500">

                            Harga

                        </span>

                        <span class="font-semibold">

                            Rp {{ number_format($r->service->price,0,',','.') }}

                        </span>

                    </div>

                    <div class="flex justify-between items-center">

                        <span class="text-gray-500">

                            Status

                        </span>

                        <span class="px-3 py-1 rounded-full
    text-xs font-medium text-white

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

                    </div>

                </div>

            </div>

            @empty

            <div class="text-center py-10 text-gray-400">

                Tidak ada data

            </div>

            @endforelse

        </div>

    </div>

</div>

@endsection