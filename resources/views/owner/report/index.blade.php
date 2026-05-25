@extends('layouts.owner')

@section('title','Laporan Owner')

@section('content')

<div class="space-y-8">

    <!-- ================= HERO ================= -->

    <section class="relative overflow-hidden
        rounded-[34px]
        bg-gradient-to-br
        from-emerald-900 via-green-800 to-teal-900
        p-6 md:p-8
        shadow-[0_20px_60px_rgba(15,23,42,0.25)]">

        <!-- BLUR -->

        <div class="absolute -top-20 -right-10
            w-72 h-72
            bg-emerald-400/20
            rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 left-0
            w-72 h-72
            bg-teal-400/10
            rounded-full blur-3xl">
        </div>

        <!-- CONTENT -->

        <div class="relative z-10
            flex flex-col lg:flex-row
            lg:items-center
            lg:justify-between
            gap-6">

            <!-- LEFT -->

            <div>

                <p class="text-emerald-300
                    font-semibold
                    tracking-wide
                    mb-3">

                    OWNER REPORT

                </p>

                <h1 class="text-3xl md:text-5xl
                    font-extrabold
                    text-white">

                    📈 Laporan Owner

                </h1>

                <p class="text-emerald-100/80
                    mt-4 text-sm md:text-lg
                    leading-relaxed">

                    Pantau reservasi,
                    pendapatan, dan performa
                    salon secara real-time.

                </p>

            </div>

            <!-- RIGHT -->

            <div class="bg-white/10
                border border-white/10
                backdrop-blur-xl
                rounded-[30px]
                px-7 py-5
                shadow-2xl">

                <p class="text-emerald-200
                    text-sm font-medium">

                    Total Pendapatan

                </p>

                <h2 class="text-4xl md:text-5xl
                    font-extrabold
                    text-white mt-2">

                    Rp {{ number_format($total,0,',','.') }}

                </h2>

            </div>

        </div>

    </section>

    <!-- ================= ACTION ================= -->

    <div class="flex flex-col lg:flex-row
        gap-4 lg:items-center
        lg:justify-between">

        <!-- TEXT -->

        <div>

            <h2 class="text-2xl
                font-bold
                text-slate-800">

                Data Reservasi

            </h2>

            <p class="text-slate-500
                mt-2">

                Kelola semua data reservasi salon premium

            </p>

        </div>

        <!-- BUTTON -->

        <a href="/owner/report/pdf" class="inline-flex items-center
            justify-center gap-3
            bg-gradient-to-r
            from-red-500 to-rose-500
            text-white
            px-6 py-4
            rounded-3xl
            shadow-xl
            hover:scale-[1.02]
            transition-all duration-300">

            <span class="text-xl">

                📄

            </span>

            <span class="font-semibold">

                Export PDF

            </span>

        </a>

    </div>

    <!-- ================= FILTER ================= -->

    <section class="bg-white/80
        backdrop-blur-xl
        rounded-[34px]
        border border-white/50
        shadow-[0_15px_40px_rgba(15,23,42,.06)]
        p-5 md:p-7">

        <form method="GET" class="grid grid-cols-1
            md:grid-cols-2
            2xl:grid-cols-4
            gap-5">

            <!-- USER -->

            <div>

                <label class="block text-sm
                    font-semibold
                    text-slate-600 mb-3">

                    Pilih User

                </label>

                <select name="user_id" class="w-full
                    rounded-2xl
                    border border-slate-200
                    bg-white
                    px-4 py-3
                    focus:outline-none
                    focus:ring-2
                    focus:ring-emerald-300">

                    <option value="">
                        Semua User
                    </option>

                    @foreach($users as $u)

                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>

                        {{ $u->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <!-- FROM -->

            <div>

                <label class="block text-sm
                    font-semibold
                    text-slate-600 mb-3">

                    Dari Tanggal

                </label>

                <input type="date" name="from" value="{{ request('from') }}" class="w-full
                    rounded-2xl
                    border border-slate-200
                    bg-white
                    px-4 py-3
                    focus:outline-none
                    focus:ring-2
                    focus:ring-emerald-300">

            </div>

            <!-- TO -->

            <div>

                <label class="block text-sm
                    font-semibold
                    text-slate-600 mb-3">

                    Sampai Tanggal

                </label>

                <input type="date" name="to" value="{{ request('to') }}" class="w-full
                    rounded-2xl
                    border border-slate-200
                    bg-white
                    px-4 py-3
                    focus:outline-none
                    focus:ring-2
                    focus:ring-emerald-300">

            </div>

            <!-- BUTTON -->

            <div class="flex items-end">

                <button class="w-full
                    bg-gradient-to-r
                    from-emerald-500 to-green-500
                    text-white
                    px-5 py-3
                    rounded-2xl
                    font-semibold
                    shadow-lg
                    hover:scale-[1.02]
                    transition-all duration-300">

                    Filter Data

                </button>

            </div>

        </form>

    </section>

    <!-- ================= MOBILE CARD ================= -->

    <div class="grid grid-cols-1 gap-5 lg:hidden">

        @forelse($reservations as $r)

        <div class="bg-white/80
            backdrop-blur-xl
            rounded-[30px]
            border border-white/50
            shadow-[0_15px_40px_rgba(15,23,42,.06)]
            p-5">

            <!-- TOP -->

            <div class="flex items-start justify-between gap-3">

                <div class="flex items-center gap-4">

                    <!-- AVATAR -->

                    <div class="w-14 h-14
                        rounded-3xl
                        bg-gradient-to-br
                        from-emerald-500 to-green-500
                        text-white
                        flex items-center justify-center
                        font-bold text-lg
                        shadow-lg">

                        {{ strtoupper(substr($r->user->name ?? 'U',0,1)) }}

                    </div>

                    <!-- USER -->

                    <div>

                        <h3 class="font-bold
                            text-slate-800">

                            {{ $r->user->name ?? '-' }}

                        </h3>

                        <p class="text-sm
                            text-slate-500">

                            {{ $r->user->email ?? '-' }}

                        </p>

                    </div>

                </div>

                <!-- STATUS -->

                <span class="px-4 py-2
                    rounded-full
                    text-xs font-bold text-white

                    {{ $r->status == 'pending'
                        ? 'bg-yellow-500'
                        : '' }}

                    {{ $r->status == 'approved'
                        ? 'bg-emerald-500'
                        : '' }}

                    {{ $r->status == 'rejected'
                        ? 'bg-red-500'
                        : '' }}
                ">

                    {{ ucfirst($r->status) }}

                </span>

            </div>

            <!-- BODY -->

            <div class="mt-6 space-y-4">

                <div class="flex items-center justify-between">

                    <span class="text-slate-500">

                        Tanggal

                    </span>

                    <span class="font-semibold text-slate-700">

                        {{ $r->reservation_date }}

                    </span>

                </div>

                <div class="flex items-center justify-between">

                    <span class="text-slate-500">

                        Service

                    </span>

                    <span class="font-semibold text-pink-600">

                        {{ $r->service->name }}

                    </span>

                </div>

                <div class="flex items-center justify-between">

                    <span class="text-slate-500">

                        Harga

                    </span>

                    <span class="text-xl
                        font-extrabold
                        text-emerald-600">

                        Rp {{ number_format($r->service->price,0,',','.') }}

                    </span>

                </div>

            </div>

        </div>

        @empty

        <div class="bg-white/80
            backdrop-blur-xl
            rounded-[34px]
            border border-white/50
            shadow-[0_15px_40px_rgba(15,23,42,.06)]
            p-14 text-center">

            <div class="text-7xl">

                📈

            </div>

            <h3 class="text-3xl
                font-extrabold
                text-slate-800
                mt-6">

                Belum Ada Reservasi

            </h3>

            <p class="text-slate-500
                mt-3">

                Data reservasi akan muncul di sini

            </p>

        </div>

        @endforelse

    </div>

    <!-- ================= DESKTOP TABLE ================= -->

    <section class="hidden lg:block
        bg-white/80
        backdrop-blur-xl
        rounded-[34px]
        border border-white/50
        shadow-[0_15px_40px_rgba(15,23,42,.06)]
        overflow-hidden">

        <!-- HEADER -->

        <div class="px-7 py-6
            border-b border-slate-100">

            <h3 class="font-bold
                text-slate-800
                text-xl">

                Data Reservasi

            </h3>

            <p class="text-slate-500
                mt-1">

                Total {{ $reservations->count() }} reservasi

            </p>

        </div>

        <!-- TABLE -->

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-slate-50
                    text-slate-600">

                    <tr>

                        <th class="p-5 text-left">
                            Tanggal
                        </th>

                        <th class="p-5 text-left">
                            Pelanggan
                        </th>

                        <th class="p-5 text-left">
                            Email
                        </th>

                        <th class="p-5 text-left">
                            Service
                        </th>

                        <th class="p-5 text-left">
                            Harga
                        </th>

                        <th class="p-5 text-left">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    @foreach($reservations as $r)

                    <tr class="hover:bg-slate-50/80
                        transition-all duration-300">

                        <td class="p-5">

                            {{ $r->reservation_date }}

                        </td>

                        <td class="p-5
                            font-bold
                            text-slate-800">

                            {{ $r->user->name ?? '-' }}

                        </td>

                        <td class="p-5
                            text-slate-500">

                            {{ $r->user->email ?? '-' }}

                        </td>

                        <td class="p-5">

                            {{ $r->service->name }}

                        </td>

                        <td class="p-5
                            font-extrabold
                            text-emerald-600">

                            Rp {{ number_format($r->service->price,0,',','.') }}

                        </td>

                        <td class="p-5">

                            <span class="px-4 py-2
                                rounded-full
                                text-xs font-bold text-white

                                {{ $r->status == 'pending'
                                    ? 'bg-yellow-500'
                                    : '' }}

                                {{ $r->status == 'approved'
                                    ? 'bg-emerald-500'
                                    : '' }}

                                {{ $r->status == 'rejected'
                                    ? 'bg-red-500'
                                    : '' }}
                            ">

                                {{ ucfirst($r->status) }}

                            </span>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection