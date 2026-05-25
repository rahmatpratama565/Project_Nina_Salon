<!-- resources/views/home.blade.php -->

@extends('layouts.app')

@section('title','Nina Salon')

@section('content')

<!-- ================= HERO ================= -->

<!-- ================= PREMIUM HERO ================= -->
<section class="hero-cinematic">

    <!-- ================= SLIDER ================= -->

    <div class="hero-slider">

        <div class="hero-slide active" style="background-image:url('{{ asset('images/bg-home.jpg') }}')">
        </div>

        <div class="hero-slide" style="background-image:url('{{ asset('images/bg2.jpg') }}')">
        </div>

        <div class="hero-slide" style="background-image:url('{{ asset('images/bg3.jpg') }}')">
        </div>

    </div>

    <!-- ================= OVERLAY ================= -->

    <div class="hero-overlay"></div>

    <!-- ================= GLOW ================= -->

    <div class="pink-glow glow-1"></div>
    <div class="pink-glow glow-2"></div>
    <div class="pink-glow glow-3"></div>

    <!-- ================= GLITTER ================= -->

    <div class="glitter glitter-1"></div>
    <div class="glitter glitter-2"></div>
    <div class="glitter glitter-3"></div>
    <div class="glitter glitter-4"></div>
    <div class="glitter glitter-5"></div>

    <!-- ================= CONTENT ================= -->

    <div class="container-fluid px-lg-5 px-4 hero-z">

        <div class="row align-items-center hero-full-row">

            <!-- ================= LEFT CONTENT ================= -->

            <div class="col-lg-7">

                <div class="hero-content">

                    <!-- BADGE -->

                    <span class="hero-badge">

                        ✨ By Nina Salon

                    </span>

                    <!-- TITLE -->

                    <h1 class="hero-title-premium">

                        Wujudkan
                        <span>Momen</span>
                        Cantikmu

                    </h1>

                    <!-- SUBTITLE -->

                    <p class="hero-subtitle-premium">

                        Tampilkan pesona terbaikmu di setiap momen spesial.
                        Makeup bridal premium, makeup wisuda,
                        makeup engagement, dan layanan kecantikan eksklusif
                        dari Nina Salon.

                    </p>

                    <!-- SEARCH -->

                    <form method="GET" class="mt-4">

                        <div class="hero-search-box">

                            <i class="bi bi-search search-icon"></i>

                            <input type="text" name="search" placeholder="Cari layanan make up premium...">

                            <button type="submit">

                                Cari Sekarang

                            </button>

                        </div>

                    </form>

                    <!-- BUTTONS -->

                    <div class="hero-buttons">

                        <a href="/login" class="btn-premium">

                            Explore Service

                        </a>
                    </div>

                    <!-- STATS -->

                    <div class="hero-stats">

                        <!-- CARD -->

                        <div class="stat-card-premium">

                            <h3>

                                {{ $services->count() }}+

                            </h3>

                            <p>

                                Layanan Premium

                            </p>

                        </div>

                        <!-- CARD -->

                        <div class="stat-card-premium">

                            <h3>

                                4.9★

                            </h3>

                            <p>

                                Customer Rating

                            </p>

                        </div>

                        <!-- CARD -->

                        <div class="stat-card-premium">

                            <h3>

                                100%

                            </h3>

                            <p>

                                Professional Artist

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ================= RIGHT IMAGE ================= -->

            <div class="col-lg-5 d-none d-lg-flex justify-content-end">

                <div class="hero-image-box">

                    <!-- FLOATING CARD -->

                    <div class="floating-card floating-card-1">

                        ✨ Premium Makeup

                    </div>

                    <!-- FLOATING CARD -->

                    <div class="floating-card floating-card-2">

                        💎 Nina Beauty

                    </div>

                    <!-- IMAGE -->

                    <img src="{{ asset('images/bg-home.jpg') }}" class="hero-image-premium" alt="Beauty Salon">

                </div>

            </div>

        </div>

    </div>

</section>

<!-- ================= CONTENT ================= -->

<div class="container py-4">

    <!-- MOBILE FILTER BUTTON -->

    <div class="d-lg-none mb-4">

        <button class="btn btn-blue rounded-pill px-4 py-3" data-bs-toggle="offcanvas" data-bs-target="#mobileFilter">

            <i class="bi bi-sliders2 me-2"></i>
            Filter Pencarian

        </button>

    </div>

    <div class="row g-4">

        <!-- ================= DESKTOP FILTER ================= -->

        <div class="col-lg-3 d-none d-lg-block">

            <div class="glass p-4 soft-shadow filter-box" data-aos="fade-right">

                @include('partials.filter')

            </div>

        </div>

        <!-- ================= MOBILE FILTER ================= -->

        <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileFilter">

            <div class="offcanvas-header border-bottom">

                <h5 class="fw-bold mb-0">

                    <i class="bi bi-sliders2 me-2"></i>
                    Filter

                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>

            </div>

            <div class="offcanvas-body">

                @include('partials.filter')

            </div>

        </div>

        <!-- ================= SERVICE ================= -->

        <div class="col-lg-9">

            <!-- TOP BAR -->

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3"
                data-aos="fade-up">

                <div>

                    <h3 class="fw-bold mb-1">

                        Layanan Make Up

                    </h3>

                    <p class="text-muted mb-0">

                        Temukan layanan terbaik untuk momen spesialmu

                    </p>

                </div>

                <!-- RESULT -->

                <div class="glass px-4 py-2 rounded-pill result-box">

                    <span class="fw-semibold text-primary">

                        {{ $services->count() }} layanan ditemukan

                    </span>

                </div>

            </div>

            <!-- CARD LIST -->

            <div class="row g-4">

                @forelse($services as $s)

                <div class="col-md-6 col-xl-4" data-aos="fade-up">

                    <!-- CARD -->

                    <div class="card border-0 card-3d h-100 service-card">

                        <!-- IMAGE -->

                        <div class="service-img position-relative overflow-hidden">

                            @if($s->image)

                            <img src="{{ asset('storage/'.$s->image) }}" class="w-100 h-100 object-fit-cover">

                            @else

                            <div class="d-flex align-items-center justify-content-center h-100 bg-light">

                                <span class="text-muted">

                                    No Image

                                </span>

                            </div>

                            @endif

                            <!-- OVERLAY -->

                            <div class="service-overlay"></div>

                            <!-- CATEGORY -->

                            <div class="position-absolute top-0 start-0 p-2">

                                <span class="badge category-badge">

                                    {{ $s->category->name ?? 'Tanpa kategori' }}

                                </span>

                            </div>

                            <!-- FAVORITE -->

                            <div class="position-absolute top-0 end-0 p-2">

                                <a href="/favorite/{{ $s->id }}"
                                    class="favorite-btn d-flex align-items-center justify-content-center">

                                    <i class="bi bi-heart-fill"></i>

                                </a>

                            </div>

                            <!-- RATING -->

                            @php
                            $avg = round($s->reviews->avg('rating'),1);
                            @endphp

                            <div class="position-absolute bottom-0 start-0 p-2">

                                <div class="rating-box">

                                    ⭐ {{ $avg ?? '0.0' }}

                                    <small>

                                        ({{ $s->reviews->count() }})

                                    </small>

                                </div>

                            </div>

                        </div>

                        <!-- BODY -->

                        <div class="card-body d-flex flex-column p-3">

                            <!-- TITLE -->

                            <h5 class="fw-bold mb-2 service-title">

                                {{ $s->name }}

                            </h5>

                            <!-- PRICE -->

                            <div class="d-flex align-items-center justify-content-between mb-3">

                                <div>

                                    <small class="text-muted d-block">

                                        Harga mulai

                                    </small>

                                    <h5 class="price-text mb-0 fw-bold">

                                        Rp {{ number_format($s->price, 0, ',', '.') }}

                                    </h5>

                                </div>

                                <!-- ICON -->

                                <div class="service-icon">

                                    <i class="bi bi-stars"></i>

                                </div>

                            </div>

                            <!-- BUTTON -->

                            <div class="mt-auto">

                                @auth

                                <!-- DETAIL -->

                                <a href="/service/{{ $s->id }}"
                                    class="btn btn-blue w-100 rounded-pill py-2 fw-semibold">

                                    <i class="bi bi-eye-fill me-2"></i>
                                    Lihat Detail

                                </a>

                                @else

                                <!-- PREMIUM LOGIN BUTTON -->

                                <a href="/login" class="btn login-booking-btn w-100 rounded-pill py-2 fw-semibold">

                                    <i class="bi bi-stars me-2"></i>

                                    Start Your Beauty Experience

                                </a>

                                @endauth

                            </div>

                        </div>

                    </div>

                </div>

                @empty

                <!-- EMPTY -->

                <div class="col-12">

                    <div class="glass p-5 text-center soft-shadow" data-aos="zoom-in">

                        <div class="mb-4">

                            <i class="bi bi-search text-primary" style="font-size:4rem;"></i>

                        </div>

                        <h4 class="fw-bold mb-3">

                            Tidak ada layanan ditemukan

                        </h4>

                        <p class="text-muted mb-4">

                            Coba gunakan kata kunci atau filter lainnya

                        </p>

                        <a href="/" class="btn btn-blue rounded-pill px-4 py-3">

                            Reset Pencarian

                        </a>

                    </div>

                </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

<!-- ================= EXTRA STYLE ================= -->

<style>
/* ================= LOGIN BOOKING BUTTON ================= */

.login-booking-btn {

    position: relative;

    overflow: hidden;

    background:
        linear-gradient(135deg,
            rgba(219, 39, 119, 0.12),
            rgba(244, 114, 182, 0.18));

    border:
        1px solid rgba(244, 114, 182, 0.25);

    color: #db2777;

    backdrop-filter: blur(12px);

    transition: 0.35s ease;

    box-shadow:
        0 8px 18px rgba(219, 39, 119, 0.08);
}

/* SHINE EFFECT */

.login-booking-btn::before {

    content: '';

    position: absolute;

    top: -100%;
    left: -100%;

    width: 200%;
    height: 200%;

    background:
        linear-gradient(120deg,
            transparent,
            rgba(255, 255, 255, 0.25),
            transparent);

    transform: rotate(25deg);

    transition: 0.6s;
}

.login-booking-btn:hover::before {

    left: 100%;
}

/* HOVER */

.login-booking-btn:hover {

    transform:
        translateY(-2px) scale(1.01);

    color: white;

    background:
        linear-gradient(135deg,
            #db2777,
            #f472b6);

    box-shadow:
        0 14px 28px rgba(219, 39, 119, 0.18);
}

/* ICON */

.login-booking-btn i {

    transition: 0.3s;
}

.login-booking-btn:hover i {

    transform:
        rotate(12deg) scale(1.15);
}

/* DARK MODE */

body.dark-mode .login-booking-btn {

    background:
        rgba(255, 255, 255, 0.05);

    color: #f9a8d4;

    border:
        1px solid rgba(244, 114, 182, 0.15);
}

body.dark-mode .login-booking-btn:hover {

    background:
        linear-gradient(135deg,
            #db2777,
            #f472b6);

    color: white;
}

/* =========================================================
   PREMIUM CINEMATIC HERO
========================================================= */

.hero-cinematic {

    position: relative;

    min-height: 100vh;

    overflow: hidden;

    background: #000;

    display: flex;

    align-items: center;
}

/* =========================================================
   SLIDER
========================================================= */

.hero-slider {

    position: absolute;

    inset: 0;

    z-index: 1;
}

.hero-slide {

    position: absolute;

    inset: 0;

    background-size: cover;

    background-position: center center;

    background-repeat: no-repeat;

    opacity: 0;

    transition: opacity 1.5s ease;

    transform: scale(1);

    animation: zoomHero 15s infinite linear;
}

.hero-slide.active {

    opacity: 1;
}

/* =========================================================
   ZOOM ANIMATION
========================================================= */

@keyframes zoomHero {

    from {

        transform: scale(1);
    }

    to {

        transform: scale(1.08);
    }
}

/* =========================================================
   OVERLAY
========================================================= */

.hero-overlay {

    position: absolute;

    inset: 0;

    background:
        linear-gradient(90deg,
            rgba(0, 0, 0, 0.82) 0%,
            rgba(0, 0, 0, 0.55) 45%,
            rgba(236, 72, 153, 0.18) 100%);

    z-index: 2;
}

/* =========================================================
   CONTENT LAYER
========================================================= */

.hero-z {

    position: relative;

    z-index: 5;
}

/* =========================================================
   HERO ROW
========================================================= */

.hero-full-row {

    min-height: 100vh;

    padding:
        120px 4vw 80px;
}

/* =========================================================
   HERO CONTENT
========================================================= */

.hero-content {

    max-width: 760px;

    padding-right: 40px;

    color: white;
}

/* =========================================================
   BADGE
========================================================= */

.hero-badge {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 12px 22px;

    border-radius: 999px;

    background:
        rgba(255, 255, 255, 0.08);

    border:
        1px solid rgba(255, 255, 255, 0.10);

    backdrop-filter: blur(16px);

    color: #f9a8d4;

    font-size: 14px;

    font-weight: 600;

    margin-bottom: 30px;

    box-shadow:
        0 10px 30px rgba(0, 0, 0, 0.18);
}

/* =========================================================
   TITLE
========================================================= */

.hero-title-premium {

    font-size:
        clamp(58px, 7vw, 110px);

    line-height: .92;

    font-weight: 900;

    letter-spacing: -4px;

    margin-bottom: 28px;

    color: white;
}

.hero-title-premium span {

    color: #ec4899;

    text-shadow:
        0 0 30px rgba(236, 72, 153, 0.55);
}

/* =========================================================
   SUBTITLE
========================================================= */

.hero-subtitle-premium {

    font-size: 21px;

    line-height: 1.9;

    max-width: 650px;

    color: rgba(255, 255, 255, 0.78);

    margin-bottom: 35px;
}

/* =========================================================
   SEARCH BOX
========================================================= */

.hero-search-box {

    display: flex;

    align-items: center;

    gap: 15px;

    max-width: 700px;

    background:
        rgba(255, 255, 255, 0.10);

    border:
        1px solid rgba(255, 255, 255, 0.10);

    backdrop-filter: blur(16px);

    border-radius: 999px;

    padding: 12px 14px;

    box-shadow:
        0 15px 40px rgba(0, 0, 0, 0.18);
}

/* =========================================================
   SEARCH ICON
========================================================= */

.search-icon {

    color: #ec4899;

    font-size: 22px;

    margin-left: 12px;
}

/* =========================================================
   SEARCH INPUT
========================================================= */

.hero-search-box input {

    flex: 1;

    background: transparent;

    border: none;

    outline: none;

    color: white;

    font-size: 16px;
}

.hero-search-box input::placeholder {

    color: rgba(255, 255, 255, 0.55);
}

/* =========================================================
   SEARCH BUTTON
========================================================= */

.hero-search-box button {

    border: none;

    padding: 15px 28px;

    border-radius: 999px;

    background:
        linear-gradient(135deg,
            #ec4899,
            #db2777);

    color: white;

    font-weight: 700;

    transition: .35s;

    white-space: nowrap;
}

.hero-search-box button:hover {

    transform:
        translateY(-3px);

    box-shadow:
        0 18px 40px rgba(236, 72, 153, 0.35);
}

/* =========================================================
   BUTTONS
========================================================= */

.hero-buttons {

    display: flex;

    gap: 18px;

    margin-top: 35px;
}

.btn-premium,
.btn-outline-premium {

    padding: 15px 34px;

    border-radius: 999px;

    text-decoration: none;

    font-weight: 700;

    transition: .35s;
}

.btn-premium {

    background:
        linear-gradient(135deg,
            #ec4899,
            #db2777);

    color: white;

    box-shadow:
        0 15px 35px rgba(236, 72, 153, 0.28);
}

.btn-outline-premium {

    border:
        1px solid rgba(255, 255, 255, 0.15);

    background:
        rgba(255, 255, 255, 0.06);

    backdrop-filter: blur(12px);

    color: white;
}

.btn-premium:hover,
.btn-outline-premium:hover {

    transform:
        translateY(-4px);

    color: white;
}

/* =========================================================
   STATS
========================================================= */

.hero-stats {

    display: flex;

    flex-wrap: wrap;

    gap: 20px;

    margin-top: 60px;
}

.stat-card-premium {

    min-width: 180px;

    padding: 24px 28px;

    border-radius: 30px;

    background:
        rgba(255, 255, 255, 0.08);

    border:
        1px solid rgba(255, 255, 255, 0.08);

    backdrop-filter: blur(18px);

    box-shadow:
        0 12px 35px rgba(0, 0, 0, 0.14);

    transition: .35s;
}

.stat-card-premium:hover {

    transform:
        translateY(-6px);
}

.stat-card-premium h3 {

    font-size: 36px;

    font-weight: 800;

    color: #f472b6;

    margin-bottom: 5px;
}

.stat-card-premium p {

    margin: 0;

    color: rgba(255, 255, 255, 0.65);
}

/* =========================================================
   HERO IMAGE
========================================================= */

.hero-image-box {

    position: relative;

    display: flex;

    justify-content: flex-end;

    align-items: center;

    height: 100%;
}

.hero-image-premium {

    width: 100%;

    max-width: 580px;

    height: 760px;

    object-fit: cover;

    border-radius: 45px;

    border:
        1px solid rgba(255, 255, 255, 0.08);

    box-shadow:
        0 40px 90px rgba(0, 0, 0, 0.5);

    animation:
        floatHero 6s ease-in-out infinite;
}

/* =========================================================
   FLOAT ANIMATION
========================================================= */

@keyframes floatHero {

    0%,
    100% {

        transform: translateY(0px);
    }

    50% {

        transform: translateY(-12px);
    }
}

/* =========================================================
   FLOATING CARDS
========================================================= */

.floating-card {

    position: absolute;

    padding: 14px 22px;

    border-radius: 20px;

    background:
        rgba(255, 255, 255, 0.10);

    border:
        1px solid rgba(255, 255, 255, 0.08);

    backdrop-filter: blur(18px);

    color: white;

    font-weight: 600;

    box-shadow:
        0 15px 40px rgba(0, 0, 0, 0.18);

    animation:
        floatCard 5s ease-in-out infinite;
}

.floating-card-1 {

    top: 60px;

    left: 0;
}

.floating-card-2 {

    bottom: 60px;

    right: 0;
}

@keyframes floatCard {

    0%,
    100% {

        transform: translateY(0px);
    }

    50% {

        transform: translateY(-10px);
    }
}

/* =========================================================
   GLOW EFFECT
========================================================= */

.pink-glow {

    position: absolute;

    border-radius: 50%;

    filter: blur(120px);

    z-index: 2;

    opacity: .35;
}

.glow-1 {

    width: 320px;
    height: 320px;

    background: #ec4899;

    top: -120px;
    left: -120px;
}

.glow-2 {

    width: 380px;
    height: 380px;

    background: #db2777;

    top: 150px;
    right: -120px;
}

.glow-3 {

    width: 260px;
    height: 260px;

    background: #f472b6;

    bottom: -120px;
    left: 30%;
}

/* =========================================================
   GLITTER
========================================================= */

.glitter {

    position: absolute;

    width: 6px;

    height: 6px;

    border-radius: 50%;

    background: white;

    z-index: 3;

    animation:
        glitter 5s infinite ease-in-out;
}

.glitter-1 {
    top: 20%;
    left: 10%;
}

.glitter-2 {
    top: 40%;
    left: 80%;
}

.glitter-3 {
    top: 70%;
    left: 20%;
}

.glitter-4 {
    top: 30%;
    left: 60%;
}

.glitter-5 {
    top: 80%;
    left: 75%;
}

@keyframes glitter {

    0%,
    100% {

        opacity: .2;

        transform: scale(1);
    }

    50% {

        opacity: 1;

        transform: scale(2);
    }
}

/* =========================================================
   MOBILE
========================================================= */

@media(max-width:991px) {

    /* HERO */

    .hero-cinematic {

        min-height: auto;

        padding:
            110px 0 70px;
    }

    /* ROW */

    .hero-full-row {

        min-height: auto;

        padding:
            20px 10px;
    }

    /* CONTENT */

    .hero-content {

        max-width: 100%;

        padding-right: 0;

        text-align: center;
    }

    /* BADGE */

    .hero-badge {

        margin-inline: auto;

        font-size: 13px;

        padding:
            10px 16px;
    }

    /* TITLE */

    .hero-title-premium {

        font-size:
            clamp(42px, 10vw, 58px);

        line-height: 1.05;

        letter-spacing: -2px;

        margin-bottom: 20px;
    }

    /* SUBTITLE */

    .hero-subtitle-premium {

        font-size: 15px;

        line-height: 1.8;

        margin-inline: auto;

        margin-bottom: 30px;

        max-width: 100%;
    }

    /* SEARCH */

    .hero-search-box {

        flex-direction: column;

        align-items: stretch;

        border-radius: 28px;

        padding: 18px;

        gap: 15px;

        max-width: 100%;
    }

    .hero-search-box input {

        width: 100%;

        text-align: center;

        font-size: 15px;
    }

    .hero-search-box button {

        width: 100%;

        padding: 14px;
    }

    .search-icon {

        display: none;
    }

    /* BUTTON */

    .hero-buttons {

        flex-direction: column;

        gap: 14px;

        margin-top: 25px;
    }

    .btn-premium,
    .btn-outline-premium {

        width: 100%;

        text-align: center;
    }

    /* STATS */

    .hero-stats {

        display: grid;

        grid-template-columns: 1fr;

        gap: 15px;

        margin-top: 35px;
    }

    .stat-card-premium {

        width: 100%;

        min-width: auto;

        padding:
            20px;
    }

    .stat-card-premium h3 {

        font-size: 28px;
    }

    /* IMAGE */

    .hero-image-box {

        margin-top: 50px;

        justify-content: center;
    }

    .hero-image-premium {

        width: 100%;

        max-width: 100%;

        height: 420px;

        border-radius: 30px;

        object-fit: cover;
    }

    /* FLOAT CARD */

    .floating-card {

        display: none;
    }

    /* GLOW */

    .pink-glow {

        opacity: .18;
    }

    /* GLITTER */

    .glitter {

        display: none;
    }
}
</style>

<script>
const slides = document.querySelectorAll('.hero-slide');

let current = 0;

setInterval(() => {

    slides[current].classList.remove('active');

    current = (current + 1) % slides.length;

    slides[current].classList.add('active');

}, 5000);
</script>

@endsection