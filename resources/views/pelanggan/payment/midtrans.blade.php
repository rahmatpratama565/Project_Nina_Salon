@extends('layouts.app')

@section('title','Pembayaran Midtrans')

@section('content')

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-7">

            <div class="glass booking-card p-5 text-center position-relative overflow-hidden">

                {{-- Background Glow --}}
                <div class="booking-glow"></div>

                {{-- Icon --}}
                <div class="booking-icon mx-auto mb-4">

                    <i class="bi bi-credit-card-fill"></i>

                </div>

                {{-- Title --}}
                <h2 class="fw-bold text-primary mb-3">

                    Pembayaran Midtrans

                </h2>

                <p class="text-muted mb-4">

                    Klik tombol di bawah untuk melanjutkan pembayaran.

                </p>

                {{-- Detail --}}
                <div class="service-box text-start p-4 mb-4">

                    <div class="row">

                        <div class="col-6">

                            <small class="text-muted">

                                Layanan

                            </small>

                            <div class="fw-semibold">

                                {{ $payment->reservation->service->name }}

                            </div>

                        </div>

                        <div class="col-6 text-end">

                            <small class="text-muted">

                                Total Bayar

                            </small>

                            <div class="fw-bold text-primary">

                                Rp
                                {{ number_format(
                                    $payment->payment_type=='full'
                                        ? $payment->total_amount
                                        : $payment->dp_amount,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Button --}}
                <button id="pay-button" class="btn btn-primary btn-lg rounded-pill px-5">

                    <i class="bi bi-wallet2 me-2"></i>

                    Bayar Sekarang

                </button>

                @if(app()->environment('local'))

                <div class="mt-3">

                    <a href="{{ route('payment.simulate-success', $payment->id) }}"
                        class="btn btn-success btn-lg rounded-pill px-5">

                        <i class="bi bi-check-circle-fill me-2"></i>

                        Simulasi Pembayaran Berhasil

                    </a>

                </div>

                @endif

                <div class="mt-4">

                    <a href="{{ route('payment.detail',$payment->reservation_id) }}"
                        class="btn btn-light border rounded-pill px-4">

                        Kembali

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')

<style>
.booking-card {

    border-radius: 30px;

    backdrop-filter: blur(18px);

    border: 1px solid rgba(255, 255, 255, .12);

}

.booking-glow {

    position: absolute;

    width: 250px;

    height: 250px;

    right: -120px;

    top: -120px;

    border-radius: 50%;

    background: radial-gradient(rgba(59, 130, 246, .18),
            transparent 70%);

}

.booking-icon {

    width: 90px;

    height: 90px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: auto;

    border-radius: 50%;

    font-size: 38px;

    color: white;

    background: linear-gradient(135deg,
            #2563eb,
            #1d4ed8);

    box-shadow: 0 15px 35px rgba(37, 99, 235, .25);

}

.service-box {

    border-radius: 20px;

    background: rgba(255, 255, 255, .45);

    backdrop-filter: blur(12px);

}
</style>

@endpush

@push('scripts')

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
</script>

<script>
document
    .getElementById('pay-button')
    .addEventListener('click', function() {

        snap.pay("{{ $snapToken }}", {

            onSuccess: function(result) {

                console.log(result);
                alert("SUCCESS");

                window.location.href =
                    "{{ route('payment.success',$payment->reservation_id) }}";

            },

            onPending: function(result) {

                console.log(result);
                alert("PENDING");

                window.location.href =
                    "{{ route('payment.detail',$payment->reservation_id) }}";

            },

            onError: function(result) {

                console.log(result);
                alert("ERROR");

                window.location.href =
                    "{{ route('payment.failed',$payment->reservation_id) }}";

            },

            onClose: function() {

                alert("CLOSE");

            }

        });

    });
</script>

@endpush