<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Laporan Reservasi</title>

    <style>
    /* ================= GLOBAL ================= */

    body {

        font-family: DejaVu Sans, sans-serif;

        color: #1f2937;

        margin: 35px;

        font-size: 12px;

        background: #ffffff;
    }

    /* ================= HEADER ================= */

    .header {

        position: relative;

        padding: 32px;

        border-radius: 18px;

        background:
            linear-gradient(135deg,
                #111827,
                #1f2937,
                #374151);

        color: white;

        overflow: hidden;
    }

    .header::before {

        content: '';

        position: absolute;

        top: -50px;
        right: -50px;

        width: 180px;
        height: 180px;

        background:
            rgba(255, 255, 255, 0.05);

        border-radius: 50%;
    }

    .header::after {

        content: '';

        position: absolute;

        bottom: -60px;
        left: -60px;

        width: 220px;
        height: 220px;

        background:
            rgba(255, 255, 255, 0.04);

        border-radius: 50%;
    }

    .title {

        position: relative;

        z-index: 2;

        font-size: 28px;

        font-weight: bold;

        margin-bottom: 8px;
    }

    .subtitle {

        position: relative;

        z-index: 2;

        font-size: 13px;

        color: #d1d5db;
    }

    /* ================= INFO ================= */

    .info-wrapper {

        margin-top: 25px;

        display: table;

        width: 100%;
    }

    .info-box {

        display: table-cell;

        width: 50%;

        vertical-align: top;
    }

    .card {

        background: #f9fafb;

        border: 1px solid #e5e7eb;

        border-radius: 16px;

        padding: 20px;
    }

    .label {

        font-size: 11px;

        color: #6b7280;

        text-transform: uppercase;

        margin-bottom: 8px;
    }

    .value {

        font-size: 24px;

        font-weight: bold;

        color: #111827;
    }

    /* ================= TABLE ================= */

    table {

        width: 100%;

        border-collapse: collapse;

        margin-top: 32px;
    }

    thead {

        background:
            linear-gradient(135deg,
                #f3f4f6,
                #e5e7eb);
    }

    th {

        padding: 14px;

        font-size: 11px;

        text-align: left;

        color: #111827;

        border-bottom: 2px solid #d1d5db;
    }

    td {

        padding: 14px;

        border-bottom: 1px solid #f3f4f6;

        font-size: 11px;

        vertical-align: middle;
    }

    tr:nth-child(even) {

        background: #fafafa;
    }

    /* ================= CUSTOMER ================= */

    .customer {

        font-weight: bold;

        color: #111827;
    }

    .phone {

        color: #4b5563;
    }

    /* ================= PRICE ================= */

    .price {

        font-weight: bold;

        color: #111827;
    }

    /* ================= STATUS ================= */

    .status {

        padding: 6px 12px;

        border-radius: 999px;

        font-size: 10px;

        font-weight: bold;

        display: inline-block;
    }

    .pending {

        background: #fef3c7;

        color: #92400e;
    }

    .approved {

        background: #dcfce7;

        color: #166534;
    }

    .rejected {

        background: #fee2e2;

        color: #991b1b;
    }

    /* ================= FOOTER ================= */

    .footer {

        margin-top: 45px;

        text-align: center;

        font-size: 11px;

        color: #9ca3af;
    }

    .line {

        margin-top: 35px;

        border-top: 1px dashed #d1d5db;
    }

    /* ================= WATERMARK ================= */

    .watermark {

        position: fixed;

        top: 42%;

        left: 18%;

        transform: rotate(-30deg);

        font-size: 90px;

        color: rgba(0, 0, 0, 0.03);

        font-weight: bold;

        z-index: -1;
    }
    </style>

</head>

<body>

    <!-- ================= WATERMARK ================= -->

    <div class="watermark">

        NINA SALON

    </div>

    <!-- ================= HEADER ================= -->

    <div class="header">

        <div class="title">

            📊 Laporan Reservasi

        </div>

        <div class="subtitle">

            Sistem Manajemen Reservasi & Pendapatan Salon

        </div>

    </div>

    <!-- ================= INFO ================= -->

    <div class="info-wrapper">

        <!-- TOTAL -->

        <div class="info-box">

            <div class="card">

                <div class="label">

                    Total Pendapatan

                </div>

                <div class="value">

                    Rp {{ number_format($total,0,',','.') }}

                </div>

            </div>

        </div>

        <!-- DATE -->

        <div class="info-box" style="padding-left:15px;">

            <div class="card">

                <div class="label">

                    Tanggal Cetak

                </div>

                <div class="value" style="font-size:18px;">

                    {{ now()->format('d M Y') }}

                </div>

            </div>

        </div>

    </div>

    <!-- ================= TABLE ================= -->

    <table>

        <thead>

            <tr>

                <th>Tanggal</th>

                <th>Pelanggan</th>

                <th>No Telepon</th>

                <th>Service</th>

                <th>Harga</th>

                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @forelse($reservations as $r)

            <tr>

                <!-- DATE -->

                <td>

                    {{ $r->reservation_date }}

                </td>

                <!-- CUSTOMER -->

                <td class="customer">

                    {{ $r->user->name }}

                </td>

                <!-- PHONE -->

                <td class="phone">

                    {{ $r->user->phone ?? '-' }}

                </td>

                <!-- SERVICE -->

                <td>

                    {{ $r->service->name }}

                </td>

                <!-- PRICE -->

                <td class="price">

                    Rp {{ number_format($r->service->price,0,',','.') }}

                </td>

                <!-- STATUS -->

                <td>

                    @if($r->status == 'pending')

                    <span class="status pending">

                        Pending

                    </span>

                    @elseif($r->status == 'approved')

                    <span class="status approved">

                        Approved

                    </span>

                    @elseif($r->status == 'rejected')

                    <span class="status rejected">

                        Rejected

                    </span>

                    @endif

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6" style="
                        text-align:center;
                        padding:35px;
                        color:#9ca3af;
                    ">

                    Tidak ada data reservasi

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

    <!-- ================= FOOTER ================= -->

    <div class="line"></div>

    <div class="footer">

        Generated by Nina Salon Admin System • {{ now()->format('Y') }}

    </div>

</body>

</html>