@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- ================= HEADER ================= -->

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <!-- TITLE -->

        <div>

            <h2 class="text-2xl font-semibold text-gray-800">

                User

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                Kelola data pengguna sistem

            </p>

        </div>

        <!-- BUTTON -->

        <a href="/admin/user/create" class="inline-flex items-center justify-center gap-2
            bg-gray-900 text-white
            px-5 py-3 rounded-2xl
            hover:bg-black transition
            shadow-md hover:shadow-xl">

            <span class="text-lg">+</span>

            <span>Tambah User</span>

        </a>

    </div>

    <!-- ================= ALERT ================= -->

    @if(session('success'))

    <div class="mb-6 px-5 py-4 rounded-2xl
        bg-green-100 text-green-700
        border border-green-200 shadow-sm">

        <div class="flex items-center gap-2">

            <span>✅</span>

            <span>{{ session('success') }}</span>

        </div>

    </div>

    @endif

    <!-- ================= TABLE CARD ================= -->

    <div class="bg-white rounded-3xl
        shadow-xl border border-gray-200
        overflow-hidden">

        <!-- TOP -->

        <div class="px-6 py-5 border-b border-gray-100
            flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>

                <h3 class="font-semibold text-gray-800">

                    Data Pengguna

                </h3>

                <p class="text-sm text-gray-500 mt-1">

                    Total {{ $users->count() }} user terdaftar

                </p>

            </div>

            <!-- SEARCH -->

            <div class="relative w-full md:w-72">

                <input type="text" placeholder="Cari user..." class="w-full border border-gray-200
                    rounded-2xl py-2.5 pl-11 pr-4
                    text-sm focus:outline-none
                    focus:ring-2 focus:ring-gray-300">

                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">

                    🔍

                </span>

            </div>

        </div>

        <!-- ================= DESKTOP TABLE ================= -->

        <div class="hidden md:block overflow-x-auto">

            <table class="w-full text-sm">

                <!-- HEAD -->

                <thead class="bg-gray-100 text-gray-600">

                    <tr>

                        <th class="p-5 text-left font-semibold">

                            Nama

                        </th>

                        <th class="p-5 text-left font-semibold">

                            Email

                        </th>

                        <th class="p-5 text-left font-semibold">

                            Nomor Telepon

                        </th>

                        <th class="p-5 text-left font-semibold">

                            Role

                        </th>

                        <th class="p-5 text-left font-semibold">

                            Aksi

                        </th>

                    </tr>

                </thead>

                <!-- BODY -->

                <tbody class="divide-y divide-gray-100">

                    @forelse($users as $u)

                    <tr class="hover:bg-gray-50 transition duration-200">

                        <!-- NAME -->

                        <td class="p-5">

                            <div class="flex items-center gap-3">

                                <!-- AVATAR -->

                                <div class="w-11 h-11 rounded-full
                                    bg-gray-900 text-white
                                    flex items-center justify-center
                                    font-semibold text-sm">

                                    {{ strtoupper(substr($u->name,0,1)) }}

                                </div>

                                <div>

                                    <p class="font-semibold text-gray-800">

                                        {{ $u->name }}

                                    </p>

                                </div>

                            </div>

                        </td>

                        <!-- EMAIL -->

                        <td class="p-5 text-gray-600">

                            {{ $u->email }}

                        </td>

                        <!-- PHONE -->

                        <td class="p-5 text-gray-600">

                            {{ $u->phone ?? '-' }}

                        </td>

                        <!-- ROLE -->

                        <td class="p-5">

                            <span class="px-3 py-1 rounded-full
                                text-xs font-medium
                                bg-gray-200 text-gray-700">

                                {{ $u->role->name }}

                            </span>

                        </td>

                        <!-- ACTION -->

                        <td class="p-5">

                            <div class="flex items-center gap-1.5">

                                <!-- ================= EDIT ================= -->

                                <a href="/admin/user/{{ $u->id }}/edit" class="px-3 py-1.5
            bg-gray-800 text-white
            rounded-lg hover:bg-black
            transition text-xs shadow-sm">

                                    Edit

                                </a>

                                <!-- ================= DELETE ================= -->

                                @if($u->role && $u->role->name == 'admin')

                                <!-- PROTECTED -->

                                <button disabled title="Admin tidak bisa dihapus" class="group px-3 py-1.5
            bg-gray-200 text-gray-500
            rounded-lg
            cursor-not-allowed
            opacity-80 text-xs
            flex items-center gap-1.5
            transition-all duration-300
            hover:bg-red-50">

                                    <!-- ICON NORMAL -->

                                    <i class="bi bi-shield-lock-fill
                group-hover:hidden">
                                    </i>

                                    <!-- ICON HOVER -->

                                    <i class="bi bi-x-circle-fill
                hidden group-hover:block
                text-red-500">
                                    </i>

                                    <!-- TEXT -->

                                    <span>

                                        Protected

                                    </span>

                                </button>

                                @else

                                <!-- DELETE FORM -->

                                <form action="/admin/user/{{ $u->id }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Yakin hapus user ini?')" class="px-3 py-1.5
                bg-red-500 text-white
                rounded-lg hover:bg-red-600
                transition text-xs shadow-sm">

                                        Hapus

                                    </button>

                                </form>

                                @endif

                            </div>

                        </td>


                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="p-12 text-center text-gray-400">

                            Belum ada user

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- ================= MOBILE CARD ================= -->

        <div class="md:hidden p-4 space-y-4">

            @forelse($users as $u)

            <div class="border border-gray-200 rounded-3xl p-5 shadow-sm">

                <!-- TOP -->

                <div class="flex items-center gap-4 mb-5">

                    <!-- AVATAR -->

                    <div class="w-14 h-14 rounded-full
                        bg-gray-900 text-white
                        flex items-center justify-center
                        font-semibold text-lg">

                        {{ strtoupper(substr($u->name,0,1)) }}

                    </div>

                    <!-- INFO -->

                    <div>

                        <h3 class="font-semibold text-gray-800 text-lg">

                            {{ $u->name }}

                        </h3>

                        <p class="text-sm text-gray-500">

                            {{ $u->email }}

                        </p>

                    </div>

                </div>

                <!-- DETAIL -->

                <div class="space-y-3 mb-5">

                    <div class="flex justify-between">

                        <span class="text-gray-500 text-sm">

                            Telepon

                        </span>

                        <span class="font-medium text-sm">

                            {{ $u->phone ?? '-' }}

                        </span>

                    </div>

                    <div class="flex justify-between items-center">

                        <span class="text-gray-500 text-sm">

                            Role

                        </span>

                        <span class="px-3 py-1 rounded-full
                            text-xs font-medium
                            bg-gray-200 text-gray-700">

                            {{ $u->role->name }}

                        </span>

                    </div>

                </div>


                <!-- BUTTON -->

                <div class="grid grid-cols-1 gap-2">

                    <!-- ================= EDIT ================= -->

                    <a href="/admin/user/{{ $u->id }}/edit" class="w-full text-center px-4 py-2.5
        bg-gray-900 text-white
        rounded-xl text-sm
        hover:bg-black transition">

                        Edit

                    </a>

                    <!-- ================= DELETE ================= -->

                    @if($u->role && $u->role->name == 'admin')

                    <!-- PROTECTED -->

                    <button disabled title="Admin tidak bisa dihapus" class="group w-full px-4 py-2.5
                bg-gray-200 text-gray-500
                rounded-xl
                cursor-not-allowed
                opacity-80 text-sm
                flex items-center justify-center gap-2
                transition-all duration-300
                hover:bg-red-50">

                        <!-- ICON NORMAL -->

                        <i class="bi bi-shield-lock-fill group-hover:hidden"> </i>

                        <!-- ICON HOVER -->

                        <i class="bi bi-x-circle-fill
            hidden group-hover:block
            text-red-500">
                        </i>

                        <!-- TEXT -->

                        <span>

                            Protected

                        </span>

                    </button>

                    @else

                    <!-- DELETE FORM -->

                    <form action="/admin/user/{{ $u->id }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Yakin hapus user ini?')" class="w-full px-4 py-2.5
            bg-red-500 text-white
            rounded-xl text-sm
            hover:bg-red-600 transition">

                            Hapus

                        </button>

                    </form>

                    @endif

                </div>



            </div>

            @empty

            <div class="text-center py-10 text-gray-400">

                Belum ada user

            </div>

            @endforelse

        </div>

    </div>

</div>

@endsection