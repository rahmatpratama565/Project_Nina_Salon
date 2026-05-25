@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- ================= HEADER ================= -->

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <!-- TITLE -->

        <div>

            <h2 class="text-2xl font-bold text-gray-800">

                Role Management

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                Kelola role dan permission pengguna sistem

            </p>

        </div>

        <!-- BUTTON -->

        <a href="/admin/role/create" class="inline-flex items-center justify-center gap-2
            bg-gradient-to-r from-pink-500 to-purple-600
            text-white px-5 py-3 rounded-2xl
            shadow-lg shadow-pink-500/20
            hover:scale-[1.02]
            transition-all duration-300">

            <i class="bi bi-plus-lg"></i>

            <span>Tambah Role</span>

        </a>

    </div>

    <!-- ================= ALERT ================= -->

    @if(session('success'))

    <div class="mb-5 px-5 py-4 rounded-2xl
        bg-green-100 border border-green-200
        text-green-700 shadow-sm">

        <div class="flex items-center gap-2">

            <i class="bi bi-check-circle-fill"></i>

            <span>{{ session('success') }}</span>

        </div>

    </div>

    @endif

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

                    List Role

                </h3>

                <p class="text-sm text-gray-500 mt-1">

                    Total {{ $roles->count() }} role tersedia

                </p>

            </div>

            <!-- SEARCH -->

            <div class="relative w-full md:w-72">

                <input type="text" placeholder="Cari role..." class="w-full border border-gray-200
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

                            Role

                        </th>

                        <th class="px-5 py-4 text-left font-semibold">

                            Permission

                        </th>

                        <th class="px-5 py-4 text-left font-semibold w-52">

                            Action

                        </th>

                    </tr>

                </thead>

                <!-- BODY -->

                <tbody class="divide-y divide-gray-100">

                    @forelse($roles as $r)

                    <tr class="hover:bg-gray-50/70
                        transition-all duration-200 align-top">

                        <!-- ROLE -->

                        <td class="px-5 py-4">

                            <div class="flex items-center gap-3">

                                <!-- ICON -->

                                <div class="w-11 h-11 rounded-2xl
                                    bg-gradient-to-br
                                    from-pink-500 to-purple-600
                                    flex items-center justify-center
                                    text-white shadow-md">

                                    <i class="bi bi-shield-lock-fill"></i>

                                </div>

                                <!-- TEXT -->

                                <div>

                                    <h4 class="font-semibold text-gray-800">

                                        {{ $r->name }}

                                    </h4>

                                    <p class="text-xs text-gray-400 mt-1">

                                        User Role

                                    </p>

                                </div>

                            </div>

                        </td>

                        <!-- PERMISSION -->

                        <td class="px-5 py-4">

                            @if($r->permissions->count())

                            <div class="flex flex-wrap gap-1.5">

                                @foreach($r->permissions as $p)

                                <span class="text-[11px]
                                    bg-gray-900 text-white
                                    px-3 py-1 rounded-xl
                                    shadow-sm">

                                    {{ $p->name }}

                                </span>

                                @endforeach

                            </div>

                            @else

                            <span class="text-gray-400 text-sm">

                                Tidak ada permission

                            </span>

                            @endif

                        </td>

                        <!-- ACTION -->

                        <td class="px-5 py-4">

                            <div class="flex items-center gap-1.5">

                                <!-- EDIT -->

                                <a href="/admin/role/{{ $r->id }}/edit" class="px-3 py-2
                                    bg-gray-900 text-white
                                    rounded-lg
                                    hover:bg-black
                                    hover:scale-[1.03]
                                    transition-all duration-200
                                    text-xs font-medium shadow-sm">

                                    Edit

                                </a>

                                <!-- DELETE -->

                                <form action="/admin/role/{{ $r->id }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Yakin hapus role ini?')" class="px-3 py-2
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

                        <td colspan="3" class="py-14 text-center text-gray-400">

                            Belum ada role

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- ================= MOBILE CARD ================= -->

        <div class="md:hidden p-4 space-y-4">

            @forelse($roles as $r)

            <div class="border border-gray-200
                rounded-3xl p-5 shadow-sm
                bg-white/90">

                <!-- TOP -->

                <div class="flex items-center gap-3 mb-5">

                    <!-- ICON -->

                    <div class="w-12 h-12 rounded-2xl
                        bg-gradient-to-br
                        from-pink-500 to-purple-600
                        flex items-center justify-center
                        text-white shadow-md">

                        <i class="bi bi-shield-lock-fill"></i>

                    </div>

                    <!-- TEXT -->

                    <div>

                        <h3 class="font-semibold text-gray-800">

                            {{ $r->name }}

                        </h3>

                        <p class="text-sm text-gray-500">

                            User Role

                        </p>

                    </div>

                </div>

                <!-- PERMISSION -->

                <div class="mb-5">

                    <p class="text-sm text-gray-500 mb-3">

                        Permission

                    </p>

                    @if($r->permissions->count())

                    <div class="flex flex-wrap gap-2">

                        @foreach($r->permissions as $p)

                        <span class="text-[11px]
                            bg-gray-900 text-white
                            px-3 py-1 rounded-xl shadow-sm">

                            {{ $p->name }}

                        </span>

                        @endforeach

                    </div>

                    @else

                    <span class="text-gray-400 text-sm">

                        Tidak ada permission

                    </span>

                    @endif

                </div>

                <!-- BUTTON -->

                <div class="grid grid-cols-1 gap-2">

                    <!-- EDIT -->

                    <a href="/admin/role/{{ $r->id }}/edit" class="w-full text-center px-4 py-3
                        bg-gray-900 text-white
                        rounded-2xl text-sm font-medium">

                        Edit

                    </a>

                    <!-- DELETE -->

                    <form action="/admin/role/{{ $r->id }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Yakin hapus role ini?')" class="w-full px-4 py-3
                            bg-red-500 text-white
                            rounded-2xl text-sm font-medium">

                            Hapus

                        </button>

                    </form>

                </div>

            </div>

            @empty

            <div class="text-center py-10 text-gray-400">

                Belum ada role

            </div>

            @endforelse

        </div>

    </div>

</div>

@endsection