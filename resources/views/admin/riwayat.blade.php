<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Riwayat Antrean</title>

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
           FILTER
        ======================== */

        .filter-card {
            background: white;

            border-radius: 12px;

            padding: 25px;

            margin-bottom: 25px;

            border: 1px solid #e5e7eb;
        }

        .filter-card h2 {
            margin-top: 0;
            margin-bottom: 22px;

            font-size: 22px;
        }

        .filter-grid {
            display: grid;

            grid-template-columns:
                2fr
                1fr
                1fr
                1fr
                auto;

            gap: 12px;

            align-items: end;
        }

        .form-group {
            width: 100%;
        }

        .form-group label {
            display: block;

            margin-bottom: 7px;

            font-size: 13px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;

            padding: 12px;

            border: 1px solid #d1d5db;
            border-radius: 7px;

            font-size: 14px;

            outline: none;

            background: white;
        }

        input:focus,
        select:focus {
            border-color: #2563eb;
        }

        .filter-button {
            min-height: 43px;

            border: none;

            background: #2563eb;
            color: white;

            padding: 12px 20px;

            border-radius: 7px;

            cursor: pointer;

            font-weight: bold;
            font-size: 14px;

            transition: 0.2s;
        }

        .filter-button:hover {
            background: #1d4ed8;
        }


        /* ========================
           HAPUS PENCARIAN
        ======================== */

        .reset-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            margin-top: 15px;

            width: 42px;
            height: 42px;

            border-radius: 8px;

            background: #fee2e2;

            text-decoration: none;

            cursor: pointer;

            transition: 0.2s;
        }

        .reset-button svg {
            width: 25px;
            height: 25px;

            fill: #dc2626;
        }

        .reset-button:hover {
            background: #fecaca;
        }

        .reset-button:hover svg {
            fill: #b91c1c;
        }


        /* ========================
           JUMLAH DATA
        ======================== */

        .result-info {
            margin-bottom: 12px;

            color: #6b7280;
        }


        /* ========================
           TABLE
        ======================== */

        .table-container {
            background: white;

            border-radius: 12px;

            border: 1px solid #e5e7eb;

            overflow-x: auto;
        }

        table {
            width: 100%;

            border-collapse: collapse;

            min-width: 850px;
        }

        th {
            background: #f9fafb;

            padding: 14px;

            text-align: left;

            font-size: 13px;

            color: #4b5563;
        }

        td {
            padding: 14px;

            border-top: 1px solid #e5e7eb;

            vertical-align: middle;
        }

        .nomor {
            color: #2563eb;

            font-weight: bold;

            font-size: 18px;
        }

        .empty {
            text-align: center;

            padding: 40px;

            color: #6b7280;
        }


        /* ========================
           PAGINATION
        ======================== */

        .pagination {
            margin-top: 20px;
        }

        .pagination svg {
            width: 20px;
            height: 20px;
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

            .filter-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-button {
                width: 100%;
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

            .filter-button {
                width: 100%;
            }

        }


        @media (max-width: 600px) {

            .header-content {
                align-items: center;

                gap: 15px;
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
                Riwayat Antrean
            </h1>

            <p>
                Data seluruh pelayanan antrean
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
            class="active"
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
         FILTER
    ======================== -->

    <div class="filter-card">


        <h2>
            Cari dan Filter Data
        </h2>


        <form
            method="GET"
            action="{{ route('admin.riwayat') }}"
        >


            <div class="filter-grid">


                <div class="form-group">

                    <label>
                        Cari
                    </label>

                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Nomor antrean, ID atau nama pelanggan"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal"
                        value="{{ request('tanggal') }}"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Pelayanan
                    </label>

                    <select name="kode">

                        <option value="">
                            Semua
                        </option>

                        <option
                            value="A"
                            {{ request('kode') == 'A' ? 'selected' : '' }}
                        >
                            A - Pasang Baru
                        </option>

                        <option
                            value="B"
                            {{ request('kode') == 'B' ? 'selected' : '' }}
                        >
                            B - Penagihan
                        </option>

                        <option
                            value="C"
                            {{ request('kode') == 'C' ? 'selected' : '' }}
                        >
                            C - Komplain
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>
                        Status
                    </label>

                    <select name="status">

                        <option value="">
                            Semua
                        </option>

                        <option
                            value="Menunggu"
                            {{ request('status') == 'Menunggu' ? 'selected' : '' }}
                        >
                            Menunggu
                        </option>

                        <option
                            value="Dipanggil"
                            {{ request('status') == 'Dipanggil' ? 'selected' : '' }}
                        >
                            Dipanggil
                        </option>

                        <option
                            value="Diproses"
                            {{ request('status') == 'Diproses' ? 'selected' : '' }}
                        >
                            Diproses
                        </option>

                        <option
                            value="Selesai"
                            {{ request('status') == 'Selesai' ? 'selected' : '' }}
                        >
                            Selesai
                        </option>

                        <option
                            value="Batal"
                            {{ request('status') == 'Batal' ? 'selected' : '' }}
                        >
                            Batal
                        </option>

                    </select>

                </div>


                <button
                    type="submit"
                    class="filter-button"
                >
                    Tampilkan
                </button>


            </div>


        </form>


        <!-- HAPUS PENCARIAN -->

        <a
            href="{{ route('admin.riwayat') }}"
            class="reset-button"
            title="Hapus Pencarian"
            aria-label="Hapus Pencarian"
        >

            <svg
                viewBox="0 0 24 24"
                aria-hidden="true"
            >

                <path
                    d="M8 4h8l1 2h3v2H4V6h3l1-2Z"
                />

                <path
                    d="M6 9h12l-1 12H7L6 9Z"
                />

                <rect
                    x="9"
                    y="11"
                    width="2"
                    height="7"
                    rx="1"
                />

                <rect
                    x="13"
                    y="11"
                    width="2"
                    height="7"
                    rx="1"
                />

            </svg>

        </a>


    </div>


    <!-- ========================
         EXPORT & HAPUS DATA
    ======================== -->

    <div style="
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-bottom: 15px;
    ">


        <!-- EXPORT DATA -->

        <a
            href="{{ route('admin.riwayat.export', request()->query()) }}"
            style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 11px 18px;
                background: #16a34a;
                color: white;
                text-decoration: none;
                border-radius: 7px;
                font-size: 14px;
                font-weight: bold;
            "
        >
            EXPORT EXCEL
        </a>


        <!-- HAPUS DATA -->

        <a
            href="{{ route('admin.riwayat.form-hapus', request()->query()) }}"
            style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 11px 18px;
                background: #dc2626;
                color: white;
                text-decoration: none;
                border-radius: 7px;
                font-size: 14px;
                font-weight: bold;
            "
        >
            HAPUS DATA
        </a>


    </div>


    <!-- ========================
         JUMLAH DATA
    ======================== -->

    <div class="result-info">

        Ditemukan

        <strong>
            {{ $antreans->total() }}
        </strong>

        data antrean.

    </div>


    <!-- ========================
         TABEL RIWAYAT
    ======================== -->

    <div class="table-container">


        <table>


            <thead>

                <tr>

                    <th>
                        Tanggal
                    </th>

                    <th>
                        Nomor
                    </th>

                    <th>
                        ID Pelanggan / No. Meter / No. Registrasi / No. Agenda
                    </th>

                    <th>
                        Nama
                    </th>

                    <th>
                        No. Telepon
                    </th>

                    <th>
                        Alamat
                    </th>

                    <th>
                        Keterangan Tambahan
                    </th>

                </tr>

            </thead>


            <tbody>


            @forelse ($antreans as $antrean)


                <tr>


                    <!-- TANGGAL -->

                    <td>
                        {{ $antrean->tanggal_antrean }}
                    </td>


                    <!-- NOMOR ANTREAN -->

                    <td>

                        <span class="nomor">
                            {{ $antrean->nomor_antrean }}
                        </span>

                    </td>


                    <!-- ID PELANGGAN / NO METER -->

                    <td>
                        {{ $antrean->id_pelanggan }}
                    </td>

                    <td>
                        {{ $antrean->nama }}
                    </td>


                    <!-- NO TELEPON -->

                    <td>

                        @if (isset($antrean->no_telepon))
                            {{ $antrean->no_telepon }}
                        @elseif (isset($antrean->no_telp))
                            {{ $antrean->no_telp }}
                        @elseif (isset($antrean->telepon))
                            {{ $antrean->telepon }}
                        @else
                            -
                        @endif

                    </td>


                    <!-- ALAMAT -->

                    <td>

                        @if (isset($antrean->alamat))
                            {{ $antrean->alamat }}
                        @else
                            -
                        @endif

                    </td>


                    <!-- KETERANGAN TAMBAHAN -->

                    <td>

                        @if (isset($antrean->keterangan))
                            {{ $antrean->keterangan }}
                        @elseif (isset($antrean->keterangan_tambahan))
                            {{ $antrean->keterangan_tambahan }}
                        @else
                            -
                        @endif

                    </td>


                </tr>


            @empty


                <tr>

                    <td
                        colspan="6"
                        class="empty"
                    >
                        Data antrean tidak ditemukan.
                    </td>

                </tr>


            @endforelse


            </tbody>


        </table>


    </div>


    <!-- ========================
         PAGINATION
    ======================== -->

    <div class="pagination">

        {{ $antreans->links() }}

    </div>


</div>


</body>

</html>