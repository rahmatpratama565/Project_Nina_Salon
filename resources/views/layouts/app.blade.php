<!-- resources/views/layouts/app.blade.php -->

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Nina Salon')</title>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICON -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
    /* ================= ROOT ================= */

    :root {

        --primary: #db2777;
        --primary-light: #f472b6;

        --bg: #fff7fb;
        --text: #334155;
        --muted: #64748b;

        --glass:
            rgba(255, 255, 255, 0.65);

        --card:
            rgba(255, 255, 255, 0.90);

        --shadow:
            0 10px 30px rgba(219, 39, 119, 0.08);

        --radius: 24px;
    }

    /* ================= LOGO NAVBAR ================= */

    .navbar-logo {

        width: 52px;

        height: 52px;

        object-fit: cover;

        border-radius: 50%;

        border: 3px solid rgba(255, 255, 255, 0.7);

        box-shadow:
            0 8px 20px rgba(219, 39, 119, 0.25);

        transition: .4s;
    }

    .navbar-brand:hover .navbar-logo {

        transform:
            rotate(8deg) scale(1.08);
    }

    /* ================= BRAND ================= */

    .brand-title {

        font-size: 1.2rem;

        font-weight: 800;

        color: var(--primary);

        letter-spacing: -.5px;
    }

    .brand-subtitle {

        color: #f472b6;

        font-size: .72rem;

        font-weight: 600;

        letter-spacing: 1px;
    }

    /* ================= MOBILE ================= */

    @media(max-width:768px) {

        .navbar-logo {

            width: 42px;

            height: 42px;
        }

        .brand-title {

            font-size: 1rem;
        }

        .brand-subtitle {

            font-size: .62rem;
        }
    }

    /* ================= DARK MODE ================= */

    body.dark-mode {

        --bg: #140611;
        --text: #fce7f3;
        --muted: #f9a8d4;

        --glass:
            rgba(40, 10, 28, 0.72);

        --card:
            rgba(40, 10, 28, 0.88);

        --shadow:
            0 10px 30px rgba(0, 0, 0, 0.45);
    }

    /* ================= GLOBAL ================= */

    * {
        scroll-behavior: smooth;
        box-sizing: border-box;
    }

    body {

        background: var(--bg);

        min-height: 100vh;

        font-family: 'Inter', sans-serif;

        color: var(--text);

        padding-top: 90px;

        overflow-x: hidden;

        position: relative;

        transition:
            background 0.4s ease,
            color 0.4s ease;
    }

    a {
        text-decoration: none;
    }

    main {
        animation: fadePage 0.6s ease;
    }

    /* ================= LOADER ================= */

    #loader {

        position: fixed;

        inset: 0;

        background: rgba(255, 255, 255, 0.8);

        backdrop-filter: blur(14px);

        z-index: 99999;

        display: flex;
        align-items: center;
        justify-content: center;

        transition: 0.5s;
    }

    body.dark-mode #loader {
        background: rgba(20, 6, 17, 0.8);
    }

    .loader-circle {

        width: 65px;
        height: 65px;

        border:
            5px solid rgba(219, 39, 119, 0.2);

        border-top:
            5px solid var(--primary);

        border-radius: 50%;

        animation:
            spin 1s linear infinite;
    }

    /* ================= BG ================= */

    body::before,
    body::after {

        content: '';

        position: fixed;

        width: 650px;
        height: 650px;

        border-radius: 50%;

        filter: blur(100px);

        z-index: -3;

        opacity: 0.35;

        animation:
            floatingBg 18s infinite alternate ease-in-out;
    }

    body::before {

        background: #f472b6;

        top: -220px;
        left: -180px;
    }

    body::after {

        background: #f9a8d4;

        bottom: -250px;
        right: -150px;

        animation-delay: 6s;
    }

    .bg-light-effect {

        position: fixed;

        width: 350px;
        height: 350px;

        background:
            rgba(255, 255, 255, 0.45);

        border-radius: 50%;

        filter: blur(90px);

        top: 40%;
        left: 40%;

        z-index: -2;

        animation:
            pulseMove 12s infinite alternate ease-in-out;
    }

    /* ================= PARTICLES ================= */

    .particles {

        position: fixed;

        inset: 0;

        overflow: hidden;

        z-index: -1;

        pointer-events: none;
    }

    .particle {

        position: absolute;

        width: 5px;
        height: 5px;

        background:
            rgba(244, 114, 182, 0.35);

        border-radius: 50%;

        animation:
            particleMove linear infinite;
    }

    /* ================= CURSOR GLOW ================= */

    .cursor-glow {

        position: fixed;

        width: 350px;
        height: 350px;

        background:
            radial-gradient(circle,
                rgba(244, 114, 182, 0.16),
                transparent 70%);

        border-radius: 50%;

        pointer-events: none;

        transform: translate(-50%, -50%);

        z-index: -1;

        transition: 0.08s linear;
    }

    /* ================= NAVBAR ================= */

    .navbar-custom {

        background:
            rgba(255, 255, 255, 0.72);

        backdrop-filter: blur(18px);

        border-bottom:
            1px solid rgba(255, 255, 255, 0.25);

        transition: 0.3s;
    }

    body.dark-mode .navbar-custom {

        background:
            rgba(40, 10, 28, 0.78);
    }

    .navbar-scrolled {

        padding-top: 10px !important;
        padding-bottom: 10px !important;

        box-shadow:
            0 10px 25px rgba(219, 39, 119, 0.08);
    }

    .navbar-brand {

        font-size: 1.35rem;

        font-weight: 800;

        color: var(--primary) !important;
    }

    .nav-link {

        color: var(--text) !important;

        font-weight: 500;

        transition: 0.3s;
    }

    .nav-link:hover {
        color: var(--primary) !important;
    }

    .active-nav {
        color: var(--primary) !important;
        font-weight: 700;
    }

    /* ================= DARK TOGGLE ================= */

    .theme-toggle {

        width: 45px;
        height: 45px;

        border: none;

        border-radius: 50%;

        background:
            rgba(255, 255, 255, 0.7);

        backdrop-filter: blur(10px);

        color: var(--primary);

        transition: 0.3s;
    }

    body.dark-mode .theme-toggle {

        background:
            rgba(40, 10, 28, 0.85);

        color: #f9a8d4;
    }

    .theme-toggle:hover {
        transform: rotate(15deg) scale(1.05);
    }

    /* ================= BUTTON ================= */

    .btn-blue {

        background:
            linear-gradient(135deg,
                #db2777,
                #f472b6);

        color: white;

        border: none;

        transition: 0.3s;

        box-shadow:
            0 8px 20px rgba(219, 39, 119, 0.20);
    }

    .btn-blue:hover {

        background:
            linear-gradient(135deg,
                #be185d,
                #db2777);

        transform: translateY(-2px);

        color: white;

        box-shadow:
            0 12px 24px rgba(219, 39, 119, 0.28);
    }

    .btn-outline-blue {

        border:
            1px solid #db2777;

        color: #db2777;

        background:
            rgba(255, 255, 255, 0.4);

        transition: 0.3s;
    }

    .btn-outline-blue:hover {

        background: #db2777;

        color: white;
    }

    /* ================= GLASS ================= */

    .glass {

        position: relative;

        overflow: hidden;

        background: var(--glass);

        backdrop-filter: blur(16px);

        border-radius: var(--radius);

        border:
            1px solid rgba(255, 255, 255, 0.22);

        transition: 0.3s;
    }

    .glass::before {

        content: '';

        position: absolute;

        top: -100%;
        left: -100%;

        width: 200%;
        height: 200%;

        background:
            linear-gradient(120deg,
                transparent,
                rgba(255, 255, 255, 0.18),
                transparent);

        transform: rotate(25deg);

        animation:
            shineMove 8s linear infinite;
    }

    /* ================= HERO ================= */

    .hero-box {

        padding: 90px 45px;

        position: relative;
    }

    .hero-title {

        font-size: 3rem;

        font-weight: 800;

        background:
            linear-gradient(90deg,
                #db2777,
                #f472b6,
                #f9a8d4,
                #db2777);

        background-size: 300%;

        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;

        animation:
            gradientText 8s linear infinite;
    }

    .hero-subtitle {

        color: var(--muted);

        font-size: 1.1rem;
    }

    /* ================= SEARCH ================= */

    .search-box {

        background:
            rgba(255, 255, 255, 0.75);

        backdrop-filter: blur(12px);

        border-radius: 999px;

        padding: 6px;

        box-shadow:
            0 10px 30px rgba(219, 39, 119, 0.08);
    }

    body.dark-mode .search-box {

        background:
            rgba(40, 10, 28, 0.72);
    }

    /* ================= FORM ================= */

    .form-control,
    .form-select {

        border-radius: 14px;

        border:
            1px solid rgba(244, 114, 182, 0.2);

        padding: 12px;

        background:
            rgba(255, 255, 255, 0.7);

        color: var(--text);
    }

    body.dark-mode .form-control,
    body.dark-mode .form-select {

        background:
            rgba(40, 10, 28, 0.72);

        color: white;
    }

    .form-control:focus,
    .form-select:focus {

        border-color: #f472b6;

        box-shadow:
            0 0 0 0.15rem rgba(244, 114, 182, 0.20);
    }

    /* ================= CARD ================= */

    .card-3d {

        position: relative;

        overflow: hidden;

        border-radius: 24px;

        background: var(--card);

        backdrop-filter: blur(12px);

        transition: 0.35s ease;

        animation:
            floatingCard 5s ease-in-out infinite;
    }

    .card-3d:hover {

        transform:
            translateY(-10px) rotateX(2deg) rotateY(-2deg);

        box-shadow:
            0 25px 45px rgba(219, 39, 119, 0.16);
    }

    /* ================= FILTER ================= */

    .filter-box {

        position: sticky;

        top: 100px;
    }

    /* ================= FOOTER ================= */

    footer {

        background:
            rgba(255, 255, 255, 0.45);

        backdrop-filter: blur(12px);

        border-top:
            1px solid rgba(255, 255, 255, 0.18);
    }

    body.dark-mode footer {

        background:
            rgba(40, 10, 28, 0.72);
    }

    /* ================= ANIMATION ================= */

    @keyframes spin {

        to {
            transform: rotate(360deg);
        }
    }

    @keyframes floatingBg {

        0% {
            transform: translate(0, 0) scale(1);
        }

        100% {
            transform: translate(80px, 50px) scale(1.1);
        }
    }

    @keyframes pulseMove {

        0% {
            transform: translate(0, 0);
        }

        100% {
            transform: translate(80px, -50px);
        }
    }

    @keyframes floatingCard {

        0% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-3px);
        }

        100% {
            transform: translateY(0);
        }
    }

    @keyframes gradientText {

        0% {
            background-position: 0%;
        }

        100% {
            background-position: 300%;
        }
    }

    @keyframes shineMove {

        0% {
            transform: translateX(-100%) rotate(25deg);
        }

        100% {
            transform: translateX(100%) rotate(25deg);
        }
    }

    @keyframes fadePage {

        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes particleMove {

        from {
            transform: translateY(100vh);
        }

        to {
            transform: translateY(-120vh);
        }
    }

    /* ================= RESPONSIVE ================= */

    /* ================= DARK MODE FULL FIX ================= */

    body.dark-mode {

        color: #fce7f3;
    }

    /* TEXT */

    body.dark-mode p,
    body.dark-mode span,
    body.dark-mode small,
    body.dark-mode label,
    body.dark-mode td,
    body.dark-mode th,
    body.dark-mode li {

        color: #fce7f3 !important;
    }

    /* MUTED */

    body.dark-mode .text-muted {

        color: #f9a8d4 !important;
    }

    /* HEADINGS */

    body.dark-mode h1,
    body.dark-mode h2,
    body.dark-mode h3,
    body.dark-mode h4,
    body.dark-mode h5,
    body.dark-mode h6 {

        color: white;
    }

    /* TABLE */

    body.dark-mode .table {

        color: #fce7f3;
    }

    body.dark-mode table {

        color: #fce7f3;
    }

    /* TABLE BORDER */

    body.dark-mode .table td,
    body.dark-mode .table th {

        border-color:
            rgba(255, 255, 255, 0.06);
    }

    /* TABLE HEAD */

    body.dark-mode .custom-table thead tr {

        background:
            rgba(244, 114, 182, 0.08);
    }

    /* INPUT */

    body.dark-mode .form-control,
    body.dark-mode .form-select {

        color: white !important;

        background:
            rgba(255, 255, 255, 0.04);

        border:
            1px solid rgba(244, 114, 182, 0.12);
    }

    /* PLACEHOLDER */

    body.dark-mode .form-control::placeholder {

        color: #f9a8d4;
    }

    /* OPTION */

    body.dark-mode option {

        background: #2b1020;

        color: white;
    }

    /* OFFCANVAS */

    body.dark-mode .offcanvas {

        background:
            rgba(25, 8, 18, 0.96);

        color: white;
    }

    /* NAV LINK */

    body.dark-mode .nav-link {

        color: #fce7f3 !important;
    }

    body.dark-mode .nav-link:hover {

        color: #f9a8d4 !important;
    }

    /* INPUT ICON */

    body.dark-mode .input-group-text {

        background: transparent;

        color: #f9a8d4;
    }

    /* SEARCH BOX */

    body.dark-mode .search-box {

        background:
            rgba(255, 255, 255, 0.04);
    }

    /* GLASS */

    body.dark-mode .glass {

        border:
            1px solid rgba(255, 255, 255, 0.04);
    }

    /* CARD */

    body.dark-mode .card-3d {

        background:
            rgba(40, 10, 28, 0.88);
    }

    /* FOOTER */

    body.dark-mode footer {

        border-top:
            1px solid rgba(255, 255, 255, 0.04);
    }

    /* DROPDOWN MENU */

    body.dark-mode .dropdown-menu {

        background:
            rgba(25, 8, 18, 0.96);

        border:
            1px solid rgba(255, 255, 255, 0.05);
    }

    /* MODAL */

    body.dark-mode .modal-content {

        background:
            rgba(25, 8, 18, 0.96);

        color: white;
    }

    /* CLOSE BUTTON */

    body.dark-mode .btn-close {

        filter: invert(1);
    }

    /* EMPTY STATE */

    body.dark-mode .empty-box h4 {

        color: white;
    }

    /* BADGE */

    body.dark-mode .badge {

        color: white;
    }

    /* SCROLLBAR */

    body.dark-mode ::-webkit-scrollbar {

        width: 10px;
    }

    body.dark-mode ::-webkit-scrollbar-track {

        background: #1a0b15;
    }

    body.dark-mode ::-webkit-scrollbar-thumb {

        background:
            linear-gradient(180deg,
                #db2777,
                #f472b6);

        border-radius: 999px;
    }

    @media(max-width:768px) {

        body {
            padding-top: 80px;
        }

        .hero-title {
            font-size: 2rem;
        }

        .hero-box {
            padding: 55px 20px;
        }

        .cursor-glow {
            display: none;
        }

        .navbar-brand {
            font-size: 1.1rem;
        }

        .hero-subtitle {
            font-size: 1rem;
        }
    }

    /* ================= MAINTENANCE OVERLAY ================= */

    #maintenance-overlay {

        position: fixed;

        inset: 0;

        width: 100vw;

        height: 100vh;

        background: rgba(15, 23, 42, 0.88);

        backdrop-filter: blur(10px);

        display: flex;

        align-items: center;

        justify-content: center;

        z-index: 999999;

    }

    .maintenance-card {

        background: white;

        padding: 48px 40px;

        border-radius: 24px;

        max-width: 520px;

        width: 90%;

        text-align: center;

        box-shadow: 0 25px 60px rgba(0, 0, 0, .25);

    }

    .maintenance-icon {

        width: 90px;

        height: 90px;

        margin: 0 auto 20px;

        border-radius: 50%;

        background: #FEF3C7;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 42px;

        color: #D97706;

    }

    .maintenance-card h2 {

        font-weight: 700;

        margin-bottom: 12px;

        color: #111827;

    }

    .maintenance-card p {

        color: #4B5563;

        margin-bottom: 8px;

        line-height: 1.6;

    }

    .maintenance-card small {

        color: #9CA3AF;

    }
    </style>

    @stack('styles')

</head>

<body>


    @if(
    $appSetting &&
    $appSetting->server_down &&
    !request()->is('login') &&
    (!auth()->check() || auth()->user()->role->name !== 'admin')
    )

    <div id="maintenance-overlay">

        <div class="maintenance-card">

            <div class="maintenance-icon">

                <i class="bi bi-exclamation-triangle-fill"></i>

            </div>

            <h2>Server Sedang Tahap Perbaikan</h2>

            <p>{{ $appSetting->maintenance_message }}</p>

            <small>Silakan coba kembali beberapa saat lagi.</small>

        </div>

    </div>

    @endif

    <!-- LOADER -->

    <div id="loader">

        <div class="loader-circle"></div>

    </div>

    <!-- BG -->

    <div class="bg-light-effect"></div>

    <!-- PARTICLES -->

    <div class="particles">

        @for($i = 0; $i < 25; $i++) <span class="particle" style="
                    left: {{ rand(0,100) }}%;
                    animation-duration: {{ rand(10,25) }}s;
                    animation-delay: {{ rand(0,10) }}s;
                ">
            </span>

            @endfor

    </div>

    <!-- CURSOR -->

    <div class="cursor-glow"></div>

    <!-- NAVBAR -->

    <nav class="navbar navbar-expand-lg navbar-custom fixed-top shadow-sm">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="/">

                <img src="{{ asset('images/logo-mua.png') }}" alt="Logo Nina Salon" class="navbar-logo">

                <div class="d-flex flex-column lh-1">

                    <span class="brand-title">
                        Nina Salon
                    </span>

                    <small class="brand-subtitle">
                        Linda MUA
                    </small>

                </div>

            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">

                <i class="bi bi-list fs-2 text-primary"></i>

            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navMenu">

                <ul class="navbar-nav align-items-center gap-2">

                    @auth

                    {{-- ================= DASHBOARD ================= --}}
                    <li class="nav-item">

                        <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active-nav' : '' }}">

                            Dashboard

                        </a>

                    </li>

                    {{-- ========================================================= --}}
                    {{-- ================= ADMIN PERMISSION ====================== --}}
                    {{-- ========================================================= --}}

                    @if(Auth::user()->hasPermission('manage_user'))

                    <li class="nav-item">

                        <a href="/admin/user" class="nav-link">

                            User

                        </a>

                    </li>

                    @endif

                    @if(Auth::user()->hasPermission('manage_role'))

                    <li class="nav-item">

                        <a href="/admin/role" class="nav-link">

                            Role

                        </a>

                    </li>

                    @endif

                    @if(Auth::user()->hasPermission('manage_permission'))

                    <li class="nav-item">

                        <a href="/admin/permission" class="nav-link">

                            Permission

                        </a>

                    </li>

                    @endif

                    @if(Auth::user()->hasPermission('manage_service'))

                    <li class="nav-item">

                        <a href="/admin/service" class="nav-link">

                            Service Admin

                        </a>

                    </li>

                    @endif

                    @if(Auth::user()->hasPermission('manage_category'))

                    <li class="nav-item">

                        <a href="/admin/category" class="nav-link">

                            Category Admin

                        </a>

                    </li>

                    @endif

                    @if(Auth::user()->hasPermission('view_reservation'))

                    <li class="nav-item">

                        <a href="/admin/reservation" class="nav-link">

                            Reservation

                        </a>

                    </li>

                    @endif

                    @if(Auth::user()->hasPermission('view_report'))

                    <li class="nav-item">

                        <a href="/admin/report" class="nav-link">

                            Report

                        </a>

                    </li>

                    @endif

                    {{-- ========================================================= --}}
                    {{-- ================= OWNER PERMISSION ====================== --}}
                    {{-- ========================================================= --}}

                    @if(Auth::user()->hasPermission('view_service'))

                    <li class="nav-item">

                        <a href="/owner/service" class="nav-link">

                            Owner Service

                        </a>

                    </li>

                    @endif

                    @if(Auth::user()->hasPermission('view_category'))

                    <li class="nav-item">

                        <a href="/owner/category" class="nav-link">

                            Owner Category

                        </a>

                    </li>

                    @endif

                    {{-- ========================================================= --}}
                    {{-- ================= LOGOUT ================================ --}}
                    {{-- ========================================================= --}}

                    <li class="nav-item">

                        <a href="/logout" class="btn btn-blue rounded-pill px-4">

                            Logout

                        </a>

                    </li>

                    @else

                    {{-- ================= LOGIN ================= --}}

                    <li class="nav-item">

                        <a href="/login" class="nav-link {{ request()->is('login') ? 'active-nav' : '' }}">

                            Login

                        </a>

                    </li>

                    {{-- ================= REGISTER ================= --}}

                    <li class="nav-item">

                        <a href="/register" class="btn btn-blue rounded-pill px-4">

                            Register

                        </a>

                    </li>

                    @endauth

                    {{-- ================= DARK MODE ================= --}}

                    <li class="nav-item">

                        <button class="theme-toggle" id="themeToggle">

                            <i class="bi bi-moon-stars-fill"></i>

                        </button>

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- CONTENT -->

    <main class="py-4">

        @yield('content')

    </main>

    <!-- FOOTER -->

    <footer class="text-center py-4 mt-5">

        <small class="text-muted">

            © 2026 Nina Salon

        </small>

    </footer>

    <!-- BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <!-- VANILLA TILT -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.8.1/vanilla-tilt.min.js"></script>

    <script>
    /* ================= LOADER ================= */

    window.addEventListener("load", () => {

        const loader =
            document.getElementById("loader");

        loader.style.opacity = "0";

        setTimeout(() => {

            loader.style.display = "none";

        }, 500);
    });

    /* ================= NAVBAR ================= */

    window.addEventListener("scroll", () => {

        const navbar =
            document.querySelector(".navbar");

        if (window.scrollY > 20) {

            navbar.classList.add("navbar-scrolled");

        } else {

            navbar.classList.remove("navbar-scrolled");
        }
    });

    /* ================= AOS ================= */

    AOS.init({

        duration: 900,

        once: true
    });

    /* ================= TILT ================= */

    VanillaTilt.init(
        document.querySelectorAll(".card-3d"), {

            max: 6,

            speed: 400,

            glare: true,

            "max-glare": 0.15
        });

    /* ================= DARK MODE ================= */

    const toggle =
        document.getElementById("themeToggle");

    if (localStorage.getItem("theme") === "dark") {

        document.body.classList.add("dark-mode");
    }

    toggle.addEventListener("click", () => {

        document.body.classList.toggle("dark-mode");

        if (document.body.classList.contains("dark-mode")) {

            localStorage.setItem("theme", "dark");

        } else {

            localStorage.setItem("theme", "light");
        }

    });

    /* ================= CURSOR GLOW ================= */

    document.addEventListener("mousemove", (e) => {

        const glow =
            document.querySelector(".cursor-glow");

        if (glow) {

            glow.style.left =
                e.clientX + "px";

            glow.style.top =
                e.clientY + "px";
        }

    });
    </script>

    @stack('scripts')

</body>

</html>