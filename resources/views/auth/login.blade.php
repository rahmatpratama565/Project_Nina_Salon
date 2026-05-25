@extends('layouts.app')

@section('title','Login')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center align-items-center min-vh-75">

        <!-- ================= LOGIN CARD ================= -->

        <div class="col-lg-5 col-md-7 col-sm-10">

            <div class="glass login-card p-4 p-lg-5 soft-shadow position-relative overflow-hidden" data-aos="zoom-in">

                <!-- BG GLOW -->

                <div class="login-glow"></div>

                <!-- ================= HEADER ================= -->

                <div class="text-center mb-4 position-relative z-2">

                    <!-- ICON -->

                    <div class="mb-4">

                        <div class="login-icon mx-auto d-flex align-items-center justify-content-center rounded-circle">

                            <i class="bi bi-person-circle"></i>

                        </div>

                    </div>

                    <!-- TITLE -->

                    <h2 class="fw-bold hero-title mb-2">

                        Welcome Back

                    </h2>

                    <!-- SUBTITLE -->

                    <p class="text-muted mb-0">

                        Login untuk melanjutkan booking layanan make up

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

                <!-- ================= FORM ================= -->

                <form method="POST" action="/login" class="position-relative z-2">

                    @csrf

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

                    <!-- PASSWORD -->
                    <!-- PASSWORD -->

                    <div class="mb-4">

                        <!-- LABEL -->

                        <label class="fw-semibold mb-2">

                            <i class="bi bi-lock-fill text-primary me-2"></i>

                            Password

                        </label>

                        <!-- INPUT GROUP -->

                        <div class="position-relative">

                            <!-- INPUT -->

                            <input type="password" name="password" id="password"
                                class="form-control rounded-pill py-3 px-4 pe-5" placeholder="Masukkan password">

                            <!-- BUTTON EYE -->

                            <span onclick="togglePassword()"
                                class="position-absolute top-50 end-0 translate-middle-y me-4" style="cursor:pointer;">

                                <i id="eyeIcon" class="bi bi-eye-fill text-muted">
                                </i>

                            </span>

                        </div>

                    </div>
                    <!-- BUTTON -->

                    <button class="btn btn-blue login-btn w-100 py-3 rounded-pill fw-semibold mb-4">

                        <i class="bi bi-box-arrow-in-right me-2"></i>

                        Login Sekarang

                    </button>

                </form>

                <!-- ================= REGISTER ================= -->

                <div class="text-center position-relative z-2">

                    <p class="text-muted mb-0">

                        Belum punya akun?

                        <a href="/register" class="text-primary fw-semibold text-decoration-none">

                            Daftar Sekarang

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

.login-card {

    border-radius: 32px;

    backdrop-filter: blur(18px);

    border:
        1px solid rgba(255, 255, 255, 0.15);
}

/* GLOW */

.login-glow {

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

.login-icon {

    width: 90px;
    height: 90px;

    background:
        linear-gradient(135deg,
            rgba(244, 114, 182, 0.15),
            rgba(219, 39, 119, 0.12));

    border:
        1px solid rgba(244, 114, 182, 0.15);

    color: #db2777;

    font-size: 2.8rem;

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

.login-btn {

    transition: 0.35s;

    box-shadow:
        0 10px 24px rgba(244, 114, 182, 0.18);
}

.login-btn:hover {

    transform:
        translateY(-2px);

    box-shadow:
        0 14px 28px rgba(244, 114, 182, 0.24);
}

/* DARK MODE */

body.dark-mode .login-card {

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

    .login-card {

        border-radius: 24px;
    }

    .login-icon {

        width: 75px;
        height: 75px;

        font-size: 2.2rem;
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
</script>

@endsection