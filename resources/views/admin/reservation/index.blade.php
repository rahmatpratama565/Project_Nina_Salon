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

                                {{ $r->status == 'pending'
                                    ? 'bg-yellow-500'
                                    : '' }}

                                {{ $r->status == 'approved'
                                    ? 'bg-green-500'
                                    : '' }}

                                {{ $r->status == 'rejected'
                                    ? 'bg-red-500'
                                    : '' }}">

                                {{ ucfirst($r->status) }}

                            </span>

                        </td>

                        <!-- ACTION -->

                        <td class="px-5 py-4">

                            <div class="flex items-center gap-1.5">

                                <!-- APPROVE -->

                                <a href="/admin/reservation/{{ $r->id }}/approved" class="px-3 py-2
                                    bg-green-500/90 text-white
                                    rounded-lg
                                    hover:scale-[1.03]
                                    hover:bg-green-600
                                    transition-all duration-200
                                    text-xs font-medium shadow-sm">

                                    Approve

                                </a>

                                <!-- REJECT -->

                                <a href="/admin/reservation/{{ $r->id }}/rejected" class="px-3 py-2
                                    bg-red-500/90 text-white
                                    rounded-lg
                                    hover:scale-[1.03]
                                    hover:bg-red-600
                                    transition-all duration-200
                                    text-xs font-medium shadow-sm">

                                    Reject

                                </a>

                                <!-- DELETE -->

                                <form action="/admin/reservation/{{ $r->id }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Yakin ingin menghapus reservasi ini?')" class="px-3 py-2
                                        bg-gray-900 text-white
                                        rounded-lg
                                        hover:scale-[1.03]
                                        hover:bg-black
                                        transition-all duration-200
                                        text-xs font-medium shadow-sm">

                                        Hapus

                                    </button>

                                </form>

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

        <div class="md:hidden p-4 space-y-4">

            @forelse($reservations as $r)

            <div class="border border-gray-200
                rounded-3xl p-5 shadow-sm">

                <!-- TOP -->

                <div class="flex items-center gap-3 mb-4">

                    <!-- AVATAR -->

                    <div class="w-12 h-12 rounded-2xl
                        bg-gradient-to-br
                        from-pink-500 to-purple-600
                        text-white flex items-center
                        justify-center font-semibold">

                        {{ strtoupper(substr($r->user->name,0,1)) }}

                    </div>

                    <!-- USER -->

                    <div>

                        <h3 class="font-semibold text-gray-800">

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

                            Jam

                        </span>

                        <span class="font-medium">

                            {{ $r->reservation_time ?? '-' }}

                        </span>

                    </div>

                    <div class="flex justify-between items-center">

                        <span class="text-gray-500">

                            Status

                        </span>

                        <span class="px-3 py-1 rounded-xl
                            text-[11px] font-semibold text-white

                            {{ $r->status == 'pending'
                                ? 'bg-yellow-500'
                                : '' }}

                            {{ $r->status == 'approved'
                                ? 'bg-green-500'
                                : '' }}

                            {{ $r->status == 'rejected'
                                ? 'bg-red-500'
                                : '' }}">

                            {{ ucfirst($r->status) }}

                        </span>

                    </div>

                </div>

                <!-- BUTTON -->

                <div class="grid grid-cols-1 gap-2 mt-5">

                    <!-- APPROVE -->

                    <a href="/admin/reservation/{{ $r->id }}/approved" class="w-full text-center px-4 py-3
                        bg-green-500 text-white
                        rounded-2xl text-sm font-medium">

                        Approve

                    </a>

                    <!-- REJECT -->

                    <a href="/admin/reservation/{{ $r->id }}/rejected" class="w-full text-center px-4 py-3
                        bg-red-500 text-white
                        rounded-2xl text-sm font-medium">

                        Reject

                    </a>

                    <!-- DELETE -->

                    <form action="/admin/reservation/{{ $r->id }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Yakin ingin menghapus reservasi ini?')" class="w-full px-4 py-3
                            bg-gray-900 text-white
                            rounded-2xl text-sm font-medium">

                            Hapus

                        </button>

                    </form>

                </div>

            </div>

            @empty

            <div class="text-center py-10 text-gray-400">

                Belum ada reservasi

            </div>

            @endforelse

        </div>

    </div>

</div>

@endsection