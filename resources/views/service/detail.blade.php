@extends('layouts.app')

@section('title','Detail Service')

@section('content')

<div class="container py-5">

    <!-- ================= DETAIL SERVICE ================= -->

    <div class="glass p-4 p-lg-5 soft-shadow mb-5">

        <div class="row align-items-center g-5">

            <!-- IMAGE -->
            <div class="col-lg-6">

                @if($service->image)

                <div class="position-relative overflow-hidden rounded-4">

                    <img src="{{ asset('storage/'.$service->image) }}"
                        class="img-fluid w-100 rounded-4 shadow-sm object-fit-cover"
                        style="height: 500px; object-fit: cover;">

                </div>

                @else

                <div class="bg-light rounded-4 d-flex align-items-center justify-content-center" style="height:500px;">

                    <div class="text-center">

                        <i class="bi bi-image text-muted" style="font-size: 4rem;"></i>

                        <p class="text-muted mt-3 mb-0">
                            No Image
                        </p>

                    </div>

                </div>

                @endif

            </div>

            <!-- INFO -->
            <div class="col-lg-6">

                <!-- CATEGORY -->
                <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill mb-3">

                    {{ $service->category->name ?? '-' }}

                </span>

                <!-- TITLE -->
                <h2 class="fw-bold mb-3">

                    {{ $service->name }}

                </h2>

                <!-- PRICE -->
                <h3 class="price-text mb-4">

                    Rp {{ number_format($service->price,0,',','.') }}

                </h3>

                <!-- DESCRIPTION -->
                <div class="glass p-4 mb-4 border-0">

                    <h6 class="fw-bold mb-3 text-primary">
                        <i class="bi bi-card-text me-2"></i>
                        Deskripsi
                    </h6>

                    <p class="text-muted mb-0 lh-lg">

                        {{ $service->description }}

                    </p>

                </div>

                <!-- RATING -->
                @php
                $avg = round($service->reviews->avg('rating'),1);
                @endphp

                <div class="d-flex align-items-center gap-3 mb-4">

                    <div class="badge bg-warning text-dark px-3 py-2 rounded-pill">

                        ⭐ {{ $avg ?? '0.0' }}

                    </div>

                    <small class="text-muted">

                        {{ $service->reviews->count() }} Review Pelanggan

                    </small>

                </div>

                <!-- BUTTON -->
                <div class="d-grid gap-3">

                    @auth

                    <a href="/reservation/create/{{ $service->id }}" class="btn btn-blue py-3 rounded-pill fw-semibold">


                        <i class="bi bi-calendar-check-fill me-2"></i>
                        Reservasi Sekarang

                    </a>

                    <a href="/favorite/{{ $service->id }}" class="btn btn-outline-blue py-3 rounded-pill fw-semibold">

                        ❤️ Tambah ke Favorite

                    </a>

                    @else

                    <a href="/login" class="btn btn-secondary py-3 rounded-pill fw-semibold">

                        Login untuk Reservasi

                    </a>

                    @endauth

                    <!-- BACK BUTTON -->
                    <a href="/" class="btn btn-light border py-3 rounded-pill fw-semibold">

                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali ke Home

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- ================= REVIEW SECTION ================= -->

    <div class="glass p-4 p-lg-5 soft-shadow mb-5">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4 class="fw-bold text-primary mb-0">

                <i class="bi bi-chat-left-text-fill me-2"></i>
                Review Pelanggan

            </h4>

            <span class="badge bg-primary rounded-pill px-3 py-2">

                {{ $service->reviews->count() }} Review

            </span>

        </div>

        @forelse($service->reviews as $r)

        <div class="card border-0 shadow-sm rounded-4 mb-3">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-start mb-3">

                    <div>

                        <h6 class="fw-bold mb-1">

                            <i class="bi bi-person-circle text-primary me-2"></i>

                            {{ $r->user->name ?? 'User' }}

                        </h6>

                        <small class="text-muted">

                            Pelanggan

                        </small>

                    </div>

                    <div class="badge bg-warning text-dark px-3 py-2 rounded-pill">

                        ⭐ {{ $r->rating }}

                    </div>

                </div>

                <p class="text-muted mb-0 lh-lg">

                    {{ $r->comment }}

                </p>

                @auth

                @if(Auth::id() == $r->user_id)

                <div class="d-flex gap-2 mt-3">

                    <!-- EDIT BUTTON -->

                    <button class="btn btn-sm btn-warning rounded-pill" data-bs-toggle="collapse"
                        data-bs-target="#editReview{{ $r->id }}">

                        <i class="bi bi-pencil-fill"></i>
                        Edit

                    </button>

                    <!-- DELETE -->

                    <form action="/review/{{ $r->id }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Hapus review ini?')"
                            class="btn btn-sm btn-danger rounded-pill">

                            <i class="bi bi-trash-fill"></i>
                            Hapus

                        </button>

                    </form>

                </div>

                <!-- EDIT FORM -->

                <div class="collapse mt-4" id="editReview{{ $r->id }}">

                    <form action="/review/{{ $r->id }}" method="POST">

                        @csrf
                        @method('PUT')

                        <!-- RATING -->

                        <div class="mb-3">

                            <label class="fw-semibold mb-2">

                                Rating

                            </label>

                            <select name="rating" class="form-select">

                                <option value="5" {{ $r->rating == 5 ? 'selected' : '' }}>
                                    ⭐⭐⭐⭐⭐
                                </option>

                                <option value="4" {{ $r->rating == 4 ? 'selected' : '' }}>
                                    ⭐⭐⭐⭐
                                </option>

                                <option value="3" {{ $r->rating == 3 ? 'selected' : '' }}>
                                    ⭐⭐⭐
                                </option>

                                <option value="2" {{ $r->rating == 2 ? 'selected' : '' }}>
                                    ⭐⭐
                                </option>

                                <option value="1" {{ $r->rating == 1 ? 'selected' : '' }}>
                                    ⭐
                                </option>

                            </select>

                        </div>

                        <!-- COMMENT -->

                        <div class="mb-3">

                            <textarea name="comment" rows="4" class="form-control">{{ $r->comment }}</textarea>

                        </div>

                        <!-- BUTTON -->

                        <button class="btn btn-blue rounded-pill px-4">

                            <i class="bi bi-check-circle-fill me-2"></i>
                            Update Review

                        </button>

                    </form>

                </div>

                @endif

                @endauth

            </div>

        </div>

        @empty

        <div class="text-center py-5">

            <i class="bi bi-chat-square-text text-muted" style="font-size: 4rem;"></i>

            <h5 class="mt-4 text-muted">

                Belum ada review

            </h5>

            <p class="text-muted">

                Jadilah pelanggan pertama yang memberikan review

            </p>

        </div>

        @endforelse

    </div>

    <!-- ================= FORM REVIEW ================= -->

    @auth

    <div class="glass p-4 p-lg-5 soft-shadow">

        <h4 class="fw-bold text-primary mb-4">

            <i class="bi bi-pencil-square me-2"></i>
            Tambah Review

        </h4>

        <form action="/review" method="POST">

            @csrf

            <input type="hidden" name="service_id" value="{{ $service->id }}">

            <!-- RATING -->

            <div class="mb-4">

                <label class="fw-semibold mb-2">
                    Rating
                </label>

                <select name="rating" class="form-select" required>

                    <option value="">
                        Pilih Rating
                    </option>

                    <option value="5">
                        ⭐⭐⭐⭐⭐
                    </option>

                    <option value="4">
                        ⭐⭐⭐⭐
                    </option>

                    <option value="3">
                        ⭐⭐⭐
                    </option>

                    <option value="2">
                        ⭐⭐
                    </option>

                    <option value="1">
                        ⭐
                    </option>

                </select>

            </div>

            <!-- COMMENT -->

            <div class="mb-4">

                <label class="fw-semibold mb-2">
                    Komentar
                </label>

                <textarea name="comment" class="form-control" rows="5"
                    placeholder="Tulis pengalaman kamu menggunakan layanan ini..."></textarea>

            </div>

            <!-- BUTTON -->

            <button class="btn btn-blue w-100 py-3 rounded-pill fw-semibold">

                <i class="bi bi-send-fill me-2"></i>
                Kirim Review

            </button>

        </form>

    </div>

    @endauth

</div>

@endsection