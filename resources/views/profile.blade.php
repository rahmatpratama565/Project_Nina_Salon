@extends('layouts.app')

@section('title','Profil Nina Salon')

@section('content')

<section class="profile-page py-5">

    <div class="container">

        <!-- BACK BUTTON -->

        <div class="mb-4">

            <a href="/" class="btn-back-home">

                <i class="bi bi-arrow-left me-2"></i>
                Kembali ke Beranda

            </a>

        </div>

        <!-- HERO -->

        <div class="profile-hero glass rounded-5 overflow-hidden mb-5">

            <div class="row align-items-center g-0">

                <!-- LEFT -->

                <div class="col-lg-7">

                    <div class="p-lg-5 p-4">

                        <span class="hero-badge-profile">

                            ✨ Premium Beauty Salon

                        </span>

                        <h1 class="fw-bold display-4 mt-4 mb-4">

                            Nina
                            <span class="text-pink">
                                Salon
                            </span>

                        </h1>

                        <p class="hero-desc">

                            Salon kecantikan premium yang menghadirkan
                            layanan makeup profesional untuk bridal,
                            wisuda, engagement, party, photoshoot,
                            dan berbagai momen spesial lainnya.

                        </p>

                        <!-- BUTTON -->

                        <div class="d-flex flex-wrap gap-3 mt-4">

                            @auth

                            <a href="/" class="btn-premium-profile">

                                <i class="bi bi-stars me-2"></i>
                                Lihat Semua Layanan

                            </a>

                            @else

                            <a href="/login" class="btn-premium-profile">

                                <i class="bi bi-stars me-2"></i>
                                Reservasi Sekarang

                            </a>

                            @endauth

                            <a href="#maps" class="btn-outline-profile">

                                <i class="bi bi-geo-alt me-2"></i>
                                Lihat Lokasi

                            </a>

                        </div>

                    </div>

                </div>

                <!-- RIGHT -->

                <div class="col-lg-5">

                    <img src="{{ asset('images/bg-home.jpg') }}" class="hero-profile-image" alt="Nina Salon">

                </div>

            </div>

        </div>

        <!-- ABOUT -->

        <div class="row g-4 mb-5">

            <!-- TENTANG -->

            <div class="col-lg-6">

                <div class="glass p-4 rounded-5 h-100">

                    <div class="section-icon mb-3">

                        <i class="bi bi-stars"></i>

                    </div>

                    <h3 class="fw-bold mb-3">
                        Tentang Kami
                    </h3>

                    <p class="text-muted mb-0">

                        Nina Salon hadir sejak tahun 2018 di Kota Palu dengan dedikasi menghadirkan layanan makeup
                        premium yang modern, elegan, dan profesional. Sebagai bagian dari komunitas MUA Sulawesi Tengah,
                        kami percaya bahwa kecantikan setiap wanita memiliki keunikan tersendiri yang layak dirias
                        dengan sentuhan terbaik untuk setiap momen berharga.

                    </p>

                </div>

            </div>

            <!-- OWNER -->

            <div class="col-lg-6">

                <div class="glass p-4 rounded-5 h-100">

                    <div class="section-icon mb-3">

                        <i class="bi bi-person-heart"></i>

                    </div>

                    <h3 class="fw-bold mb-4">
                        Owner & MUA
                    </h3>

                    <div class="d-flex align-items-center gap-4 flex-wrap">

                        <img src="{{ asset('images/bg-home.jpg') }}" width="100" height="100"
                            class="rounded-circle object-fit-cover shadow">

                        <div>

                            <h4 class="fw-bold mb-1">
                                Linda MUA
                            </h4>

                            <p class="text-pink fw-semibold mb-2">
                                Professional Makeup Artist
                            </p>

                            <p class="text-muted mb-0">

                                Berpengalaman menangani makeup bridal,
                                wisuda, engagement, hingga event premium.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- MAPS -->

        <div id="maps" class="glass p-4 rounded-5 mb-5">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>

                    <h3 class="fw-bold mb-1">
                        Lokasi Salon
                    </h3>

                    <p class="text-muted mb-0">
                        Temukan lokasi Nina Salon dengan mudah
                    </p>

                </div>

                <!-- BUTTON -->

                <a href="https://maps.app.goo.gl/BDayfnNZtFuUCK7u6"" target=" _blank" class="btn-premium-profile">

                    <i class="bi bi-geo-alt-fill me-2"></i>
                    Buka Google Maps

                </a>

            </div>

            <!-- MAPS EMBED -->

            <div class="ratio ratio-16x9 rounded-5 overflow-hidden shadow">

                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.31958331559!2d119.846128573959!3d-0.9059440990852826!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d8bed0fe44a1e09%3A0x1bd6b100cf2c070!2sNina%20salon!5e0!3m2!1sid!2sid!4v1779899736375!5m2!1sid!2sid"
                    style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>

            </div>

        </div>

        <!-- KEUNGGULAN -->

        <div class="row g-4 mb-5">

            <div class="col-md-4">

                <div class="glass p-4 rounded-5 text-center h-100 feature-box">

                    <div class="feature-icon">

                        <i class="bi bi-stars"></i>

                    </div>

                    <h5 class="fw-bold mt-4">
                        Makeup Premium
                    </h5>

                    <p class="text-muted mb-0">

                        Produk berkualitas dan hasil flawless
                        untuk semua momen spesial.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="glass p-4 rounded-5 text-center h-100 feature-box">

                    <div class="feature-icon">

                        <i class="bi bi-heart-fill"></i>

                    </div>

                    <h5 class="fw-bold mt-4">
                        Pelayanan Ramah
                    </h5>

                    <p class="text-muted mb-0">

                        Kepuasan pelanggan adalah prioritas
                        utama pelayanan kami.

                    </p>

                </div>

            </div>

            <div class="col-md-4">

                <div class="glass p-4 rounded-5 text-center h-100 feature-box">

                    <div class="feature-icon">

                        <i class="bi bi-award-fill"></i>

                    </div>

                    <h5 class="fw-bold mt-4">
                        Profesional
                    </h5>

                    <p class="text-muted mb-0">

                        Ditangani langsung oleh makeup artist
                        berpengalaman dan profesional.

                    </p>

                </div>

            </div>

        </div>

        <!-- SOCIAL MEDIA -->

        <div class="glass p-4 rounded-5 mb-5">

            <div class="text-center mb-4">

                <h3 class="fw-bold mb-2">
                    Follow & Contact Us
                </h3>

                <p class="text-muted mb-0">

                    Hubungi dan ikuti sosial media Nina Salon

                </p>

            </div>

            <div class="d-flex justify-content-center flex-wrap gap-3">

                <!-- INSTAGRAM -->

                <a href="https://www.instagram.com/lindah_977?igsh=bDFvb254OHl6anQz" target="_blank"
                    class="social-btn instagram-btn">

                    <i class="bi bi-instagram"></i>

                    Instagram

                </a>

                <!-- WHATSAPP -->

                <a href="https://wa.me/6282344652043" target="_blank" class="social-btn whatsapp-btn">

                    <i class="bi bi-whatsapp"></i>

                    WhatsApp

                </a>

            </div>

        </div>

        <!-- CTA -->

        <div class="glass p-lg-5 p-4 rounded-5 text-center">

            <h2 class="fw-bold mb-3">

                Siap Tampil Cantik?

            </h2>

            <p class="text-muted mb-4">

                Reservasi layanan makeup terbaik sekarang juga
                dan tampil memukau di setiap momen spesialmu.

            </p>

            @auth

            <a href="/" class="btn-premium-profile">

                <i class="bi bi-stars me-2"></i>
                Lihat Semua Layanan

            </a>

            @else

            <a href="/login" class="btn-premium-profile">

                <i class="bi bi-stars me-2"></i>
                Reservasi Sekarang

            </a>

            @endauth

        </div>

    </div>

</section>

<style>
/* =========================================================
   PROFILE PAGE
========================================================= */

.profile-page {

    background:
        linear-gradient(180deg,
            #fff 0%,
            #fff5fa 100%);
}

/* =========================================================
   GLASS
========================================================= */

.glass {

    background:
        rgba(255, 255, 255, .75);

    backdrop-filter: blur(16px);

    border:
        1px solid rgba(255, 255, 255, .35);

    box-shadow:
        0 10px 40px rgba(0, 0, 0, .08);
}

/* =========================================================
   BUTTON BACK
========================================================= */

.btn-back-home {

    display: inline-flex;

    align-items: center;

    text-decoration: none;

    padding: 12px 22px;

    border-radius: 999px;

    background: white;

    color: #db2777;

    font-weight: 600;

    border:
        1px solid rgba(219, 39, 119, .15);

    transition: .3s ease;
}

.btn-back-home:hover {

    background:
        linear-gradient(135deg,
            #ec4899,
            #db2777);

    color: white;

    transform: translateY(-2px);
}

/* =========================================================
   HERO
========================================================= */

.profile-hero {

    overflow: hidden;
}

.hero-profile-image {

    width: 100%;

    height: 100%;

    min-height: 520px;

    object-fit: cover;
}

.hero-badge-profile {

    display: inline-flex;

    padding: 10px 18px;

    border-radius: 999px;

    background:
        rgba(236, 72, 153, .10);

    color: #db2777;

    font-weight: 600;
}

.hero-desc {

    font-size: 18px;

    line-height: 1.9;

    color: #64748b;
}

.text-pink {

    color: #db2777;
}

/* =========================================================
   BUTTON
========================================================= */

.btn-premium-profile {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 14px 30px;

    border-radius: 999px;

    text-decoration: none;

    border: none;

    background:
        linear-gradient(135deg,
            #ec4899,
            #db2777);

    color: white;

    font-weight: 600;

    transition: .35s ease;
}

.btn-premium-profile:hover {

    transform:
        translateY(-3px);

    color: white;

    box-shadow:
        0 15px 35px rgba(236, 72, 153, .35);
}

.btn-outline-profile {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 14px 30px;

    border-radius: 999px;

    text-decoration: none;

    border:
        1px solid rgba(219, 39, 119, .15);

    color: #db2777;

    font-weight: 600;

    background: white;

    transition: .35s ease;
}

.btn-outline-profile:hover {

    background:
        #db2777;

    color: white;
}

/* =========================================================
   SECTION ICON
========================================================= */

.section-icon {

    width: 60px;

    height: 60px;

    border-radius: 20px;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(135deg,
            #ec4899,
            #db2777);

    color: white;

    font-size: 24px;
}

/* =========================================================
   FEATURE
========================================================= */

.feature-box {

    transition: .35s ease;
}

.feature-box:hover {

    transform:
        translateY(-8px);
}

.feature-icon {

    width: 80px;

    height: 80px;

    margin-inline: auto;

    border-radius: 24px;

    display: flex;

    align-items: center;

    justify-content: center;

    background:
        linear-gradient(135deg,
            #ec4899,
            #db2777);

    color: white;

    font-size: 32px;
}

/* =========================================================
   DARK MODE
========================================================= */

body.dark-mode .profile-page {

    background:
        linear-gradient(180deg,
            #14050d 0%,
            #1f0a16 100%);
}

body.dark-mode .glass {

    background:
        rgba(255, 255, 255, .05);

    border:
        1px solid rgba(255, 255, 255, .05);
}

body.dark-mode h1,
body.dark-mode h2,
body.dark-mode h3,
body.dark-mode h4,
body.dark-mode h5 {

    color: white;
}

body.dark-mode .text-muted {

    color:
        rgba(255, 255, 255, .65) !important;
}

body.dark-mode .btn-outline-profile {

    background:
        rgba(255, 255, 255, .05);

    color: white;
}

/* =========================================================
   SOCIAL BUTTON
========================================================= */

.social-btn {

    display: inline-flex;

    align-items: center;

    gap: 10px;

    padding: 15px 28px;

    border-radius: 999px;

    text-decoration: none;

    color: white;

    font-weight: 600;

    transition: .35s ease;
}

/* ICON */

.social-btn i {

    font-size: 20px;
}

/* INSTAGRAM */

.instagram-btn {

    background:
        linear-gradient(135deg,
            #833ab4,
            #fd1d1d,
            #fcb045);
}

.instagram-btn:hover {

    transform:
        translateY(-4px);

    color: white;

    box-shadow:
        0 15px 35px rgba(225, 48, 108, .35);
}

/* WHATSAPP */

.whatsapp-btn {

    background:
        linear-gradient(135deg,
            #25d366,
            #128c7e);
}

.whatsapp-btn:hover {

    transform:
        translateY(-4px);

    color: white;

    box-shadow:
        0 15px 35px rgba(37, 211, 102, .35);
}

/* =========================================================
   MOBILE
========================================================= */

@media(max-width:991px) {

    .hero-profile-image {

        min-height: 320px;
    }

    .hero-desc {

        font-size: 15px;
    }

    .btn-premium-profile,
    .btn-outline-profile {

        width: 100%;
    }

    .profile-hero .row {

        flex-direction: column-reverse;
    }

}
</style>

@endsection