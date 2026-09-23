<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <!-- Refresh otomatis setiap 5 detik -->
    <meta http-equiv="refresh" content="5">

    <title>Status Antrean</title>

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
            max-width: 480px;
            margin: 40px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        h2 {
            margin-bottom: 5px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 20px;
        }

        .nomor {
            font-size: 60px;
            font-weight: bold;
            color: #2563eb;
            margin: 20px 0;
        }

        .status {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .dipanggil {
            background: #dcfce7;
            color: #166534;
        }

        .diproses {
            background: #dbeafe;
            color: #1e40af;
        }

        .selesai {
            background: #e5e7eb;
            color: #374151;
        }

        .batal {
            background: #fee2e2;
            color: #991b1b;
        }

        .pesan {
            margin-top: 25px;
            padding: 18px;
            border-radius: 10px;
            background: #f9fafb;
        }

        .pelayanan {
            margin-top: 20px;
            padding: 15px;
            background: #eff6ff;
            border-radius: 10px;
        }

        .pelayanan strong {
            display: block;
            margin-top: 5px;
            font-size: 22px;
            color: #2563eb;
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

        .refresh-info {
            margin-top: 20px;
            font-size: 13px;
            color: #9ca3af;
        }

        .button {
            display: block;
            margin-top: 20px;
            padding: 13px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-weight: bold;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="card">

        <h2>Status Antrean</h2>

        <div class="subtitle">
            Nomor antrean Anda
        </div>

        <div class="nomor">
            {{ $antrean->nomor_antrean }}
        </div>

        @if ($antrean->status == 'Menunggu')

            <div class="status menunggu">
                MENUNGGU
            </div>

            <div class="pesan">
                Mohon menunggu hingga nomor antrean Anda dipanggil.
            </div>

        @elseif ($antrean->status == 'Dipanggil')

            <div class="status dipanggil">
                DIPANGGIL
            </div>

            <div class="pesan">
                <strong>
                    Nomor Anda telah dipanggil.
                </strong>

                <br><br>

                Silakan menuju Pelayanan
                {{ $antrean->kode_layanan }}.
            </div>

        @elseif ($antrean->status == 'Diproses')

            <div class="status diproses">
                SEDANG DIPROSES
            </div>

            <div class="pesan">
                Pelayanan Anda sedang diproses oleh petugas.
            </div>

        @elseif ($antrean->status == 'Selesai')

            <div class="status selesai">
                SELESAI
            </div>

            <div class="pesan">
                Pelayanan Anda telah selesai.
            </div>

        @elseif ($antrean->status == 'Batal')

            <div class="status batal">
                DIBATALKAN
            </div>

            <div class="pesan">
                Antrean ini telah dibatalkan.
            </div>

        @endif

        <div class="pelayanan">

            Tujuan

            <strong>
                Pelayanan {{ $antrean->kode_layanan }}
            </strong>

        </div>

        <div class="detail">

            <div class="row">

                <span>Nama</span>

                <span>
                    {{ $antrean->nama }}
                </span>

            </div>

            <div class="row">

                <span>Keperluan</span>

                <span>
                    {{ $antrean->keperluan }}
                </span>

            </div>

            <div class="row">

                <span>Tanggal</span>

                <span>
                    {{ $antrean->tanggal_antrean }}
                </span>

            </div>

        </div>

        <div class="refresh-info">
            Status diperbarui otomatis setiap 5 detik.
        </div>

        <a
            href="{{ route('pelanggan.form') }}"
            class="button"
        >
            Kembali ke Halaman Utama
        </a>

    </div>

</div>

</body>
</html>