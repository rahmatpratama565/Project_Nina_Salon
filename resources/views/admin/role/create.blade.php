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

                <!-- ================= ADMIN ================= -->

                <div class="mb-8">

                    <!-- HEADER -->

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-sm font-semibold text-pink-600">

                            Permission Admin

                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('admin-group')"
                                class="text-pink-600 hover:text-pink-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('admin-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <!-- CONTENT -->

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'view_reservation',
                        'update_reservation',
                        'delete_reservation',

                        'manage_category',
                        'manage_service',

                        'manage_role',
                        'manage_permission',
                        'manage_user',

                        'view_report'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-pink-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="admin-group rounded
                text-pink-600 focus:ring-pink-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <!-- ================= OWNER ================= -->

                <div class="mb-8">

                    <!-- HEADER -->

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-sm font-semibold text-purple-600">

                            Permission Owner

                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('owner-group')"
                                class="text-purple-600 hover:text-purple-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('owner-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <!-- CONTENT -->

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'view_report',
                        'view_service',
                        'view_category',
                        'view_reservation'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-purple-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="owner-group rounded
                text-purple-600 focus:ring-purple-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <!-- ================= PELANGGAN ================= -->

                <div>

                    <!-- HEADER -->

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-sm font-semibold text-emerald-600">

                            Permission Pelanggan

                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('pelanggan-group')"
                                class="text-emerald-600 hover:text-emerald-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('pelanggan-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <!-- CONTENT -->

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'create_reservation',
                        'create_review',
                        'add_favorite'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-emerald-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="pelanggan-group rounded
                text-emerald-600 focus:ring-emerald-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

            </div>
    </div>

    <!-- BUTTON -->
    <div class="flex justify-end gap-3 pt-4 border-t">

        <a href="/admin/role"
            class="px-5 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100 transition">
            Batal
        </a>

        <button class="px-6 py-2 rounded-xl bg-gray-900 text-white hover:bg-black transition shadow-md hover:shadow-lg">
            Simpan
        </button>

    </div>

    </form>

</div>

</div>

<!-- SCRIPT -->
<script>
function checkGroup(groupClass) {
    document
        .querySelectorAll('.' + groupClass)
        .forEach(cb => cb.checked = true);
}

function uncheckGroup(groupClass) {
    document
        .querySelectorAll('.' + groupClass)
        .forEach(cb => cb.checked = false);
}
</script>
@endsection