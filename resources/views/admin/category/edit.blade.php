@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-800">Edit Kategori</h2>
        <p class="text-sm text-gray-500 mt-1">Perbarui nama kategori</p>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">

        <form method="POST" action="/admin/category/{{ $category->id }}" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- INPUT -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Kategori
                </label>

                <input type="text" name="name" value="{{ $category->name }}" class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 transition">
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-4 border-t">

                <a href="/admin/category"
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