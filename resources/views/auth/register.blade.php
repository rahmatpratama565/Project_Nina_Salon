@extends('layouts.app')

@section('title','Register')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center align-items-center min-vh-75">

        <!-- ================= REGISTER CARD ================= -->

        <div class="col-lg-5 col-md-7 col-sm-10">

            <div class="glass register-card p-4 p-lg-5 soft-shadow position-relative overflow-hidden"
                data-aos="zoom-in">

                <!-- BG GLOW -->

                <div class="register-glow"></div>

                <!-- ================= HEADER ================= -->

                <div class="text-center mb-4 position-relative z-2">

                    <!-- ICON -->

                    <div class="mb-4">

                        <div
                            class="register-icon mx-auto d-flex align-items-center justify-content-center rounded-circle">

                            <i class="bi bi-person-plus-fill"></i>

                        </div>

                    </div>

                    <!-- TITLE -->

                    <h2 class="fw-bold hero-title mb-2">

                        Create Account

                    </h2>

                    <!-- SUBTITLE -->

                    <p class="text-muted mb-0">

                        Daftar untuk mulai booking layanan make up favoritmu

                    </p>

                </div>

                <!-- ================= ERROR ================= -->

                @if(session('error'))

                <div class="alert alert-danger border-0 rounded-4 mb-4">

                    <div class="d-flex align-items-center">

                        <i class="bi bi-exclamation-circle-fill me-2"></i>

                        {{ session('error') }}

                    </div>

                </div>

                @endif

                <!-- ================= SUCCESS ================= -->

                @if(session('success'))

                <div class="alert alert-success border-0 rounded-4 mb-4">

                    <div class="d-flex align-items-center">

                        <i class="bi bi-check-circle-fill me-2"></i>

                        {{ session('success') }}

                    </div>

                </div>

                @endif

                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- ================= FORM ================= -->

                <form method="POST" action="/register" class="position-relative z-2">

                    @csrf

                    <!-- NAME -->

                    <div class="mb-4">

                        <label class="fw-semibold mb-2">

                            <i class="bi bi-person-fill text-primary me-2"></i>

                            Nama Lengkap

                        </label>

                        <div class="input-group custom-input-group">

                            <span class="input-group-text">

                                <i class="bi bi-person"></i>

                            </span>

                            <input type="text" name="name" placeholder="Masukkan nama lengkap" class="form-control py-3"
                                required>

                        </div>

                    </div>

                    <!-- EMAIL -->

                    <div class="mb-4">

                        <label class="fw-semibold mb-2">

                            <i class="bi bi-envelope-fill text-primary me-2"></i>

                            Email

                        </label>

                        <div class="input-group custom-input-group">

                            <span class="input-group-text">

                                <i class="bi bi-envelope"></i>

                            </span>

                            <input type="email" name="email" placeholder="Masukkan email" class="form-control py-3"
                                required>

                        </div>

                    </div>

                    <!-- PHONE -->

                    <div class="mb-4">

                        <label class="fw-semibold mb-2">

                            <i class="bi bi-telephone-fill text-primary me-2"></i>

                            Nomor Telepon

                        </label>

                        <div class="input-group custom-input-group">

                            <span class="input-group-text">

                                <i class="bi bi-telephone"></i>

                            </span>

                            <input type="text" name="phone" placeholder="Masukkan nomor telepon"
                                class="form-control py-3" required>

                        </div>

                    </div>

                    <!-- PASSWORD -->

                    <div class="mb-4">

                        <!-- LABEL -->

                        <label class="fw-semibold mb-2">

                            <i class="bi bi-lock-fill text-primary me-2"></i>

                            Password

                        </label>

                        <!-- INPUT GROUP -->

                        <div class="input-group custom-input-group">

                            <!-- LOCK ICON -->

                            <span class="input-group-text">

                                <i class="bi bi-lock"></i>

                            </span>

                            <!-- INPUT -->

                            <input type="password" name="password" id="password" placeholder="Masukkan password"
                                class="form-control py-3" required>

                            <!-- EYE BUTTON -->

                            <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">

                                <i id="eyeIcon" class="bi bi-eye-fill">
                                </i>

                            </span>

                        </div>

                    </div>

                    <!-- CONFIRM PASSWORD -->

                    <div class="mb-4">

                        <!-- LABEL -->

                        <label class="fw-semibold mb-2">

                            <i class="bi bi-shield-lock-fill text-primary me-2"></i>

                            Konfirmasi Password

                        </label>

                        <!-- INPUT GROUP -->

                        <div class="input-group custom-input-group">

                            <!-- ICON -->

                            <span class="input-group-text">

                                <i class="bi bi-lock"></i>

                            </span>

                            <!-- INPUT -->

                            <input type="password" name="password_confirmation" id="confirmPassword"
                                placeholder="Ulangi password" class="form-control py-3" required>

                            <!-- EYE -->

                            <span class="input-group-text" onclick="toggleConfirmPassword()" style="cursor:pointer;">

                                <i id="confirmEyeIcon" class="bi bi-eye-fill">
                                </i>

                            </span>

                        </div>

                    </div>

                    <!-- BUTTON -->

                    <button class="btn btn-blue register-btn w-100 py-3 rounded-pill fw-semibold mb-4">

                        <i class="bi bi-person-plus-fill me-2"></i>

                        Register Sekarang

                    </button>

                </form>

                <!-- ================= LOGIN ================= -->

                <div class="text-center position-relative z-2">

                    <p class="text-muted mb-0">

                        Sudah punya akun?

                        <a href="/login" class="text-primary fw-semibold text-decoration-none">

                            Login Sekarang

                        </a>

                    </p>

                </div>

                <!-- ================= BACK ================= -->

                <div class="text-center mt-4 position-relative z-2">

                    <a href="/" class="btn btn-outline-blue rounded-pill px-4 py-2">

                        <i class="bi bi-arrow-left me-2"></i>

                        Kembali ke Home

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- ================= STYLE ================= -->

<style>
/* CARD */

.register-card {

    border-radius: 32px;

    backdrop-filter: blur(18px);

    border:
        1px solid rgba(255, 255, 255, 0.15);
}

/* GLOW */

.register-glow {

    position: absolute;

    width: 280px;
    height: 280px;

    background:
        radial-gradient(rgba(244, 114, 182, 0.18),
            transparent 70%);

    top: -120px;
    right: -120px;

    border-radius: 50%;

    z-index: 1;
}

/* ICON */

.register-icon {

    width: 90px;
    height: 90px;

    background:
        linear-gradient(135deg,
            rgba(244, 114, 182, 0.15),
            rgba(219, 39, 119, 0.12));

    border:
        1px solid rgba(244, 114, 182, 0.15);

    color: #db2777;

    font-size: 2.5rem;

    box-shadow:
        0 10px 30px rgba(244, 114, 182, 0.15);
}

/* INPUT */

.custom-input-group {

    border-radius: 18px;

    overflow: hidden;

    border:
        1px solid rgba(244, 114, 182, 0.12);

    transition: 0.3s;
}

.custom-input-group:focus-within {

    border-color: #f472b6;

    box-shadow:
        0 0 0 4px rgba(244, 114, 182, 0.08);
}

.custom-input-group .input-group-text {

    background: white;

    border: none;

    color: #db2777;

    padding-left: 18px;
}

.custom-input-group .form-control {

    border: none;

    box-shadow: none;

    background: white;
}

/* BUTTON */

.register-btn {

    transition: 0.35s;

    box-shadow:
        0 10px 24px rgba(244, 114, 182, 0.18);
}

.register-btn:hover {

    transform:
        translateY(-2px);

    box-shadow:
        0 14px 28px rgba(244, 114, 182, 0.24);
}

/* DARK MODE */

body.dark-mode .register-card {

    background:
        rgba(30, 12, 24, 0.82);

    border:
        1px solid rgba(255, 255, 255, 0.05);
}

body.dark-mode .custom-input-group {

    background:
        rgba(255, 255, 255, 0.04);

    border:
        1px solid rgba(255, 255, 255, 0.05);
}

body.dark-mode .custom-input-group .input-group-text {

    background: transparent;

    color: #f9a8d4;
}

body.dark-mode .custom-input-group .form-control {

    background: transparent;

    color: white;
}

body.dark-mode .custom-input-group .form-control::placeholder {

    color: rgba(255, 255, 255, 0.45);
}

body.dark-mode .text-muted {

    color: #fbcfe8 !important;
}

/* MOBILE */

@media(max-width:768px) {

    .register-card {

        border-radius: 24px;
    }

    .register-icon {

        width: 75px;
        height: 75px;

        font-size: 2rem;
    }

    .hero-title {

        font-size: 1.7rem;
    }
}
</style>

<script>
function togglePassword() {
    const password =
        document.getElementById('password');

    const eyeIcon =
        document.getElementById('eyeIcon');

    // SHOW PASSWORD

    if (password.type === 'password') {
        password.type = 'text';

        eyeIcon.classList.remove(
            'bi-eye-fill'
        );

        eyeIcon.classList.add(
            'bi-eye-slash-fill'
        );
    }

    // HIDE PASSWORD
    else {
        password.type = 'password';

        eyeIcon.classList.remove(
            'bi-eye-slash-fill'
        );

        eyeIcon.classList.add(
            'bi-eye-fill'
        );
    }
}

function toggleConfirmPassword() {

    const password =
        document.getElementById('confirmPassword');

    const eyeIcon =
        document.getElementById('confirmEyeIcon');

    // SHOW

    if (password.type === 'password') {

        password.type = 'text';

        eyeIcon.classList.remove(
            'bi-eye-fill'
        );

        eyeIcon.classList.add(
            'bi-eye-slash-fill'
        );
    }

    // HIDE
    else {

        password.type = 'password';

        eyeIcon.classList.remove(
            'bi-eye-slash-fill'
        );

        eyeIcon.classList.add(
            'bi-eye-fill'
        );
    }
}
</script>

@endsection