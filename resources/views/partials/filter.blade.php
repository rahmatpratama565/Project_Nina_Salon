<!-- resources/views/partials/filter.blade.php -->

<!-- TITLE -->

<div class="d-flex align-items-center justify-content-between mb-4">

    <h5 class="fw-bold text-primary mb-0">

        <i class="bi bi-sliders2 me-2"></i>
        Filter

    </h5>

    <span class="badge bg-primary rounded-pill px-3 py-2">

        {{ $services->count() }}

    </span>

</div>

<!-- FORM -->

<form method="GET">

    <!-- SEARCH -->

    <div class="mb-4">

        <label class="fw-semibold mb-2 text-secondary">

            Cari Cepat

        </label>

        <div class="input-group">

            <span class="input-group-text bg-transparent border-0">

                <i class="bi bi-search text-primary"></i>

            </span>

            <input type="text" name="search" class="form-control border-0 shadow-none bg-transparent"
                placeholder="Search...">

        </div>

    </div>

    <hr>

    <!-- CATEGORY -->

    <div class="mb-4">

        <label class="fw-semibold mb-2 text-secondary">

            Kategori

        </label>

        <select name="category" class="form-select">

            <option value="">
                Semua Kategori
            </option>

            @foreach($categories as $c)

            <option value="{{ $c->id }}">

                {{ $c->name }}

            </option>

            @endforeach

        </select>

    </div>

    <!-- PRICE -->

    <div class="mb-4">

        <label class="fw-semibold mb-2 text-secondary">

            Harga Maksimal

        </label>

        <div class="input-group">

            <span class="input-group-text bg-transparent">

                Rp

            </span>

            <input type="number" name="price" class="form-control" placeholder="500000">

        </div>

    </div>

    <!-- BUTTON -->

    <button class="btn btn-blue w-100 rounded-pill py-3 fw-semibold">

        <i class="bi bi-funnel-fill me-2"></i>
        Terapkan Filter

    </button>

</form>