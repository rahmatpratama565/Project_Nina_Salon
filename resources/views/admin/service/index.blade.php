@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- ================= HEADER ================= -->

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <!-- TITLE -->

        <div>

            <h2 class="text-2xl font-bold text-gray-800">

                Service Management

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                Kelola semua layanan makeup dan beauty

            </p>

        </div>

        <!-- BUTTON -->

        <a href="/admin/service/create" class="inline-flex items-center justify-center gap-2
            bg-gradient-to-r from-pink-500 to-purple-600
            text-white px-5 py-3 rounded-2xl
            shadow-lg shadow-pink-500/20
            hover:scale-[1.02]
            transition-all duration-300">

            <i class="bi bi-plus-lg"></i>

            <span>Tambah Service</span>

        </a>

    </div>

    <!-- ================= CARD ================= -->

    <div class="bg-white/80 backdrop-blur-xl
        rounded-3xl shadow-xl
        border border-white/40 overflow-hidden">

        <!-- TOP -->

        <div class="px-6 py-5 border-b border-gray-100
            flex flex-col md:flex-row md:items-center
            md:justify-between gap-4">

            <div>

                <h3 class="font-semibold text-gray-800">

                    List Service

                </h3>

                <p class="text-sm text-gray-500 mt-1">

                    Total {{ $services->count() }} service tersedia

                </p>

            </div>

            <!-- SEARCH -->

            <div class="relative w-full md:w-72">

                <input type="text" placeholder="Cari service..." class="w-full border border-gray-200
                    rounded-2xl py-2.5 pl-11 pr-4
                    text-sm bg-white/70
                    focus:outline-none
                    focus:ring-2 focus:ring-pink-200">

                <span class="absolute left-4 top-1/2
                    -translate-y-1/2 text-gray-400">

                    <i class="bi bi-search"></i>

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

                            Gambar

                        </th>

                        <th class="px-5 py-4 text-left font-semibold">

                            Nama Service

                        </th>

                        <th class="px-5 py-4 text-left font-semibold">

                            Kategori

                        </th>

                        <th class="px-5 py-4 text-left font-semibold">

                            Harga

                        </th>

                        <th class="px-5 py-4 text-left font-semibold w-52">

                            Action

                        </th>

                    </tr>

                </thead>

                <!-- BODY -->

                <tbody class="divide-y divide-gray-100">

                    @forelse($services as $s)

                    <tr class="hover:bg-gray-50/70
                        transition-all duration-200">

                        <!-- IMAGE -->

                        <td class="px-5 py-4">

                            @if($s->image)

                            <img src="{{ asset('storage/'.$s->image) }}" class="w-16 h-16 object-cover
                                rounded-2xl border border-gray-200
                                shadow-sm">

                            @else

                            <div class="w-16 h-16 rounded-2xl
                                border border-dashed border-gray-300
                                flex items-center justify-center
                                text-gray-400 text-xs bg-gray-50">

                                No Image

                            </div>

                            @endif

                        </td>

                        <!-- NAME -->

                        <td class="px-5 py-4">

                            <div>

                                <h4 class="font-semibold text-gray-800">

                                    {{ $s->name }}

                                </h4>

                                <p class="text-xs text-gray-400 mt-1">

                                    Beauty Service

                                </p>

                            </div>

                        </td>

                        <!-- CATEGORY -->

                        <td class="px-5 py-4">

                            <span class="px-3 py-1 rounded-xl
                                bg-gray-100 text-gray-700
                                text-[11px] font-medium">

                                {{ $s->category->name ?? '-' }}

                            </span>

                        </td>

                        <!-- PRICE -->

                        <td class="px-5 py-4">

                            <span class="font-semibold text-gray-800">

                                Rp {{ number_format($s->price) }}

                            </span>

                        </td>

                        <!-- ACTION -->

                        <td class="px-5 py-4">

                            <div class="flex items-center gap-1.5">

                                <!-- EDIT -->

                                <a href="/admin/service/{{ $s->id }}/edit" class="px-3 py-2
                                    bg-gray-900 text-white
                                    rounded-lg
                                    hover:bg-black
                                    hover:scale-[1.03]
                                    transition-all duration-200
                                    text-xs font-medium shadow-sm">

                                    Edit

                                </a>

                                <!-- DELETE -->

                                <form action="/admin/service/{{ $s->id }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Yakin hapus data ini?')" class="px-3 py-2
                                        bg-red-500 text-white
                                        rounded-lg
                                        hover:bg-red-600
                                        hover:scale-[1.03]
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

                        <td colspan="5" class="py-14 text-center text-gray-400">

                            Belum ada data service

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- ================= MOBILE CARD ================= -->

        <div class="md:hidden p-4 space-y-4">

            @forelse($services as $s)

            <div class="border border-gray-200
                rounded-3xl p-5 shadow-sm
                bg-white/90">

                <!-- TOP -->

                <div class="flex gap-4 mb-5">

                    <!-- IMAGE -->

                    @if($s->image)

                    <img src="{{ asset('storage/'.$s->image) }}" class="w-24 h-24 object-cover
                        rounded-2xl border border-gray-200 shadow-sm">

                    @else

                    <div class="w-24 h-24 rounded-2xl
                        border border-dashed border-gray-300
                        flex items-center justify-center
                        text-gray-400 text-xs bg-gray-50">

                        No Image

                    </div>

                    @endif

                    <!-- INFO -->

                    <div class="flex-1">

                        <h3 class="font-semibold text-gray-800 text-lg">

                            {{ $s->name }}

                        </h3>

                        <p class="text-sm text-gray-500 mt-1">

                            {{ $s->category->name ?? '-' }}

                        </p>

                        <div class="mt-3">

                            <span class="inline-flex px-3 py-1
                                rounded-xl bg-pink-100
                                text-pink-600 text-xs font-semibold">

                                Rp {{ number_format($s->price) }}

                            </span>

                        </div>

                    </div>

                </div>

                <!-- BUTTON -->

                <div class="grid grid-cols-1 gap-2">

                    <!-- EDIT -->

                    <a href="/admin/service/{{ $s->id }}/edit" class="w-full text-center px-4 py-3
                        bg-gray-900 text-white
                        rounded-2xl text-sm font-medium">

                        Edit

                    </a>

                    <!-- DELETE -->

                    <form action="/admin/service/{{ $s->id }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Yakin hapus data ini?')" class="w-full px-4 py-3
                            bg-red-500 text-white
                            rounded-2xl text-sm font-medium">

                            Hapus

                        </button>

                    </form>

                </div>

            </div>

            @empty

            <div class="text-center py-10 text-gray-400">

                Belum ada data service

            </div>

            @endforelse

        </div>

    </div>

</div>

@endsection