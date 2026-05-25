@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-800">Tambah Service</h2>
        <p class="text-sm text-gray-500 mt-1">Isi detail service yang akan ditambahkan</p>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">

        <form method="POST" action="/admin/service" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- NAMA -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Service
                </label>

                <input type="text" name="name" placeholder="Contoh: Facial Treatment" class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 focus:border-transparent
                    transition">
            </div>

            <!-- KATEGORI -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Kategori
                </label>

                <select name="category_id" class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 transition">

                    @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach

                </select>
            </div>

            <!-- HARGA -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Harga
                </label>

                <input type="number" name="price" placeholder="Contoh: 150000" class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 transition">
            </div>

            <!-- DESKRIPSI -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>

                <textarea name="description" rows="4" placeholder="Deskripsi service..." class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 transition"></textarea>
            </div>

            <!-- GAMBAR -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Upload Gambar
                </label>

                <div class="flex items-center gap-4">
                    <input type="file" name="image"
                        class="text-sm border border-gray-300 rounded-lg px-3 py-2 cursor-pointer">
                </div>
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-4 border-t">

                <a href="/admin/service"
                    class="px-5 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100 transition">
                    Batal
                </a>

                <button
                    class="px-6 py-2 rounded-xl bg-gray-900 text-white hover:bg-black transition shadow-md hover:shadow-lg">
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection