@extends('layouts.owner')

@section('title','Category')

@section('content')

<div class="space-y-8">

    <!-- ================= HERO ================= -->

    <section class="relative overflow-hidden
        rounded-[34px]
        bg-gradient-to-br
        from-slate-900 via-slate-800 to-indigo-900
        p-6 md:p-8
        shadow-[0_20px_60px_rgba(15,23,42,0.25)]">

        <!-- BLUR -->

        <div class="absolute -top-20 -right-10
            w-72 h-72
            bg-blue-500/20
            rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 left-0
            w-72 h-72
            bg-indigo-500/10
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

                <p class="text-blue-300
                    font-semibold
                    tracking-wide
                    mb-3">

                    CATEGORY MANAGEMENT

                </p>

                <h1 class="text-3xl md:text-5xl
                    font-extrabold
                    text-white">

                    📂 Data Category

                </h1>

                <p class="text-slate-300
                    mt-4 text-sm md:text-lg
                    leading-relaxed">

                    Kelola kategori layanan
                    Nina Beauty Salon
                    dengan tampilan premium modern.

                </p>

            </div>

            <!-- RIGHT -->

            <div class="bg-white/10
                border border-white/10
                backdrop-blur-xl
                rounded-[30px]
                px-7 py-5
                shadow-2xl">

                <p class="text-blue-200
                    text-sm font-medium">

                    Total Category

                </p>

                <h2 class="text-5xl
                    font-extrabold
                    text-white mt-2">

                    {{ $categories->count() }}

                </h2>

            </div>

        </div>

    </section>

    <!-- ================= CATEGORY GRID ================= -->

    <section class="grid grid-cols-1
        md:grid-cols-2
        2xl:grid-cols-3
        gap-7">

        @forelse($categories as $c)

        <!-- CARD -->

        <div class="group relative overflow-hidden
            bg-white/80
            backdrop-blur-xl
            rounded-[32px]
            border border-white/50
            shadow-[0_15px_40px_rgba(15,23,42,.06)]
            hover:shadow-[0_25px_60px_rgba(59,130,246,.15)]
            hover:-translate-y-2
            transition-all duration-500">

            <!-- GLOW -->

            <div class="absolute top-0 right-0
                w-40 h-40
                bg-blue-500/10
                rounded-full blur-3xl
                opacity-0
                group-hover:opacity-100
                transition-all duration-500">
            </div>

            <!-- CONTENT -->

            <div class="relative z-10 p-7">

                <!-- TOP -->

                <div class="flex items-start justify-between">

                    <!-- ICON -->

                    <div class="w-20 h-20
                        rounded-[28px]
                        bg-gradient-to-br
                        from-blue-500 to-indigo-600
                        flex items-center justify-center
                        text-white
                        shadow-xl
                        text-4xl">

                        📂

                    </div>

                    <!-- BADGE -->

                    <div class="px-4 py-2
                        rounded-full
                        bg-emerald-100
                        text-emerald-600
                        text-xs font-bold
                        shadow-sm">

                        ACTIVE

                    </div>

                </div>

                <!-- TITLE -->

                <div class="mt-6">

                    <h3 class="text-2xl
                        font-extrabold
                        text-slate-800
                        leading-tight">

                        {{ $c->name }}

                    </h3>

                    <p class="text-slate-500
                        mt-3 leading-relaxed">

                        Kategori layanan premium
                        untuk pengalaman salon
                        modern dan elegan.

                    </p>

                </div>

                <!-- INFO BOX -->

                <div class="mt-7
                    rounded-3xl
                    bg-slate-50/80
                    border border-slate-100
                    p-5">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-xs
                                uppercase tracking-wide
                                text-slate-400">

                                Status

                            </p>

                            <h4 class="font-bold
                                text-slate-700
                                mt-1">

                                Available

                            </h4>

                        </div>

                        <div class="w-12 h-12
                            rounded-2xl
                            bg-emerald-100
                            text-emerald-600
                            flex items-center justify-center
                            text-xl">

                            ✨

                        </div>

                    </div>

                </div>

                <!-- FOOTER -->

                <div class="mt-7
                    pt-5
                    border-t border-slate-100
                    flex items-center justify-between">

                    <div>

                        <p class="text-xs
                            uppercase tracking-wide
                            text-slate-400">

                            Nina Beauty Salon

                        </p>

                        <p class="text-sm
                            font-semibold
                            text-slate-700
                            mt-1">

                            Premium Service

                        </p>

                    </div>

                    <!-- FLOATING BUTTON -->

                    <div class="w-12 h-12
                        rounded-2xl
                        bg-gradient-to-br
                        from-blue-500 to-indigo-600
                        text-white
                        flex items-center justify-center
                        shadow-lg
                        group-hover:scale-110
                        transition-all duration-300">

                        →

                    </div>

                </div>

            </div>

        </div>

        @empty

        <!-- EMPTY -->

        <div class="col-span-full
            bg-white/80
            backdrop-blur-xl
            rounded-[34px]
            border border-white/50
            shadow-[0_15px_40px_rgba(15,23,42,.06)]
            p-14 text-center">

            <div class="w-28 h-28
                mx-auto
                rounded-[32px]
                bg-gradient-to-br
                from-blue-500 to-indigo-600
                text-white
                flex items-center justify-center
                text-6xl
                shadow-2xl">

                📂

            </div>

            <h3 class="text-3xl
                font-extrabold
                text-slate-800
                mt-8">

                Belum Ada Category

            </h3>

            <p class="text-slate-500
                mt-4
                max-w-lg mx-auto
                leading-relaxed">

                Tambahkan kategori layanan
                untuk membuat sistem salon
                lebih modern dan terstruktur.

            </p>

        </div>

        @endforelse

    </section>

</div>

@endsection