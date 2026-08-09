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

                        <h3 class="text-lg font-semibold text-gray-800">
                            Dashboard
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

                        'view_dashboard'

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


                {{-- ================= RESERVATION ================= --}}

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Reservation
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('reservation-group')"
                                class="text-blue-600 hover:text-blue-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('reservation-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'create_reservation',
                        'view_reservation',
                        'update_reservation',
                        'delete_reservation'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-blue-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="reservation-group rounded
                text-blue-600
                focus:ring-blue-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Service
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('service-group')"
                                class="text-indigo-600 hover:text-indigo-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('service-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'view_service',
                        'create_service',
                        'update_service',
                        'delete_service'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-indigo-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="service-group rounded
                text-indigo-600
                focus:ring-indigo-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Category
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('category-group')"
                                class="text-amber-600 hover:text-amber-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('category-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'view_category',
                        'create_category',
                        'update_category',
                        'delete_category'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-amber-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="category-group rounded
                text-amber-600
                focus:ring-amber-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            User
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('user-group')"
                                class="text-cyan-600 hover:text-cyan-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('user-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'view_user',
                        'create_user',
                        'update_user',
                        'delete_user'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-cyan-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="user-group rounded
                text-cyan-600
                focus:ring-cyan-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Role
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('role-group')"
                                class="text-violet-600 hover:text-violet-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('role-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'view_role',
                        'create_role',
                        'update_role',
                        'delete_role'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-violet-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="role-group rounded
                text-violet-600
                focus:ring-violet-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Permission
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('permission-group')"
                                class="text-red-600 hover:text-red-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('permission-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'view_permission',
                        'create_permission',
                        'update_permission',
                        'delete_permission'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-red-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="permission-group rounded
                text-red-600
                focus:ring-red-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Report
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('report-group')"
                                class="text-emerald-600 hover:text-emerald-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('report-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'view_report',
                        'export_report'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-emerald-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="report-group rounded
                text-emerald-600
                focus:ring-emerald-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Payment
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('payment-group')"
                                class="text-sky-600 hover:text-sky-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('payment-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'create_payment',
                        'view_payment',
                        'verify_payment'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-sky-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="payment-group rounded
                text-sky-600
                focus:ring-sky-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Review
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('review-group')"
                                class="text-rose-600 hover:text-rose-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('review-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'create_review',
                        'update_review',
                        'delete_review'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-rose-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="review-group rounded
                text-rose-600
                focus:ring-rose-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

                    </div>

                </div>

                <div class="mt-8">

                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Favorite
                        </h3>

                        <div class="space-x-2 text-sm">

                            <button type="button" onclick="checkGroup('favorite-group')"
                                class="text-orange-600 hover:text-orange-800">

                                Check All

                            </button>

                            |

                            <button type="button" onclick="uncheckGroup('favorite-group')"
                                class="text-gray-500 hover:text-black">

                                Uncheck

                            </button>

                        </div>

                    </div>

                    <div class="grid md:grid-cols-2 gap-3">

                        @foreach($permissions->whereIn('name', [

                        'add_favorite'

                        ]) as $p)

                        <label class="flex items-center gap-3
            border rounded-xl px-4 py-3
            hover:bg-orange-50 transition
            cursor-pointer">

                            <input type="checkbox" name="permissions[]" value="{{ $p->id }}" class="favorite-group rounded
                text-orange-600
                focus:ring-orange-500">

                            <span class="text-sm text-gray-700">

                                {{ $p->name }}

                            </span>

                        </label>

                        @endforeach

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