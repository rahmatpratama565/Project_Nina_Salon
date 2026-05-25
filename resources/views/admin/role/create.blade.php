@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="mb-8">
        <h2 class="text-2xl font-semibold text-gray-800">Tambah Role</h2>
        <p class="text-sm text-gray-500 mt-1">Tambahkan role dan atur permission</p>
    </div>

    <!-- CARD -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">

        <form method="POST" action="/admin/role" class="space-y-6">
            @csrf

            <!-- NAMA ROLE -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Role
                </label>

                <input type="text" name="name" placeholder="Contoh: Admin, Staff" class="w-full border border-gray-300 rounded-xl px-4 py-3
                    focus:outline-none focus:ring-2 focus:ring-gray-800 transition">
            </div>

            <!-- PERMISSION -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <label class="text-sm font-medium text-gray-700">
                        Permission
                    </label>

                    <!-- BUTTON CHECK ALL -->
                    <div class="space-x-2 text-sm">
                        <button type="button" onclick="checkAll()" class="text-gray-600 hover:text-black">
                            Check All
                        </button>
                        |
                        <button type="button" onclick="uncheckAll()" class="text-gray-600 hover:text-black">
                            Uncheck All
                        </button>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-3 max-h-64 overflow-y-auto border rounded-xl p-4">

                    @foreach($permissions as $p)
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                        <input type="checkbox" name="permissions[]" value="{{ $p->id }}"
                            class="rounded border-gray-300 text-gray-900 focus:ring-gray-800">

                        {{ $p->name }}
                    </label>
                    @endforeach

                </div>
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-4 border-t">

                <a href="/admin/role"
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

<!-- SCRIPT -->
<script>
function checkAll() {
    document.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = true);
}

function uncheckAll() {
    document.querySelectorAll('input[type=checkbox]').forEach(cb => cb.checked = false);
}
</script>

@endsection