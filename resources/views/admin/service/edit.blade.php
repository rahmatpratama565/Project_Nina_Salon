@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-800">Edit Service</h2>
        <p class="text-sm text-gray-500 mt-1">Perbarui informasi service</p>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">

        <form method="POST" action="/admin/service/{{ $service->id }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- NAMA -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Service
                </label>

                <input type="text" name="name" value="{{ $service->name }}" class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 transition">
            </div>

            <!-- KATEGORI -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Kategori
                </label>

                <select name="category_id" class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 transition">

                    @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ $service->category_id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                    @endforeach

                </select>
            </div>

            <!-- HARGA -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Harga
                </label>

                <input type="number" name="price" value="{{ $service->price }}" class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 transition">
            </div>

            <!-- DESKRIPSI -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi
                </label>

                <textarea name="description" rows="4"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 transition">{{ $service->description }}</textarea>
            </div>

            <!-- GAMBAR -->
            <div class="grid md:grid-cols-2 gap-6">

                <!-- GAMBAR SEKARANG -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Gambar Saat Ini
                    </label>

                    @if($service->image)
                    <img src="{{ asset('storage/'.$service->image) }}"
                        class="w-full h-40 object-cover rounded-xl border shadow-sm">
                    @else
                    <div class="h-40 flex items-center justify-center border rounded-xl text-gray-400 text-sm">
                        Tidak ada gambar
                    </div>
                    @endif
                </div>

                <!-- UPLOAD BARU -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Ganti Gambar
                    </label>

                    <input type="file" name="image"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm cursor-pointer">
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
                    Update
                </button>

            </div>

        </form>

    </div>

</div>

@endsection