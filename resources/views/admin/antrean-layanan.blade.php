<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Antrean {{ $kode }} - Dashboard Admin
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
           ALERT
        ======================== */

        .alert {
            margin-bottom: 20px;

            padding: 13px;

            background: #dcfce7;

            color: #166534;

            border-radius: 8px;
        }


        .alert-error {
            margin-bottom: 20px;

            padding: 13px;

            background: #fee2e2;

            color: #991b1b;

            border-radius: 8px;
        }


        /* ========================
           NOMOR ANTREAN BESAR
        ======================== */

        .queue-display {
            display: grid;

            grid-template-columns:
                1fr
                1fr;

            gap: 20px;

            margin-bottom: 25px;
        }


        .queue-box {
            min-height: 350px;

            padding: 30px;

            display: flex;

            flex-direction: column;

            justify-content: center;

            background: white;

            border: 1px solid #e5e7eb;

            border-radius: 16px;

            text-align: center;
        }


        .queue-box.primary {
            border: 2px solid #2563eb;
        }


        .queue-label {
            margin-bottom: 10px;

            color: #6b7280;

            font-size: 16px;

            font-weight: bold;
        }


        .queue-number {
            margin: 15px 0;

            color: #2563eb;

            font-size: 76px;

            font-weight: bold;

            line-height: 1;
        }


        .queue-name {
            margin-top: 10px;

            font-size: 18px;

            font-weight: bold;
        }


        .queue-service {
            margin-top: 6px;

            color: #6b7280;
        }


        /* ========================
           TOMBOL PANGGIL BESAR
        ======================== */

        .btn-next {
            width: 100%;

            margin-top: 22px;

            padding: 15px;

            border: none;

            border-radius: 9px;

            background: #16a34a;

            color: white;

            font-size: 17px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;
        }


        .btn-next:hover {
            background: #15803d;
        }


        /* ========================
           PROSES & SELESAI BESAR
        ======================== */

        .btn-active {
            width: 100%;

            margin-top: 22px;

            padding: 15px;

            border: none;

            border-radius: 9px;

            color: white;

            font-size: 17px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;
        }


        .btn-active.process {
            background: #2563eb;
        }


        .btn-active.process:hover {
            background: #1d4ed8;
        }


        .btn-active.finish {
            background: #16a34a;
        }


        .btn-active.finish:hover {
            background: #15803d;
        }


        /* ========================
           WARNING
        ======================== */

        .queue-warning {
            margin-top: 20px;

            padding: 12px;

            background: #fef3c7;

            color: #92400e;

            border-radius: 8px;

            font-size: 14px;
        }


        /* ========================
           STATISTIK
        ======================== */

        .stats {
            display: grid;

            grid-template-columns:
                repeat(5, 1fr);

            gap: 12px;

            margin-bottom: 30px;
        }


        .stat {
            padding: 16px;

            background: white;

            border: 1px solid #e5e7eb;

            border-radius: 10px;
        }


        .stat-label {
            color: #6b7280;

            font-size: 13px;
        }


        .stat-number {
            margin-top: 7px;

            font-size: 27px;

            font-weight: bold;
        }


        /* ========================
           JUDUL TABEL
        ======================== */

        .table-title {
            margin-bottom: 15px;
        }


        .table-title h2 {
            margin: 0;
        }


        .table-title p {
            margin: 5px 0 0;

            color: #6b7280;
        }


        /* ========================
           TABEL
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

            vertical-align: middle;
        }


        .nomor-table {
            color: #2563eb;

            font-size: 21px;

            font-weight: bold;
        }

        .col-id-pelanggan {
            width: 250px !important;
            max-width: 250px !important;
            white-space: normal !important;
            overflow-wrap: break-word;
            word-break: break-word;
            vertical-align: middle;
        }

        .col-keperluan {
            width: 170px;
            max-width: 170px;
            font-size: 13px;
        }


        /* ========================
           STATUS
        ======================== */

        .status {
            display: inline-block;

            padding: 6px 12px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;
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


        /* ========================
           TOMBOL TABEL
        ======================== */

        .actions {
            display: flex;

            gap: 6px;

            flex-wrap: wrap;
        }


        .actions form {
            margin: 0;
        }


        .actions button {
            padding: 8px 8px;

            border: none;

            border-radius: 6px;

            font-size: 10px;

            font-weight: bold;

            cursor: pointer;
        }


        .btn-call {
            background: #16a34a;

            color: white;
        }


        .btn-call:hover {
            background: #15803d;
        }


        .btn-process {
            background: #2563eb;

            color: white;
        }


        .btn-process:hover {
            background: #1d4ed8;
        }


        .btn-finish {
            background: #374151;

            color: white;
        }


        .btn-finish:hover {
            background: #1f2937;
        }


        .btn-cancel {
            background: #dc2626;

            color: white;
        }


        .btn-cancel:hover {
            background: #b91c1c;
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


            .stats {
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


            .queue-display {
                grid-template-columns: 1fr;
            }


            .queue-number {
                font-size: 58px;
            }


            .stats {
                grid-template-columns:
                    repeat(2, 1fr);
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
                Dashboard Admin Antrean
            </h1>


            <p>
                Kelola pelayanan antrean pelanggan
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
            class="{{ $kode == 'A' ? 'active' : '' }}"
        >

            ANTREAN A


            <small>
                Pasang Baru
            </small>

        </a>


        <a
            href="{{ route('admin.antrean.layanan', 'B') }}"
            class="{{ $kode == 'B' ? 'active' : '' }}"
        >

            ANTREAN B


            <small>
                Penagihan
            </small>

        </a>


        <a
            href="{{ route('admin.antrean.layanan', 'C') }}"
            class="{{ $kode == 'C' ? 'active' : '' }}"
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
        >

            LAPORAN


            <small>
                Statistik
            </small>

        </a>


    </div>



    <!-- ========================
         ALERT
    ======================== -->

    @if (session('success'))

        <div class="alert">

            {{ session('success') }}

        </div>

    @endif


    @if (session('error'))

        <div class="alert-error">

            {{ session('error') }}

        </div>

    @endif



    <!-- ========================
         NOMOR ANTREAN BESAR
    ======================== -->

    <div class="queue-display">



        <!-- ========================
             SEDANG DIPANGGIL
        ======================== -->

        <div class="queue-box primary">


            <div class="queue-label">

                Sedang Dipanggil

            </div>


            <div class="queue-number">


                @if ($sedangDipanggil)

                    {{ $sedangDipanggil->nomor_antrean }}

                @else

                    -

                @endif


            </div>



            @if ($sedangDipanggil)


                <div class="queue-name">

                    {{ $sedangDipanggil->nama }}

                </div>


                <div class="queue-service">

                    {{ $sedangDipanggil->keperluan }}

                </div>


                <div class="queue-service">

                    Status:

                    <strong>

                        {{ $sedangDipanggil->status }}

                    </strong>

                </div>

@if ($sedangDipanggil->status == 'Dipanggil')


<form
action="{{ route('admin.antrean.panggil-ulang', $sedangDipanggil) }}"
method="POST"
onsubmit="sessionStorage.setItem('suara_panggil','1')"
>

@csrf

<input 
type="hidden"
name="ulang"
value="1"
>

@csrf


<button
type="submit"
class="btn-active process"
>
    PANGGIL ULANG

</button>


</form>



<form
    action="{{ route('admin.antrean.status', $sedangDipanggil) }}"
    method="POST"
>

@csrf
@method('PATCH')


<input
    type="hidden"
    name="status"
    value="Selesai"
>


<button
    type="submit"
    class="btn-active finish"
>

    SELESAI

</button>


</form>


@endif

                <!-- ========================
                     TOMBOL SELESAI BESAR
                ======================== -->

                @if ($sedangDipanggil->status == 'Diproses')


                    <form
                        action="{{ route('admin.antrean.status', $sedangDipanggil) }}"
                        method="POST"
                    >

                        @csrf

                        @method('PATCH')


                        <input
                            type="hidden"
                            name="status"
                            value="Selesai"
                        >


                        <button
                            type="submit"
                            class="btn-active finish"
                        >

                            SELESAI
                            {{ $sedangDipanggil->nomor_antrean }}

                        </button>


                    </form>


                @endif



            @else


                <div class="queue-service">

                    Belum ada antrean yang sedang dipanggil.

                </div>


            @endif


        </div>



        <!-- ========================
             ANTREAN BERIKUTNYA
        ======================== -->

        <div class="queue-box">


            <div class="queue-label">

                Antrean Berikutnya

            </div>


            <div class="queue-number">


                @if ($antreanBerikutnya)
                  

                @else

                    -

                @endif


            </div>



            @if ($antreanBerikutnya)


                <div class="queue-name">

                    {{ $antreanBerikutnya->nama }}

                </div>


                <div class="queue-service">

                    {{ $antreanBerikutnya->keperluan }}

                </div>



                @if (!$sedangDipanggil)


                   <form
    action="{{ route('admin.antrean.panggil-berikutnya', $kode) }}"
    method="POST"
    onsubmit="sessionStorage.setItem('suara_panggil','1')"
>

                        @csrf


                        <button
type="submit"
class="btn-active process"
>

                            PANGGIL
                     

                        </button>


                    </form>


                @else


                    <div class="queue-warning">

                        Selesaikan antrean

                        <strong>

                            {{ $sedangDipanggil->nomor_antrean }}

                        </strong>

                        terlebih dahulu.

                    </div>


                @endif



            @else


                <div class="queue-service">

                    Tidak ada antrean yang menunggu.

                </div>


            @endif


        </div>


    </div>



    <!-- ========================
         STATISTIK
    ======================== -->

    <div class="stats">


        <div class="stat">


            <div class="stat-label">

                Total

            </div>


            <div class="stat-number">

                {{ $total }}

            </div>


        </div>



        <div class="stat">


            <div class="stat-label">

                Menunggu

            </div>


            <div class="stat-number">

                {{ $menunggu }}

            </div>


        </div>



        <div class="stat">


            <div class="stat-label">

                Dipanggil

            </div>


            <div class="stat-number">

                {{ $dipanggil }}

            </div>


        </div>



        <div class="stat">


            <div class="stat-label">

                Diproses

            </div>


            <div class="stat-number">

                {{ $diproses }}

            </div>


        </div>



        <div class="stat">


            <div class="stat-label">

                Selesai

            </div>


            <div class="stat-number">

                {{ $selesai }}

            </div>


        </div>


    </div>



    <!-- ========================
         JUDUL TABEL
    ======================== -->

    <div class="table-title">


        <h2>

            Antrean {{ $kode }}

        </h2>


        <p>

            {{ $namaLayanan }}

        </p>


    </div>



    <!-- ========================
         TABEL ANTREAN
    ======================== -->

    <div class="table-container">


        <table>


            <thead>


                <tr>

<th class="col-id-pelanggan">
    ID Pelanggan / No. Meter / No. Registrasi / No. Agenda
</th>

<th>
    Nama
</th>

<th>
    Nomor Telepon
</th>

<th>
    Alamat
</th>

<th class="col-keperluan">
    Keperluan
</th>

<th>
    Status
</th>

<th>
    Aksi
</th>

                </tr>


            </thead>



            <tbody>


            @forelse ($antreans as $antrean)


                <tr>


                    <td class="col-id-pelanggan">
    {{ $antrean->id_pelanggan }}
</td>


<td>
    {{ $antrean->nama }}
</td>


<td>
    {{ $antrean->telepon }}
</td>


<td>
    {{ $antrean->alamat }}
</td>


<td class="col-keperluan">
    {{ $antrean->keperluan }}
</td>



                    <td>


                        @if ($antrean->status == 'Menunggu')


                            <span class="status menunggu">

                                Menunggu

                            </span>


                        @elseif ($antrean->status == 'Dipanggil')


                            <span class="status dipanggil">

                                Dipanggil

                            </span>


                        @elseif ($antrean->status == 'Diproses')


                            <span class="status diproses">

                                Diproses

                            </span>


                        @elseif ($antrean->status == 'Selesai')


                            <span class="status selesai">

                                Selesai

                            </span>


                        @elseif ($antrean->status == 'Batal')


                            <span class="status batal">

                                Batal

                            </span>


                        @else


                            <span class="status">

                                {{ $antrean->status }}

                            </span>


                        @endif


                    </td>



                    <td>


                        <div class="actions">



                            <!-- PANGGIL -->

                            @if ($antrean->status == 'Menunggu')


                                <form
                                    action="{{ route('admin.antrean.status', $antrean) }}"
                                    method="POST"
                                >

                                    @csrf

                                    @method('PATCH')


                                    <input
                                        type="hidden"
                                        name="status"
                                        value="Dipanggil"
                                    >


                                    <button
                                        type="submit"
                                        class="btn-call"
                                    >

                                        Panggil

                                    </button>


                                </form>


                            @endif



                            <!-- PROSES -->

                            @if ($antrean->status == 'Dipanggil')


                                <form
                                    action="{{ route('admin.antrean.status', $antrean) }}"
                                    method="POST"
                                >

                                    @csrf

                                    @method('PATCH')


                                    <input
                                        type="hidden"
                                        name="status"
                                        value="Diproses"
                                    >


                                    <button
                                        type="submit"
                                        class="btn-process"
                                    >

                                        Proses

                                    </button>


                                </form>


                            @endif



                            <!-- SELESAI -->

                            @if ($antrean->status == 'Diproses')


                                <form
                                    action="{{ route('admin.antrean.status', $antrean) }}"
                                    method="POST"
                                >

                                    @csrf

                                    @method('PATCH')


                                    <input
                                        type="hidden"
                                        name="status"
                                        value="Selesai"
                                    >


                                    <button
                                        type="submit"
                                        class="btn-finish"
                                    >

                                        Selesai

                                    </button>


                                </form>


                            @endif



                            <!-- BATAL -->

                            @if (
                                $antrean->status != 'Selesai'
                                &&
                                $antrean->status != 'Batal'
                            )


                                <form
                                    action="{{ route('admin.antrean.status', $antrean) }}"
                                    method="POST"
                                >

                                    @csrf

                                    @method('PATCH')


                                    <input
                                        type="hidden"
                                        name="status"
                                        value="Batal"
                                    >


                                    <button
                                        type="submit"
                                        class="btn-cancel"
                                    >

                                        Batal

                                    </button>


                                </form>


                            @endif


                        </div>


                    </td>


                </tr>



            @empty


                <tr>


                    <td
                        colspan="8"
                        class="empty"
                    >

                        Belum ada antrean Pelayanan
                        {{ $kode }}
                        hari ini.

                    </td>


                </tr>


            @endforelse


            </tbody>


        </table>


    </div>


</div>


<script>

function suaraAntrean(nomor, nama, layanan)
{
    let teks =
    "Nomor antrean " +
    nomor +
    ", atas nama " +
    nama +
    ", silakan menuju pelayanan " +
    layanan;

    let suara = new SpeechSynthesisUtterance(teks);

    suara.lang = "id-ID";
    suara.rate = 0.85;
    suara.pitch = 1;
    suara.volume = 1;

    window.speechSynthesis.cancel();
    window.speechSynthesis.speak(suara);
}


@if($sedangDipanggil)

if(sessionStorage.getItem('suara_panggil') === '1')
{
    sessionStorage.removeItem('suara_panggil');

    setTimeout(function(){

        suaraAntrean(
            "{{ $sedangDipanggil->nomor_antrean }}",
            "{{ $sedangDipanggil->nama }}",
            "{{ $sedangDipanggil->kode_layanan }}"
        );

    },500);
}

@endif
</script>

</body>

</html>