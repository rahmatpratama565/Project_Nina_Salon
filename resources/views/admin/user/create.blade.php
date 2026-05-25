@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- ================= HEADER ================= -->

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">

        <div>

            <h2 class="text-2xl font-semibold text-gray-800">

                Tambah User

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                Tambahkan pengguna baru ke sistem

            </p>

        </div>

        <!-- BACK -->

        <a href="/admin/user" class="inline-flex items-center gap-2
            px-5 py-2.5 rounded-2xl
            border border-gray-300
            text-gray-700 hover:bg-gray-100 transition">

            ← Kembali

        </a>

    </div>

    <!-- ================= CARD ================= -->

    <div class="bg-white rounded-3xl
        shadow-xl border border-gray-200
        overflow-hidden">

        <!-- TOP -->

        <div class="px-8 py-6 border-b border-gray-100">

            <div class="flex items-center gap-4">

                <!-- ICON -->

                <div class="w-16 h-16 rounded-full
                    bg-gray-900 text-white
                    flex items-center justify-center
                    text-2xl shadow-md">

                    👤

                </div>

                <!-- INFO -->

                <div>

                    <h3 class="text-lg font-semibold text-gray-800">

                        User Baru

                    </h3>

                    <p class="text-sm text-gray-500">

                        Isi data pengguna dengan benar

                    </p>

                </div>

            </div>

        </div>

        <!-- FORM -->

        <div class="p-8">

            <form method="POST" action="/admin/user" class="space-y-6" onsubmit="return validatePassword()">

                @csrf

                <!-- ================= NAME ================= -->

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Nama

                    </label>

                    <input type="text" name="name" placeholder="Masukkan nama user" class="w-full border border-gray-300
                        rounded-2xl px-4 py-3
                        focus:ring-2 focus:ring-gray-800
                        focus:outline-none">

                </div>

                <!-- ================= EMAIL ================= -->

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Email

                    </label>

                    <input type="email" name="email" placeholder="email@example.com" class="w-full border border-gray-300
                        rounded-2xl px-4 py-3
                        focus:ring-2 focus:ring-gray-800
                        focus:outline-none">

                </div>

                <!-- ================= PHONE ================= -->

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Nomor Telepon

                    </label>

                    <input type="text" name="phone" placeholder="Masukkan nomor telepon" class="w-full border border-gray-300
                        rounded-2xl px-4 py-3
                        focus:ring-2 focus:ring-gray-800
                        focus:outline-none">

                </div>

                <!-- ================= PASSWORD ================= -->

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Password

                    </label>

                    <div class="relative">

                        <input type="password" id="password" name="password" class="w-full border border-gray-300
                            rounded-2xl px-4 py-3 pr-14
                            focus:ring-2 focus:ring-gray-800
                            focus:outline-none">

                        <!-- TOGGLE -->

                        <button type="button" onclick="togglePassword('password', this)" class="absolute right-4 top-1/2
                            -translate-y-1/2 text-gray-500
                            hover:text-black transition">

                            👁️

                        </button>

                    </div>

                </div>

                <!-- ================= CONFIRM PASSWORD ================= -->

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Konfirmasi Password

                    </label>

                    <div class="relative">

                        <input type="password" id="confirm_password" class="w-full border border-gray-300
                            rounded-2xl px-4 py-3 pr-14
                            focus:ring-2 focus:ring-gray-800
                            focus:outline-none">

                        <!-- TOGGLE -->

                        <button type="button" onclick="togglePassword('confirm_password', this)" class="absolute right-4 top-1/2
                            -translate-y-1/2 text-gray-500
                            hover:text-black transition">

                            👁️

                        </button>

                    </div>

                    <!-- ERROR -->

                    <p id="errorMsg" class="text-sm text-red-500 mt-2 hidden">

                        Password tidak sama

                    </p>

                </div>

                <!-- ================= ROLE ================= -->

                <div>

                    <label class="block text-sm font-medium text-gray-700 mb-2">

                        Role

                    </label>

                    <select name="role_id" class="w-full border border-gray-300
                        rounded-2xl px-4 py-3
                        focus:ring-2 focus:ring-gray-800
                        focus:outline-none">

                        @foreach($roles as $r)

                        <option value="{{ $r->id }}">

                            {{ ucfirst($r->name) }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <!-- ================= BUTTON ================= -->

                <div class="flex flex-col sm:flex-row
                    justify-end gap-3 pt-6 border-t">

                    <!-- CANCEL -->

                    <a href="/admin/user" class="px-5 py-3 rounded-2xl
                        border border-gray-300
                        text-gray-600 text-center
                        hover:bg-gray-100 transition">

                        Batal

                    </a>

                    <!-- SAVE -->

                    <button class="px-6 py-3 rounded-2xl
                        bg-gray-900 text-white
                        hover:bg-black transition
                        shadow-md hover:shadow-xl">

                        Simpan User

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- ================= SCRIPT ================= -->

<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);

    if (input.type === "password") {
        input.type = "text";

        btn.textContent = "🙈";
    } else {
        input.type = "password";

        btn.textContent = "👁️";
    }
}

function validatePassword() {
    const pass =
        document.getElementById('password').value;

    const confirm =
        document.getElementById('confirm_password').value;

    const error =
        document.getElementById('errorMsg');

    // PASSWORD TIDAK SAMA

    if (pass !== confirm) {
        error.classList.remove('hidden');

        return false;
    }

    // PASSWORD BENAR

    error.classList.add('hidden');

    return true;
}
</script>

@endsection