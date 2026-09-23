<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Laporan & Statistik
    </title>


    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }


        /* ========================
           HEADER
        ======================== */

        .header {
            background: white;
            padding: 20px 35px;
            border-bottom: 1px solid #e5e7eb;
        }

        .header-content {
            max-width: 1400px;
            margin: auto;

            display: flex;
            align-items: center;
            justify-content: space-between;

            gap: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 6px 0 0;
            color: #6b7280;
        }


        /* ========================
           LOGOUT
        ======================== */

        .logout-form {
            margin: 0;
        }

        .logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            gap: 8px;

            min-height: 42px;
            padding: 10px 16px;

            border: none;
            border-radius: 8px;

            background: #fee2e2;
            color: #dc2626;

            font-size: 14px;
            font-weight: bold;

            cursor: pointer;
            transition: 0.2s;
        }

        .logout-button svg {
            width: 22px;
            height: 22px;

            fill: #dc2626;

            flex-shrink: 0;
        }

        .logout-button:hover {
            background: #fecaca;
            color: #b91c1c;
        }

        .logout-button:hover svg {
            fill: #b91c1c;
        }


        /* ========================
           CONTAINER
        ======================== */

        .container {
            max-width: 1400px;
            margin: auto;
            padding: 30px;
        }


        /* ========================
           NAVIGASI KECIL
        ======================== */

        .navigation {
            display: flex;
            gap: 9px;
            width: 100%;
            margin-bottom: 22px;
        }

        .navigation a {
            flex: 1;

            min-width: 0;
            min-height: 64px;

            padding: 9px 8px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            background: white;
            color: #374151;

            border: 1.5px solid #e5e7eb;
            border-radius: 9px;

            text-decoration: none;
            text-align: center;

            font-size: 13px;
            font-weight: bold;

            transition: 0.2s;
        }

        .navigation a:hover {
            border-color: #2563eb;
            color: #2563eb;
        }

        .navigation a.active {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
        }

        .navigation small {
            display: block;

            margin-top: 3px;

            color: #6b7280;

            font-size: 10px;
            font-weight: normal;
        }

        .navigation a.active small {
            color: white;
        }


        /* ========================
           FILTER LAPORAN
        ======================== */

        .filter-card {
            background: white;

            padding: 25px;

            border: 1px solid #e5e7eb;
            border-radius: 12px;

            margin-bottom: 25px;
        }

        .filter-title {
            margin-top: 0;
            margin-bottom: 22px;

            font-size: 22px;
        }

        .filter-grid {
            display: grid;

            grid-template-columns:
                1fr
                1fr
                auto;

            gap: 15px;

            align-items: end;
        }

        .form-group {
            width: 100%;
        }

        label {
            display: block;

            margin-bottom: 7px;

            font-size: 13px;
            font-weight: bold;
        }

        input {
            width: 100%;

            padding: 12px;

            border: 1px solid #d1d5db;
            border-radius: 7px;

            background: white;

            font-size: 14px;

            outline: none;
        }

        input:focus {
            border-color: #2563eb;
        }

        .btn-filter {
            min-height: 43px;

            padding: 12px 25px;

            border: none;
            border-radius: 7px;

            background: #2563eb;
            color: white;

            font-size: 14px;
            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;
        }

        .btn-filter:hover {
            background: #1d4ed8;
        }


        /* ========================
           STATISTIK UTAMA
        ======================== */

        .cards {
            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 15px;

            margin-bottom: 30px;
        }

        .card {
            background: white;

            border: 1px solid #e5e7eb;
            border-radius: 12px;

            padding: 22px;
        }

        .card-title {
            color: #6b7280;

            font-size: 14px;
        }

        .card-number {
            margin-top: 8px;

            color: #2563eb;

            font-size: 38px;
            font-weight: bold;
        }

        .card-description {
            margin-top: 5px;

            color: #9ca3af;

            font-size: 13px;
        }


        /* ========================
           STATUS
        ======================== */

        .status-title {
            margin-top: 0;
            margin-bottom: 15px;
        }

        .status-cards {
            display: grid;

            grid-template-columns:
                repeat(5, 1fr);

            gap: 12px;

            margin-bottom: 30px;
        }

        .status-card {
            background: white;

            border: 1px solid #e5e7eb;
            border-radius: 10px;

            padding: 18px;
        }

        .status-name {
            color: #6b7280;

            font-size: 13px;
        }

        .status-number {
            margin-top: 7px;

            font-size: 27px;
            font-weight: bold;
        }


        /* ========================
           LINE CHART
        ======================== */

        .chart-card {
            background: white;

            border: 1px solid #e5e7eb;
            border-radius: 14px;

            padding: 24px;

            margin-bottom: 30px;

            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.025);
        }


        .chart-header {
            display: flex;

            align-items: flex-start;
            justify-content: space-between;

            gap: 20px;

            margin-bottom: 20px;
        }


        .chart-header h2 {
            margin: 0;

            font-size: 21px;
        }


        .chart-header p {
            margin: 6px 0 0;

            color: #6b7280;

            font-size: 13px;
        }


        .chart-total {
            flex-shrink: 0;

            padding: 10px 15px;

            background: #eff6ff;
            color: #1d4ed8;

            border: 1px solid #dbeafe;
            border-radius: 8px;

            font-size: 13px;
            font-weight: bold;
        }


        .chart-scroll {
            position: relative;

            width: 100%;

            overflow-x: auto;
            overflow-y: hidden;

            padding-bottom: 5px;
        }


        .chart-inner {
            position: relative;

            width: 100%;
            min-width: 600px;

            height: 360px;
        }


        #pelangganChart {
            display: block;

            width: 100%;
            height: 360px;
        }


        /* TOOLTIP */

        .chart-tooltip {
            position: absolute;

            display: none;

            min-width: 140px;

            padding: 10px 12px;

            background: #111827;
            color: white;

            border-radius: 8px;

            pointer-events: none;

            z-index: 20;

            font-size: 12px;

            box-shadow:
                0 8px 25px
                rgba(0, 0, 0, 0.18);
        }


        .chart-tooltip-date {
            margin-bottom: 5px;

            color: #d1d5db;

            font-size: 11px;
        }


        .chart-tooltip-value {
            font-size: 14px;
            font-weight: bold;
        }


        .chart-legend {
            display: flex;

            align-items: center;

            gap: 8px;

            margin-top: 12px;

            color: #6b7280;

            font-size: 12px;
        }


        .legend-line {
            width: 25px;
            height: 3px;

            background: #2563eb;

            border-radius: 5px;
        }


        .chart-empty {
            padding: 60px 20px;

            color: #9ca3af;

            text-align: center;
        }


        /* ========================
           REKAP HARIAN
        ======================== */
.section-title {
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    width: 100%;
}

.section-title-left {
    flex: 1;
    min-width: 0;
}

.section-title h2 {
    margin: 0 0 5px 0;
}

.section-title p {
    margin: 0;
    color: #6b7280;
}
/* ========================
   REKAP HEADER
======================== */

.section-title {
    margin-bottom: 15px;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
}

.section-title-left {
    min-width: 0;
}

.section-title h2 {
    margin-top: 0;
    margin-bottom: 5px;
}

.section-title p {
    margin-top: 0;
    margin-bottom: 0;
    color: #6b7280;
}


/* ========================
   BUTTON EXPORT EXCEL
======================== */

/* ========================
   BUTTON EXPORT EXCEL
======================== */
.btn-export {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 48px;
    padding: 0 24px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
    white-space: nowrap;
    flex-shrink: 0;
}

.btn-export:hover {
    background: #15803d;
    transform: translateY(-1px);
}

/* ========================
   MOBILE
======================== */

@media (max-width: 600px) {

    .section-title {
        align-items: stretch;
        flex-direction: column;
        gap: 12px;
    }

    .btn-export {
        width: 100%;
    }

}

        /* ========================
           TABLE
        ======================== */

        .table-container {
            background: white;

            border: 1px solid #e5e7eb;
            border-radius: 12px;

            overflow-x: auto;
        }

        table {
            width: 100%;

            border-collapse: collapse;
        }

        th {
            padding: 14px;

            background: #f9fafb;

            color: #4b5563;

            text-align: left;

            font-size: 13px;
        }

        td {
            padding: 14px;

            border-top: 1px solid #e5e7eb;
        }

        .number {
            font-weight: bold;
        }

        .empty {
            padding: 40px;

            color: #6b7280;

            text-align: center;
        }


        /* ========================
           TABLET
        ======================== */

        @media (max-width: 1000px) {

            .navigation {
                flex-wrap: wrap;
            }

            .navigation a {
                flex: 1 1 calc(33.333% - 9px);

                min-height: 62px;
            }

            .cards {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .status-cards {
                grid-template-columns:
                    repeat(3, 1fr);
            }

        }


        /* ========================
           MOBILE
        ======================== */

        @media (max-width: 800px) {

            .header {
                padding: 18px;
            }

            .container {
                padding: 15px;
            }

            .navigation {
                flex-wrap: wrap;

                gap: 8px;
            }

            .navigation a {
                flex: 1 1 calc(50% - 8px);

                min-height: 60px;

                padding: 8px;

                font-size: 12px;
            }

            .navigation small {
                font-size: 9px;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .btn-filter {
                width: 100%;
            }

            .cards {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .status-cards {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .chart-card {
                padding: 17px;
            }

            .chart-header {
                flex-direction: column;

                gap: 12px;
            }

            .chart-total {
                width: 100%;
            }

        }


        @media (max-width: 600px) {

            .header-content {
                align-items: center;

                gap: 15px;
            }

            .header h1 {
                font-size: 20px;
            }

            .header p {
                font-size: 13px;
            }

            .logout-button {
                width: 42px;
                height: 42px;

                padding: 0;
            }

            .logout-button span {
                display: none;
            }

        }


        @media (max-width: 500px) {

            .navigation a {
                flex: 1 1 calc(50% - 8px);

                min-height: 58px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .status-cards {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>


<body>


<!-- ========================
     HEADER
======================== -->

<div class="header">

    <div class="header-content">


        <div>

            <h1>
                Laporan & Statistik
            </h1>

            <p>
                Rekap data pelayanan antrean
            </p>

        </div>


        <!-- LOGOUT -->

        <form
            action="{{ route('admin.logout') }}"
            method="POST"
            class="logout-form"
        >

            @csrf


            <button
                type="submit"
                class="logout-button"
                title="Logout"
                aria-label="Logout"
            >

                <svg
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >

                    <path
                        d="M4 3h9a2 2 0 0 1 2 2v4h-2V5H6v14h7v-4h2v4a2 2 0 0 1-2 2H4V3Z"
                    />

                    <path
                        d="M16 7l5 5-5 5v-3h-6v-4h6V7Z"
                    />

                </svg>


                <span>
                    LOGOUT
                </span>


            </button>


        </form>


    </div>

</div>



<div class="container">


    <!-- ========================
         NAVIGASI
    ======================== -->

    <div class="navigation">


        <a
            href="{{ route('admin.antrean.layanan', 'A') }}"
        >

            ANTREAN A

            <small>
                Pasang Baru
            </small>

        </a>


        <a
            href="{{ route('admin.antrean.layanan', 'B') }}"
        >

            ANTREAN B

            <small>
                Penagihan
            </small>

        </a>


        <a
            href="{{ route('admin.antrean.layanan', 'C') }}"
        >

            ANTREAN C

            <small>
                Komplain
            </small>

        </a>


        <a
            href="{{ route('admin.riwayat') }}"
        >

            RIWAYAT

            <small>
                Data Antrean
            </small>

        </a>


        <a
            href="{{ route('admin.laporan') }}"
            class="active"
        >

            LAPORAN

            <small>
                Statistik
            </small>

        </a>


    </div>



    <!-- ========================
         FILTER TANGGAL
    ======================== -->

    <div class="filter-card">


        <h2 class="filter-title">
            Periode Laporan
        </h2>


        <form
            method="GET"
            action="{{ route('admin.laporan') }}"
        >


            <div class="filter-grid">


                <div class="form-group">

                    <label>
                        Tanggal Awal
                    </label>

                    <input
                        type="date"
                        name="tanggal_awal"
                        value="{{ $tanggalAwal }}"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Tanggal Akhir
                    </label>

                    <input
                        type="date"
                        name="tanggal_akhir"
                        value="{{ $tanggalAkhir }}"
                    >

                </div>


                <button
                    type="submit"
                    class="btn-filter"
                >

                    Tampilkan

                </button>


            </div>


        </form>


    </div>



    <!-- ========================
         STATISTIK UTAMA
    ======================== -->

    <div class="cards">


        <div class="card">

            <div class="card-title">
                Total Antrean
            </div>

            <div class="card-number">
                {{ $total }}
            </div>

            <div class="card-description">
                Seluruh pelayanan
            </div>

        </div>



        <div class="card">

            <div class="card-title">
                Pelayanan A
            </div>

            <div class="card-number">
                {{ $totalA }}
            </div>

            <div class="card-description">
                Pasang Baru
            </div>

        </div>



        <div class="card">

            <div class="card-title">
                Pelayanan B
            </div>

            <div class="card-number">
                {{ $totalB }}
            </div>

            <div class="card-description">
                Penagihan
            </div>

        </div>



        <div class="card">

            <div class="card-title">
                Pelayanan C
            </div>

            <div class="card-number">
                {{ $totalC }}
            </div>

            <div class="card-description">
                Komplain
            </div>

        </div>


    </div>



    <!-- ========================
         STATUS
    ======================== -->

    <h2 class="status-title">
        Status Pelayanan
    </h2>


    <div class="status-cards">


        <div class="status-card">

            <div class="status-name">
                Menunggu
            </div>

            <div class="status-number">
                {{ $menunggu }}
            </div>

        </div>


        <div class="status-card">

            <div class="status-name">
                Dipanggil
            </div>

            <div class="status-number">
                {{ $dipanggil }}
            </div>

        </div>


        <div class="status-card">

            <div class="status-name">
                Diproses
            </div>

            <div class="status-number">
                {{ $diproses }}
            </div>

        </div>


        <div class="status-card">

            <div class="status-name">
                Selesai
            </div>

            <div class="status-number">
                {{ $selesai }}
            </div>

        </div>


        <div class="status-card">

            <div class="status-name">
                Batal
            </div>

            <div class="status-number">
                {{ $batal }}
            </div>

        </div>


    </div>



    <!-- ========================
         DATA GRAFIK
    ======================== -->

    @php

        $grafikData = $rekapHarian
            ->sortBy('tanggal')
            ->values();

    @endphp



    <!-- ========================
         LINE CHART
    ======================== -->

    <div class="chart-card">


        <div class="chart-header">


            <div>

                <h2>
                    Tren Jumlah Pelanggan
                </h2>

                <p>
                    Perkembangan jumlah pelanggan per hari
                    dari {{ $tanggalAwal }}
                    sampai {{ $tanggalAkhir }}
                </p>

            </div>


            <div class="chart-total">

                Total Pelanggan:
                {{ $total }}

            </div>


        </div>



        @if ($grafikData->count() > 0)


            <div
                class="chart-scroll"
                id="chartScroll"
            >

                <div
                    class="chart-inner"
                    id="chartInner"
                >

                    <canvas
                        id="pelangganChart"
                    ></canvas>


                    <div
                        class="chart-tooltip"
                        id="chartTooltip"
                    >

                        <div
                            class="chart-tooltip-date"
                            id="tooltipDate"
                        ></div>

                        <div
                            class="chart-tooltip-value"
                            id="tooltipValue"
                        ></div>

                    </div>


                </div>


            </div>


            <div class="chart-legend">

                <span class="legend-line"></span>

                Jumlah pelanggan per hari

            </div>


        @else


            <div class="chart-empty">

                Belum ada data pelanggan
                pada periode ini.

            </div>


        @endif


    </div>


<!-- ========================
     REKAP HARIAN
======================== -->
<div class="section-title">

    <div class="section-title-left">
        <h2>Rekap Harian</h2>
        <p>
            Periode {{ $tanggalAwal }} sampai {{ $tanggalAkhir }}
        </p>
    </div>

    <a
        href="{{ route('admin.laporan.export', [
            'tanggal_awal' => $tanggalAwal,
            'tanggal_akhir' => $tanggalAkhir
        ]) }}"
        class="btn-export"
    >
        EXPORT EXCEL
    </a>

</div>

<!-- ========================
     TABEL REKAP
======================== -->
<div class="table-container">

    <table>

        <thead>

            <tr>

                <th>
                    Tanggal
                </th>

                <th>
                    Total
                </th>

                <th>
                    Pelayanan A
                </th>

                <th>
                    Pelayanan B
                </th>

                <th>
                    Pelayanan C
                </th>

                <th>
                    Selesai
                </th>

                <th>
                    Batal
                </th>

            </tr>

        </thead>


        <tbody>

        @forelse ($rekapHarian as $rekap)

            <tr>

                <td>
                    {{ $rekap['tanggal'] }}
                </td>

                <td class="number">
                    {{ $rekap['total'] }}
                </td>

                <td>
                    {{ $rekap['a'] }}
                </td>

                <td>
                    {{ $rekap['b'] }}
                </td>

                <td>
                    {{ $rekap['c'] }}
                </td>

                <td>
                    {{ $rekap['selesai'] }}
                </td>

                <td>
                    {{ $rekap['batal'] }}
                </td>

            </tr>

        @empty

            <tr>

                <td
                    colspan="7"
                    class="empty"
                >
                    Belum ada data pada periode ini.
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>



@if ($grafikData->count() > 0)

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {


        /* =========================
           DATA
        ========================= */

        const dataGrafik = @json(
            $grafikData->map(function ($item) {

                return [
                    'tanggal' => $item['tanggal'],
                    'total' => $item['total']
                ];

            })->values()
        );


        const canvas =
            document.getElementById(
                'pelangganChart'
            );


        const chartInner =
            document.getElementById(
                'chartInner'
            );


        const chartScroll =
            document.getElementById(
                'chartScroll'
            );


        const tooltip =
            document.getElementById(
                'chartTooltip'
            );


        const tooltipDate =
            document.getElementById(
                'tooltipDate'
            );


        const tooltipValue =
            document.getElementById(
                'tooltipValue'
            );


        if (
            !canvas ||
            !dataGrafik.length
        ) {
            return;
        }



        let titikGrafik = [];


        /* =========================
           FORMAT TANGGAL
        ========================= */

        function formatTanggal(tanggal) {

            const date =
                new Date(
                    tanggal + 'T00:00:00'
                );


            return date.toLocaleDateString(
                'id-ID',
                {
                    day: '2-digit',
                    month: 'short'
                }
            );

        }


        function formatTanggalLengkap(tanggal) {

            const date =
                new Date(
                    tanggal + 'T00:00:00'
                );


            return date.toLocaleDateString(
                'id-ID',
                {
                    day: '2-digit',
                    month: 'long',
                    year: 'numeric'
                }
            );

        }



        /* =========================
           NILAI MAKSIMAL
        ========================= */

        function getNiceMaximum(maxValue) {

            if (maxValue <= 5) {
                return 5;
            }

            if (maxValue <= 10) {
                return 10;
            }

            const pembulatan =
                Math.pow(
                    10,
                    Math.floor(
                        Math.log10(maxValue)
                    )
                );


            return Math.ceil(
                maxValue / pembulatan
            ) * pembulatan;

        }



        /* =========================
           GAMBAR CHART
        ========================= */

        function gambarChart() {


            const minimumLebar =
                Math.max(
                    chartScroll.clientWidth,
                    dataGrafik.length * 85
                );


            chartInner.style.width =
                minimumLebar + 'px';


            const lebar =
                chartInner.clientWidth;


            const tinggi = 360;


            const ratio =
                window.devicePixelRatio || 1;


            canvas.width =
                lebar * ratio;


            canvas.height =
                tinggi * ratio;


            canvas.style.width =
                lebar + 'px';


            canvas.style.height =
                tinggi + 'px';


            const ctx =
                canvas.getContext('2d');


            ctx.setTransform(
                ratio,
                0,
                0,
                ratio,
                0,
                0
            );


            ctx.clearRect(
                0,
                0,
                lebar,
                tinggi
            );


            const padding = {
                atas: 30,
                kanan: 30,
                bawah: 60,
                kiri: 55
            };


            const lebarGrafik =
                lebar
                - padding.kiri
                - padding.kanan;


            const tinggiGrafik =
                tinggi
                - padding.atas
                - padding.bawah;


            const nilaiMaksimal =
                Math.max(
                    ...dataGrafik.map(
                        item => Number(item.total)
                    )
                );


            const batasAtas =
                getNiceMaximum(
                    nilaiMaksimal
                );


            /* =========================
               GRID DAN SUMBU Y
            ========================= */

            const jumlahGrid = 5;


            ctx.font =
                '12px Arial';


            ctx.textAlign =
                'right';


            ctx.textBaseline =
                'middle';


            for (
                let i = 0;
                i <= jumlahGrid;
                i++
            ) {


                const posisiY =
                    padding.atas
                    +
                    (
                        tinggiGrafik
                        / jumlahGrid
                    )
                    * i;


                ctx.beginPath();


                ctx.strokeStyle =
                    '#e5e7eb';


                ctx.lineWidth = 1;


                ctx.moveTo(
                    padding.kiri,
                    posisiY
                );


                ctx.lineTo(
                    lebar - padding.kanan,
                    posisiY
                );


                ctx.stroke();


                const nilai =
                    Math.round(
                        batasAtas
                        -
                        (
                            batasAtas
                            / jumlahGrid
                        )
                        * i
                    );


                ctx.fillStyle =
                    '#9ca3af';


                ctx.fillText(
                    nilai,
                    padding.kiri - 12,
                    posisiY
                );

            }



            /* =========================
               POSISI TITIK
            ========================= */

            titikGrafik = [];


            const jumlahData =
                dataGrafik.length;


            dataGrafik.forEach(
                function (
                    item,
                    index
                ) {


                    let posisiX;


                    if (jumlahData === 1) {

                        posisiX =
                            padding.kiri
                            +
                            lebarGrafik / 2;

                    } else {

                        posisiX =
                            padding.kiri
                            +
                            (
                                lebarGrafik
                                /
                                (jumlahData - 1)
                            )
                            *
                            index;

                    }


                    const posisiY =
                        padding.atas
                        +
                        tinggiGrafik
                        -
                        (
                            Number(item.total)
                            /
                            batasAtas
                        )
                        *
                        tinggiGrafik;


                    titikGrafik.push({

                        x: posisiX,

                        y: posisiY,

                        tanggal:
                            item.tanggal,

                        total:
                            Number(item.total)

                    });


                }
            );



            /* =========================
               AREA TRANSPARAN
            ========================= */

            if (
                titikGrafik.length > 1
            ) {


                const gradient =
                    ctx.createLinearGradient(
                        0,
                        padding.atas,
                        0,
                        padding.atas
                        +
                        tinggiGrafik
                    );


                gradient.addColorStop(
                    0,
                    'rgba(37, 99, 235, 0.20)'
                );


                gradient.addColorStop(
                    1,
                    'rgba(37, 99, 235, 0.01)'
                );


                ctx.beginPath();


                ctx.moveTo(
                    titikGrafik[0].x,
                    padding.atas
                    +
                    tinggiGrafik
                );


                titikGrafik.forEach(
                    function (point) {

                        ctx.lineTo(
                            point.x,
                            point.y
                        );

                    }
                );


                ctx.lineTo(
                    titikGrafik[
                        titikGrafik.length - 1
                    ].x,
                    padding.atas
                    +
                    tinggiGrafik
                );


                ctx.closePath();


                ctx.fillStyle =
                    gradient;


                ctx.fill();

            }



            /* =========================
               GARIS UTAMA
            ========================= */

            if (
                titikGrafik.length > 1
            ) {


                ctx.beginPath();


                ctx.strokeStyle =
                    '#2563eb';


                ctx.lineWidth = 3;


                ctx.lineJoin =
                    'round';


                ctx.lineCap =
                    'round';


                titikGrafik.forEach(
                    function (
                        point,
                        index
                    ) {


                        if (index === 0) {

                            ctx.moveTo(
                                point.x,
                                point.y
                            );

                        } else {

                            ctx.lineTo(
                                point.x,
                                point.y
                            );

                        }


                    }
                );


                ctx.stroke();

            }



            /* =========================
               TITIK DATA
            ========================= */

            titikGrafik.forEach(
                function (point) {


                    ctx.beginPath();


                    ctx.arc(
                        point.x,
                        point.y,
                        6,
                        0,
                        Math.PI * 2
                    );


                    ctx.fillStyle =
                        '#ffffff';


                    ctx.fill();


                    ctx.lineWidth = 3;


                    ctx.strokeStyle =
                        '#2563eb';


                    ctx.stroke();



                    /* ANGKA */

                    ctx.fillStyle =
                        '#1f2937';


                    ctx.font =
                        'bold 12px Arial';


                    ctx.textAlign =
                        'center';


                    ctx.textBaseline =
                        'bottom';


                    ctx.fillText(
                        point.total,
                        point.x,
                        point.y - 10
                    );



                    /* TANGGAL */

                    ctx.fillStyle =
                        '#6b7280';


                    ctx.font =
                        '11px Arial';


                    ctx.textBaseline =
                        'top';


                    ctx.fillText(
                        formatTanggal(
                            point.tanggal
                        ),
                        point.x,
                        padding.atas
                        +
                        tinggiGrafik
                        +
                        18
                    );


                }
            );



            /* =========================
               LABEL SUMBU
            ========================= */

            ctx.save();


            ctx.translate(
                16,
                padding.atas
                +
                tinggiGrafik / 2
            );


            ctx.rotate(
                -Math.PI / 2
            );


            ctx.fillStyle =
                '#6b7280';


            ctx.font =
                '12px Arial';


            ctx.textAlign =
                'center';


            ctx.fillText(
                'Jumlah Pelanggan',
                0,
                0
            );


            ctx.restore();


        }



        /* =========================
           TOOLTIP
        ========================= */

        canvas.addEventListener(
            'mousemove',
            function (event) {


                const rect =
                    canvas.getBoundingClientRect();


                const mouseX =
                    event.clientX
                    -
                    rect.left;


                const mouseY =
                    event.clientY
                    -
                    rect.top;


                let titikTerdekat =
                    null;


                let jarakTerdekat =
                    20;


                titikGrafik.forEach(
                    function (point) {


                        const jarak =
                            Math.sqrt(
                                Math.pow(
                                    mouseX - point.x,
                                    2
                                )
                                +
                                Math.pow(
                                    mouseY - point.y,
                                    2
                                )
                            );


                        if (
                            jarak
                            <
                            jarakTerdekat
                        ) {

                            jarakTerdekat =
                                jarak;


                            titikTerdekat =
                                point;

                        }


                    }
                );


                if (!titikTerdekat) {

                    tooltip.style.display =
                        'none';

                    canvas.style.cursor =
                        'default';

                    return;

                }


                canvas.style.cursor =
                    'pointer';


                tooltipDate.textContent =
                    formatTanggalLengkap(
                        titikTerdekat.tanggal
                    );


                tooltipValue.textContent =
                    titikTerdekat.total
                    +
                    ' pelanggan';


                tooltip.style.display =
                    'block';


                let posisiLeft =
                    titikTerdekat.x
                    + 15;


                let posisiTop =
                    titikTerdekat.y
                    - 65;


                if (
                    posisiLeft + 150
                    >
                    chartInner.clientWidth
                ) {

                    posisiLeft =
                        titikTerdekat.x
                        - 155;

                }


                if (posisiTop < 0) {

                    posisiTop =
                        titikTerdekat.y
                        + 15;

                }


                tooltip.style.left =
                    posisiLeft + 'px';


                tooltip.style.top =
                    posisiTop + 'px';


            }
        );


        canvas.addEventListener(
            'mouseleave',
            function () {

                tooltip.style.display =
                    'none';

                canvas.style.cursor =
                    'default';

            }
        );



        /* =========================
           RESIZE
        ========================= */

        let resizeTimer;


        window.addEventListener(
            'resize',
            function () {


                clearTimeout(
                    resizeTimer
                );


                resizeTimer =
                    setTimeout(
                        gambarChart,
                        150
                    );


            }
        );


        gambarChart();


    }
);

</script>

@endif


</body>

</html>