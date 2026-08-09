@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<div class="w-full space-y-6">

    <!-- HEADER -->

    <div class="flex items-center justify-between flex-wrap gap-4">

        <div>

            <h2 class="text-xl md:text-2xl font-semibold text-gray-800">

                Dashboard Admin

            </h2>

            <p class="text-sm text-gray-500 mt-1">

                Ringkasan sistem dan analytics

            </p>

        </div>

        <!-- TOGGLE MAINTENANCE -->

        <form action="{{ route('admin.maintenance.toggle') }}" method="POST">

            @csrf

            <button type="submit" class="px-5 py-3 rounded-2xl font-semibold text-white transition
            {{ $appSetting && $appSetting->server_down
                ? 'bg-red-600 hover:bg-red-700'
                : 'bg-green-600 hover:bg-green-700' }}">

                @if($appSetting && $appSetting->server_down)

                <i class="bi bi-power me-2"></i>

                Matikan Maintenance

                @else

                <i class="bi bi-power me-2"></i>

                Aktifkan Maintenance

                @endif

            </button>

        </form>

    </div>

    @if($appSetting && $appSetting->server_down)

    <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl p-4">

        <div class="flex items-start gap-3">

            <i class="bi bi-exclamation-triangle-fill text-xl mt-0.5"></i>

            <div>

                <p class="font-semibold">Maintenance sedang aktif</p>

                <p class="text-sm mt-1">

                    {{ $appSetting->maintenance_message }}

                </p>

            </div>

        </div>

    </div>

    @endif

    <!-- STATS -->

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

        <div class="bg-white p-4 md:p-5 rounded-2xl shadow border">

            <p class="text-sm text-gray-500">

                Reservasi

            </p>

            <h3 class="text-2xl md:text-3xl font-bold mt-2">

                {{ $total }}

            </h3>

        </div>

        <div class="bg-white p-4 md:p-5 rounded-2xl shadow border">

            <p class="text-sm text-gray-500">

                Tolak

            </p>

            <h3 class="text-2xl md:text-3xl font-bold mt-2 text-red-600">

                {{ $rejected }}

            </h3>

        </div>

        <div class="bg-white p-4 md:p-5 rounded-2xl shadow border">

            <p class="text-sm text-gray-500">

                Terima

            </p>

            <h3 class="text-2xl md:text-3xl font-bold mt-2 text-green-600">

                {{ $approved }}

            </h3>

        </div>

        <div class="bg-white p-4 md:p-5 rounded-2xl shadow border">

            <p class="text-sm text-gray-500">

                Menunggu

            </p>

            <h3 class="text-2xl md:text-3xl font-bold mt-2 text-yellow-500">

                {{ $pending }}

            </h3>

        </div>

    </div>

    <!-- FILTER -->

    <div class="flex justify-end">

        <form method="GET">

            <select name="year" onchange="this.form.submit()" class="border rounded-lg px-3 py-2 text-sm w-full">

                @for($y = now()->year; $y >= 2020; $y--)

                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>

                    {{ $y }}

                </option>

                @endfor

            </select>

        </form>

    </div>

    <!-- CHART -->

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <!-- CHART -->

        <div class="bg-white p-4 md:p-6 rounded-2xl shadow border">

            <h3 class="font-semibold mb-4">

                Analytics {{ $year }}

            </h3>

            <div class="h-[350px]">

                <canvas id="chart"></canvas>

            </div>

        </div>

        <!-- CALENDAR -->

        <div class="bg-white p-4 md:p-6 rounded-2xl shadow border">

            <h3 class="font-semibold mb-4">

                Kalender Reservasi

            </h3>

            <div id="calendar"></div>

        </div>

    </div>

    <!-- RECENT -->

    <div class="bg-white p-4 md:p-6 rounded-2xl shadow border">

        <h3 class="font-semibold mb-4">

            Reservasi Terbaru

        </h3>

        <div class="overflow-x-auto">

            <table class="w-full text-sm min-w-[500px]">

                <thead class="text-gray-500">

                    <tr>

                        <th class="text-left p-2">

                            Tanggal

                        </th>

                        <th class="text-left p-2">

                            Service

                        </th>

                        <th class="text-left p-2">

                            Status

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($recent as $r)

                    <tr class="border-t">

                        <td class="p-2">

                            {{ $r->reservation_date }}

                        </td>

                        <td class="p-2">

                            {{ $r->service->name }}

                        </td>

                        <td class="p-2">

                            <span class="px-2 py-1 text-xs font-semibold rounded-full text-white
        {{ $r->status == 'pending' ? 'bg-yellow-500' : '' }}
        {{ $r->status == 'approved' ? 'bg-green-500' : '' }}
        {{ $r->status == 'rejected' ? 'bg-red-500' : '' }}">

                                @if($r->status == 'pending')
                                Menunggu
                                @elseif($r->status == 'approved')
                                Disetujui
                                @elseif($r->status == 'rejected')
                                Ditolak
                                @else
                                {{ ucfirst($r->status) }}
                                @endif

                            </span>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="3" class="p-4 text-center text-gray-400">

                            Tidak ada data

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- STYLE -->

<style>
.card-menu {

    @apply bg-white p-5 md: p-6 rounded-2xl shadow border text-center transition;
}

.card-menu:hover {

    transform:
        translateY(-4px);
}
</style>

<!-- CHART -->

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx =
    document.getElementById('chart')
    .getContext('2d');

// gradient reservasi

const g1 =
    ctx.createLinearGradient(0, 0, 0, 300);

g1.addColorStop(0, 'rgba(0,0,0,0.3)');
g1.addColorStop(1, 'rgba(0,0,0,0)');

// gradient income

const g2 =
    ctx.createLinearGradient(0, 0, 0, 300);

g2.addColorStop(0, 'rgba(34,197,94,0.4)');
g2.addColorStop(1, 'rgba(34,197,94,0)');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: [
            'Jan', 'Feb', 'Mar', 'Apr',
            'Mei', 'Jun', 'Jul', 'Agu',
            'Sep', 'Okt', 'Nov', 'Des'
        ],

        datasets: [

            {
                label: 'Reservasi',

                data: @json($chartReservasi),

                borderColor: '#111',

                backgroundColor: g1,

                fill: true,

                tension: 0.4
            },

            {
                label: 'Pendapatan',

                data: @json($chartIncome),

                borderColor: '#22c55e',

                backgroundColor: g2,

                fill: true,

                tension: 0.4
            }

        ]
    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                display: true
            }
        },

        scales: {

            y: {

                beginAtZero: true
            }
        }
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {

        initialView: 'dayGridMonth',

        locale: 'id',

        height: 'auto',

        contentHeight: 'auto',

        expandRows: true,

        fixedWeekCount: false,

        dayMaxEvents: 2,

        moreLinkClick: 'popover',

        displayEventTime: true,

        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },

        headerToolbar: {

            left: 'prev,next',

            center: 'title',

            right: 'today'

        },

        buttonText: {

            today: 'Hari Ini'

        },

        events: @json($calendarEvents),

        eventDisplay: 'block',

        eventClick: function(info) {

            alert(
                'Pelanggan : ' + info.event.title +
                '\nTanggal : ' + info.event.start.toLocaleDateString('id-ID')
            );

        }

    });

    calendar.render();

});
</script>

@endsection