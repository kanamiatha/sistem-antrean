<!DOCTYPE html>
<html lang="id">

<head>

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Tiket Antrean</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            color: #1f2937;
        }

        .container {
            width: 100%;
            max-width: 450px;
            margin: 40px auto;
            padding: 20px;
        }

        .ticket {
            background: white;
            text-align: center;
            padding: 30px;
            border-radius: 16px;
            box-shadow:
                0 8px 25px
                rgba(0, 0, 0, 0.08);
        }

        h2 {
            margin-bottom: 5px;
        }

        .subtitle {
            color: #6b7280;
        }

        .nomor {
            margin: 25px 0;
            color: #2563eb;
            font-size: 64px;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 9px 18px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 20px;
            font-weight: bold;
        }

        .layanan {
            margin-top: 25px;
            padding: 15px;
            background: #eff6ff;
            border-radius: 10px;
        }

        .layanan strong {
            display: block;
            margin-top: 5px;
            color: #2563eb;
            font-size: 20px;
        }

        .detail {
            margin-top: 25px;
            text-align: left;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .row span:first-child {
            color: #6b7280;
        }

        .row span:last-child {
            font-weight: bold;
            text-align: right;
        }

        .button {
            display: block;
            margin-top: 25px;
            padding: 13px;
            background: #2563eb;
            color: white;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
            border: none;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
        }

        .button:hover {
            background: #1d4ed8;
        }

        /* ========================
           TOMBOL PRINT
        ======================== */

        .print-button {
            display: block;
            margin-top: 12px;
            padding: 13px;
            background: #16a34a;
            color: white;
            border-radius: 9px;
            border: none;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .print-button:hover {
            background: #15803d;
        }

        /* ========================
           MOBILE
        ======================== */

        @media (max-width: 500px) {

            .container {
                margin: 20px auto;
                padding: 15px;
            }

            .ticket {
                padding: 25px 20px;
            }

            .nomor {
                font-size: 56px;
            }

        }


        /* ==================================================
           PRINT / THERMAL PRINTER
           ================================================== */

        @media print {

            @page {
                size: 58mm auto;
                margin: 0;
            }

            html,
            body {
                width: 58mm;
                margin: 0;
                padding: 0;
                background: white;
            }

            body {
                font-family: Arial, sans-serif;
                color: #000;
            }

            .container {
                width: 58mm;
                max-width: 58mm;
                margin: 0;
                padding: 0;
            }

            .ticket {
                width: 58mm;
                max-width: 58mm;
                padding: 5mm 4mm;
                margin: 0;
                border-radius: 0;
                box-shadow: none;
            }

            /*
             * Elemen yang tidak perlu dicetak
             */
            .no-print {
                display: none !important;
            }

            /*
             * Judul tiket
             */
            h2 {
                font-size: 16px;
                margin: 0 0 4px 0;
            }

            .subtitle {
                font-size: 11px;
                color: #000;
            }

            /*
             * Nomor antrean
             */
            .nomor {
                margin: 8px 0;
                color: #000;
                font-size: 42px;
                font-weight: bold;
            }

            /*
             * Status
             */
            .status {
                display: inline-block;
                padding: 3px 8px;
                background: white;
                color: #000;
                border: 1px solid #000;
                border-radius: 10px;
                font-size: 10px;
            }

            /*
             * Pelayanan
             */
            .layanan {
                margin-top: 12px;
                padding: 8px 0;
                background: white;
                border-top: 1px dashed #000;
                border-bottom: 1px dashed #000;
                border-radius: 0;
                font-size: 10px;
            }

            .layanan strong {
                margin-top: 3px;
                color: #000;
                font-size: 15px;
            }

            /*
             * Detail
             */
            .detail {
                margin-top: 8px;
            }

            .row {
                padding: 5px 0;
                border-bottom: 1px dashed #999;
                font-size: 10px;
            }

            .row span:first-child {
                color: #000;
            }

            .row span:last-child {
                font-weight: bold;
            }

        }

    </style>

</head>


<body>

<div class="container">

    <div class="ticket">

        <h2>
            Antrean Berhasil Dibuat
        </h2>

        <div class="subtitle">
            Nomor Antrean Anda
        </div>

        <div class="nomor">
            {{ $antrean->nomor_antrean }}
        </div>

        <div class="status">
            {{ $antrean->status }}
        </div>


        <div class="layanan">

            Tujuan Pelayanan

            <strong>
                Pelayanan {{ $antrean->kode_layanan }}
            </strong>

        </div>


        <div class="detail">

            <div class="row">

                <span>
                    ID Pelanggan
                </span>

                <span>
                    {{ $antrean->id_pelanggan }}
                </span>

            </div>


            <div class="row">

                <span>
                    Nama
                </span>

                <span>
                    {{ $antrean->nama }}
                </span>

            </div>


            <div class="row">

                <span>
                    Keperluan
                </span>

                <span>
                    {{ $antrean->keperluan }}
                </span>

            </div>


            <div class="row">

                <span>
                    Tanggal
                </span>

                <span>
                    {{ $antrean->tanggal_antrean }}
                </span>

            </div>

        </div>


        <!-- =====================================
             TOMBOL AKSI
             ===================================== -->

        <div class="no-print">

            <!-- Ambil antrean baru -->

            <a
                href="{{ route('pelanggan.form') }}"
                class="button"
            >
                Ambil Antrean Baru
            </a>


            <!-- Cetak tiket -->

            <button
                type="button"
                class="print-button"
                onclick="window.print()"
            >
                🖨️ Cetak Tiket
            </button>

        </div>


    </div>

</div>

</body>

</html>