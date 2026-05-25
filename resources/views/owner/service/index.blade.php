@extends('layouts.owner')

@section('title','Service')

@section('content')

<div class="space-y-8">

    <!-- ================= HERO ================= -->

    <section class="relative overflow-hidden
        rounded-[34px]
        bg-gradient-to-br
        from-pink-900 via-rose-800 to-fuchsia-900
        p-6 md:p-8
        shadow-[0_20px_60px_rgba(15,23,42,0.25)]">

        <!-- BLUR -->

        <div class="absolute -top-20 -right-10
            w-72 h-72
            bg-pink-500/20
            rounded-full blur-3xl">
        </div>

        <div class="absolute bottom-0 left-0
            w-72 h-72
            bg-fuchsia-500/10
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

                <p class="text-pink-300
                    font-semibold
                    tracking-wide
                    mb-3">

                    SERVICE MANAGEMENT

                </p>

                <h1 class="text-3xl md:text-5xl
                    font-extrabold
                    text-white">

                    💄 Data Service

                </h1>

                <p class="text-pink-100/80
                    mt-4 text-sm md:text-lg
                    leading-relaxed">

                    Kelola layanan premium
                    Nina Beauty Salon
                    dengan tampilan modern dan elegan.

                </p>

            </div>

            <!-- RIGHT -->

            <div class="bg-white/10
                border border-white/10
                backdrop-blur-xl
                rounded-[30px]
                px-7 py-5
                shadow-2xl">

                <p class="text-pink-200
                    text-sm font-medium">

                    Total Service

                </p>

                <h2 class="text-5xl
                    font-extrabold
                    text-white mt-2">

                    {{ $services->count() }}

                </h2>

            </div>

        </div>

    </section>

    <!-- ================= SERVICE GRID ================= -->

    <section class="grid grid-cols-1
        md:grid-cols-2
        2xl:grid-cols-3
        gap-7">

        @forelse($services as $s)

        <!-- CARD -->

        <div class="group relative overflow-hidden
            bg-white/80
            backdrop-blur-xl
            rounded-[32px]
            border border-white/50
            shadow-[0_15px_40px_rgba(15,23,42,.06)]
            hover:shadow-[0_25px_60px_rgba(236,72,153,.15)]
            hover:-translate-y-2
            transition-all duration-500">

            <!-- GLOW -->

            <div class="absolute top-0 right-0
                w-40 h-40
                bg-pink-500/10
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
                        from-pink-500 to-rose-500
                        flex items-center justify-center
                        text-white
                        shadow-xl
                        text-4xl">

                        💄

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

                        {{ $s->name }}

                    </h3>

                    <p class="text-slate-500
                        mt-3 leading-relaxed">

                        Layanan salon premium
                        dengan kualitas terbaik
                        untuk pengalaman elegan.

                    </p>

                </div>

                <!-- PRICE CARD -->

                <div class="mt-7
                    rounded-3xl
                    bg-gradient-to-r
                    from-pink-50 to-rose-50
                    border border-pink-100
                    p-5">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-xs
                                uppercase tracking-wide
                                text-pink-400">

                                Harga Service

                            </p>

                            <h4 class="text-3xl
                                font-extrabold
                                text-pink-600
                                mt-2">

                                Rp {{ number_format($s->price,0,',','.') }}

                            </h4>

                        </div>

                        <div class="w-14 h-14
                            rounded-2xl
                            bg-pink-500
                            text-white
                            flex items-center justify-center
                            text-2xl
                            shadow-lg">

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

                    <!-- BUTTON -->

                    <div class="w-12 h-12
                        rounded-2xl
                        bg-gradient-to-br
                        from-pink-500 to-rose-500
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
                from-pink-500 to-rose-500
                text-white
                flex items-center justify-center
                text-6xl
                shadow-2xl">

                💄

            </div>

            <h3 class="text-3xl
                font-extrabold
                text-slate-800
                mt-8">

                Belum Ada Service

            </h3>

            <p class="text-slate-500
                mt-4
                max-w-lg mx-auto
                leading-relaxed">

                Tambahkan layanan salon
                untuk membuat sistem
                lebih premium dan modern.

            </p>

        </div>

        @endforelse

    </section>

</div>

@endsection