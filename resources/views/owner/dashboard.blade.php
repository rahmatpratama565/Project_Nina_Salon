@extends('layouts.owner')

@section('title','Dashboard')

@section('content')

<div class="space-y-6 md:space-y-8">

    <!-- ================= HERO ================= -->

    <section class="relative overflow-hidden
        rounded-[28px] md:rounded-[34px]
        bg-gradient-to-br
        from-slate-900 via-slate-800 to-blue-900
        p-5 md:px-10 md:py-10
        shadow-[0_20px_60px_rgba(15,23,42,0.25)]">

        <!-- BLUR -->

        <div class="absolute -top-20 -right-10
            w-52 h-52 md:w-72 md:h-72
            bg-blue-500/20 rounded-full blur-3xl">
        </div>

        <div class="absolute -bottom-20 left-10
            w-52 h-52 md:w-72 md:h-72
            bg-indigo-500/10 rounded-full blur-3xl">
        </div>

        <!-- CONTENT -->

        <div class="relative z-10
            flex flex-col
            2xl:flex-row
            gap-6 md:gap-8
            justify-between">

            <!-- LEFT -->

            <div class="max-w-2xl">

                <p class="text-blue-300
                    text-sm md:text-base
                    font-semibold
                    mb-3 tracking-wide">

                    OWNER DASHBOARD

                </p>

                <h1 class="text-3xl md:text-5xl
                    font-extrabold
                    text-white
                    leading-tight
                    mb-4">

                    📊 Dashboard Owner

                </h1>

                <p class="text-slate-300
                    text-sm md:text-lg
                    leading-relaxed">

                    Pantau performa Nina Beauty Salon
                    secara realtime dengan visualisasi
                    data modern dan insight otomatis.

                </p>

            </div>

            <!-- RIGHT -->

            <div class="flex flex-col
                xl:flex-row
                gap-4 xl:items-center
                w-full xl:w-auto">

                <!-- EXPORT -->

                <a href="/owner/dashboard/pdf" class="bg-red-500 hover:bg-red-600
                    transition-all duration-300
                    px-5 py-3 md:px-6 md:py-4
                    rounded-2xl
                    text-white font-bold
                    shadow-lg text-center
                    hover:scale-[1.02]
                    w-full xl:w-auto">

                    📄 Export PDF

                </a>

                <!-- FILTER -->

                <form method="GET" class="bg-white/10
                    border border-white/10
                    backdrop-blur-xl
                    rounded-3xl
                    p-3
                    flex flex-col
                    sm:flex-row
                    gap-3
                    w-full">

                    <input type="date" name="from" class="bg-white/10
                        border border-white/10
                        rounded-2xl
                        px-4 py-3
                        text-white
                        text-sm md:text-base
                        outline-none
                        focus:border-blue-400
                        w-full">

                    <input type="date" name="to" class="bg-white/10
                        border border-white/10
                        rounded-2xl
                        px-4 py-3
                        text-white
                        text-sm md:text-base
                        outline-none
                        focus:border-blue-400
                        w-full">

                    <button class="bg-blue-500 hover:bg-blue-600
                        transition-all duration-300
                        px-5 py-3
                        rounded-2xl
                        font-bold text-white
                        whitespace-nowrap
                        w-full sm:w-auto">

                        Filter

                    </button>

                </form>

            </div>

        </div>

    </section>

    <!-- ================= STATS ================= -->

    <section class="grid
        grid-cols-1
        sm:grid-cols-2
        2xl:grid-cols-3
        gap-5 md:gap-7">

        <!-- RESERVASI -->

        <div class="stat-card">

            <div class="flex items-center justify-between gap-4">

                <div class="min-w-0">

                    <p class="stat-title">

                        Total Reservasi

                    </p>

                    <h2 class="stat-value text-slate-800">

                        {{ $totalReservasi }}

                    </h2>

                </div>

                <div class="stat-icon bg-blue-100">

                    📅

                </div>

            </div>

        </div>

        <!-- PENDAPATAN -->

        <div class="stat-card">

            <div class="flex items-center justify-between gap-4">

                <div class="min-w-0">

                    <p class="stat-title">

                        Total Pendapatan

                    </p>

                    <h2 class="stat-value text-green-600 break-words">

                        Rp {{ number_format($totalPendapatan,0,',','.') }}

                    </h2>

                </div>

                <div class="stat-icon bg-green-100">

                    💰

                </div>

            </div>

        </div>

        <!-- PREDIKSI -->

        <div class="stat-card">

            <div class="flex items-center justify-between gap-4">

                <div class="min-w-0">

                    <p class="stat-title">

                        Prediksi

                    </p>

                    <h2 class="stat-value text-blue-600 break-words">

                        Rp {{ number_format($prediksi,0,',','.') }}

                    </h2>

                </div>

                <div class="stat-icon bg-blue-100">

                    📈

                </div>

            </div>

        </div>

    </section>

    <!-- ================= INSIGHT ================= -->

    <section class="bg-gradient-to-r
        from-blue-500 via-indigo-500 to-indigo-600
        rounded-[28px] md:rounded-[32px]
        p-5 md:p-8
        text-white
        shadow-[0_20px_60px_rgba(59,130,246,0.25)]">

        <div class="flex gap-4 md:gap-5 items-start">

            <div class="w-14 h-14 md:w-16 md:h-16
                rounded-3xl
                bg-white/20
                flex items-center justify-center
                text-2xl md:text-3xl
                shrink-0">

                💡

            </div>

            <div>

                <h3 class="text-xl md:text-2xl
                    font-bold mb-2 md:mb-3">

                    {{ $insight }}

                </h3>

                <p class="text-blue-100
                    text-sm md:text-lg
                    leading-relaxed">

                    {{ $rekomendasi }}

                </p>

            </div>

        </div>

    </section>

    <!-- ================= NOTIF ================= -->

    @if(count($notifications))

    <section class="bg-white
        rounded-[28px] md:rounded-[32px]
        p-5 md:p-7
        shadow-xl border border-slate-100">

        <h3 class="text-xl md:text-2xl
            font-extrabold
            text-slate-800
            mb-5">

            🔔 Notifikasi

        </h3>

        <div class="space-y-3">

            @foreach($notifications as $n)

            <div class="bg-amber-50
                border border-amber-200
                text-amber-800
                rounded-2xl
                px-4 py-3 md:px-5 md:py-4
                text-sm md:text-base
                font-medium">

                {{ $n }}

            </div>

            @endforeach

        </div>

    </section>

    @endif

    @php

    $dailyLabels = array_keys($dailyChart->toArray());

    $dailyData = array_values($dailyChart->toArray());

    $weeklyLabels = array_keys($weeklyChart->toArray());

    $weeklyData = array_values($weeklyChart->toArray());

    $userLabels = $topUsers->pluck('name');

    $userData = $topUsers->pluck('total');

    $trendData = $trendLine;

    @endphp

    <!-- ================= CHART ================= -->

    <section class="grid
        grid-cols-1
        2xl:grid-cols-2
        gap-5 md:gap-7">

        <!-- DAILY -->

        <div class="chart-card">

            <div class="chart-header">

                📊 Grafik Harian

            </div>

            <div class="chart-body">

                <canvas id="daily"></canvas>

            </div>

        </div>

        <!-- WEEKLY -->

        <div class="chart-card">

            <div class="chart-header">

                📈 Grafik Mingguan

            </div>

            <div class="chart-body">

                <canvas id="weekly"></canvas>

            </div>

        </div>

        <!-- USER -->

        <div class="chart-card">

            <div class="chart-header">

                👤 Top Pelanggan

            </div>

            <div class="chart-body">

                <canvas id="user"></canvas>

            </div>

        </div>

        <!-- TREND -->

        <div class="chart-card">

            <div class="chart-header">

                📉 Prediksi Tren

            </div>

            <div class="chart-body">

                <canvas id="trend"></canvas>

            </div>

        </div>

    </section>

</div>

<!-- ================= CHART ================= -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const chartOption = {

    responsive: true,

    maintainAspectRatio: false,

    plugins: {

        legend: {

            labels: {

                color: '#334155',

                font: {

                    size: 12,

                    weight: '600'
                }
            }
        }
    },

    scales: {

        x: {

            ticks: {

                color: '#64748b'
            },

            grid: {

                color: 'rgba(148,163,184,.12)'
            }
        },

        y: {

            ticks: {

                color: '#64748b'
            },

            grid: {

                color: 'rgba(148,163,184,.12)'
            }
        }
    },

    animation: {

        duration: 1200,

        easing: 'easeOutQuart'
    }
};

new Chart(document.getElementById('daily'), {

    type: 'line',

    data: {

        labels: @json($dailyLabels),

        datasets: [{

            label: 'Reservasi',

            data: @json($dailyData),

            borderColor: '#3b82f6',

            backgroundColor: 'rgba(59,130,246,0.1)',

            fill: true,

            tension: 0.4,

            borderWidth: 3
        }]
    },

    options: chartOption
});

new Chart(document.getElementById('weekly'), {

    type: 'bar',

    data: {

        labels: @json($weeklyLabels),

        datasets: [{

            label: 'Mingguan',

            data: @json($weeklyData),

            borderRadius: 12
        }]
    },

    options: chartOption
});

new Chart(document.getElementById('user'), {

    type: 'bar',

    data: {

        labels: @json($userLabels),

        datasets: [{

            label: 'Top User',

            data: @json($userData),

            borderRadius: 12
        }]
    },

    options: chartOption
});

new Chart(document.getElementById('trend'), {

    type: 'line',

    data: {

        labels: @json($dailyLabels),

        datasets: [

            {

                label: 'Aktual',

                data: @json($dailyData),

                borderColor: '#3b82f6',

                borderWidth: 3,

                tension: 0.4
            },

            {

                label: 'Prediksi',

                data: @json($trendData),

                borderColor: '#ef4444',

                borderDash: [8, 8],

                borderWidth: 3,

                tension: 0.4
            }

        ]
    },

    options: chartOption
});
</script>

<style>
.stat-card {

    background: white;

    border-radius: 28px;

    padding: 22px;

    border: 1px solid rgba(226, 232, 240, .8);

    box-shadow:
        0 15px 40px rgba(15, 23, 42, .05);

    transition: all .3s ease;
}

.stat-card:hover {

    transform: translateY(-5px);
}

.stat-title {

    color: #64748b;

    font-size: 15px;

    margin-bottom: 8px;
}

.stat-value {

    font-size: clamp(28px, 4vw, 44px);

    line-height: 1.1;

    font-weight: 800;
}

.stat-icon {

    width: 68px;

    height: 68px;

    border-radius: 24px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 30px;

    flex-shrink: 0;
}

.chart-card {

    background: white;

    border-radius: 28px;

    overflow: hidden;

    border: 1px solid rgba(226, 232, 240, .8);

    box-shadow:
        0 15px 40px rgba(15, 23, 42, .05);
}

.chart-header {

    padding: 20px 22px;

    font-size: 18px;

    font-weight: 800;

    color: #0f172a;

    border-bottom: 1px solid #f1f5f9;

    background:
        linear-gradient(to right,
            #f8fafc,
            #ffffff);
}

.chart-body {

    height: 300px;

    padding: 18px;
}

@media (min-width: 768px) {

    .chart-body {

        height: 380px;

        padding: 24px;
    }

    .chart-header {

        font-size: 22px;

        padding: 24px 28px;
    }

    .stat-card {

        padding: 28px;
    }

    .stat-icon {

        width: 84px;

        height: 84px;

        font-size: 38px;
    }
}

input[type="date"]::-webkit-calendar-picker-indicator {

    filter: invert(1);
}
</style>

@endsection