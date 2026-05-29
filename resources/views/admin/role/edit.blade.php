@extends('layouts.admin')

@section('content')

<div class="max-w-5xl mx-auto">

    <!-- ================= HEADER ================= -->

    <div class="mb-8">

        <h2 class="text-2xl font-bold text-gray-800">

            Edit Role

        </h2>

        <p class="text-sm text-gray-500 mt-1">

            Ubah role dan atur permission pengguna

        </p>

    </div>

    <!-- ================= CARD ================= -->

    <div class="bg-white/80 backdrop-blur-xl
        rounded-3xl shadow-xl
        border border-white/40 p-8">

        <form method="POST" action="/admin/role/{{ $role->id }}" class="space-y-8">

            @csrf
            @method('PUT')

            <!-- ================= ROLE NAME ================= -->

            <div>

                <label class="block text-sm font-semibold
                    text-gray-700 mb-3">

                    Nama Role

                </label>

                <input type="text" name="name" value="{{ $role->name }}" class="w-full border border-gray-300
                    rounded-2xl px-5 py-3
                    focus:outline-none
                    focus:ring-2 focus:ring-pink-400
                    transition">

            </div>

            <!-- ================= PERMISSION ================= -->

            <div>

                <div class="flex items-center justify-between mb-5">

                    <div>

                        <h3 class="font-semibold text-gray-800">

                            Permission

                        </h3>

                        <p class="text-sm text-gray-500 mt-1">

                            Atur hak akses role

                        </p>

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
                            border rounded-2xl px-4 py-3
                            hover:bg-pink-50 transition
                            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}"
                                {{ $role->permissions->contains($p->id) ? 'checked' : '' }} class="admin-group rounded
                                text-pink-600
                                focus:ring-pink-500">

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
                            border rounded-2xl px-4 py-3
                            hover:bg-purple-50 transition
                            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}"
                                {{ $role->permissions->contains($p->id) ? 'checked' : '' }} class="owner-group rounded
                                text-purple-600
                                focus:ring-purple-500">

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
                            border rounded-2xl px-4 py-3
                            hover:bg-emerald-50 transition
                            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}"
                                {{ $role->permissions->contains($p->id) ? 'checked' : '' }} class="pelanggan-group rounded
                                text-emerald-600
                                focus:ring-emerald-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

            </div>

            <!-- ================= BUTTON ================= -->

            <div class="flex justify-end gap-3 pt-6 border-t">

                <!-- CANCEL -->

                <a href="/admin/role" class="px-5 py-3 rounded-2xl
                    border border-gray-300
                    text-gray-600 hover:bg-gray-100
                    transition">

                    Batal

                </a>

                <!-- UPDATE -->

                <button class="px-6 py-3 rounded-2xl
                    bg-gradient-to-r
                    from-pink-500 to-purple-600
                    text-white shadow-lg
                    shadow-pink-500/20
                    hover:scale-[1.02]
                    transition-all duration-300">

                    Update Role

                </button>

            </div>

        </form>

    </div>

</div>

<!-- ================= SCRIPT ================= -->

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