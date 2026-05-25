<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>

        Laporan Owner

    </title>

    <style>
    /* ================= GLOBAL ================= */

    body {

        font-family:
            DejaVu Sans, sans-serif;

        margin:
            35px;

        color:
            #111827;

        font-size:
            12px;
    }

    /* ================= HEADER ================= */

    .header {

        background:
            linear-gradient(135deg,
                #111827,
                #1f2937,
                #374151);

        padding:
            28px;

        border-radius:
            20px;

        color:
            white;
    }

    .title {

        font-size:
            28px;

        font-weight:
            bold;

        margin-bottom:
            6px;
    }

    .subtitle {

        font-size:
            12px;

        color:
            #d1d5db;
    }

    /* ================= INFO ================= */

    .info-box {

        margin-top:
            24px;

        background:
            #f9fafb;

        border:
            1px solid #e5e7eb;

        border-radius:
            18px;

        padding:
            20px;
    }

    .info-label {

        color:
            #6b7280;

        font-size:
            11px;

        text-transform:
            uppercase;

        margin-bottom:
            10px;
    }

    .info-value {

        font-size:
            30px;

        font-weight:
            bold;

        color:
            #059669;
    }

    /* ================= TABLE ================= */

    table {

        width:
            100%;

        border-collapse:
            collapse;

        margin-top:
            28px;
    }

    thead {

        background:
            #111827;

        color:
            white;
    }

    th {

        padding:
            14px;

        text-align:
            left;

        font-size:
            11px;
    }

    td {

        padding:
            14px;

        border-bottom:
            1px solid #e5e7eb;

        font-size:
            11px;
    }

    tr:nth-child(even) {

        background:
            #f9fafb;
    }

    /* ================= BADGE ================= */

    .badge {

        padding:
            5px 12px;

        border-radius:
            999px;

        font-size:
            10px;

        font-weight:
            bold;
    }

    .pending {

        background:
            #fef3c7;

        color:
            #92400e;
    }

    .approved {

        background:
            #dcfce7;

        color:
            #166534;
    }

    .rejected {

        background:
            #fee2e2;

        color:
            #991b1b;
    }

    /* ================= PRICE ================= */

    .price {

        font-weight:
            bold;

        color:
            #059669;
    }

    /* ================= FOOTER ================= */

    .footer {

        margin-top:
            40px;

        text-align:
            center;

        color:
            #9ca3af;

        font-size:
            11px;
    }

    .line {

        margin-top:
            35px;

        border-top:
            1px dashed #d1d5db;
    }

    /* ================= WATERMARK ================= */

    .watermark {

        position:
            fixed;

        top:
            40%;

        left:
            18%;

        transform:
            rotate(-30deg);

        font-size:
            80px;

        color:
            rgba(0, 0, 0, 0.03);

        font-weight:
            bold;

        z-index:
            -1;
    }
    </style>

</head>

<body>

    <!-- ================= WATERMARK ================= -->

    <div class="watermark">

        OWNER REPORT

    </div>

    <!-- ================= HEADER ================= -->

    <div class="header">

        <div class="title">

            📈 Laporan Reservasi Owner

        </div>

        <div class="subtitle">

            Sistem Manajemen Nina Salon

        </div>

    </div>

    <!-- ================= TOTAL ================= -->

    <div class="info-box">

        <div class="info-label">

            Total Pendapatan Approved

        </div>

        <div class="info-value">

            Rp {{ number_format($total,0,',','.') }}

        </div>

    </div>

    <!-- ================= TABLE ================= -->

    <table>

        <!-- HEAD -->

        <thead>

            <tr>

                <th>Tanggal</th>

                <th>Nama</th>

                <th>Email</th>

                <th>Service</th>

                <th>Harga</th>

                <th>Status</th>

            </tr>

        </thead>

        <!-- BODY -->

        <tbody>

            @forelse($reservations as $r)

            <tr>

                <!-- DATE -->

                <td>

                    {{ $r->reservation_date }}

                </td>

                <!-- NAME -->

                <td>

                    {{ $r->user->name ?? '-' }}

                </td>

                <!-- EMAIL -->

                <td>

                    {{ $r->user->email ?? '-' }}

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

                    <span class="badge pending">

                        Pending

                    </span>

                    @elseif($r->status == 'approved')

                    <span class="badge approved">

                        Approved

                    </span>

                    @elseif($r->status == 'rejected')

                    <span class="badge rejected">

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

        Generated by Owner Panel • {{ now()->format('d M Y H:i') }}

    </div>

</body>

</html>