<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta http-equiv="refresh" content="5">

    <title>Dashboard Admin</title>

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

        .header {
            background: white;
            padding: 20px 35px;
            border-bottom: 1px solid #e5e7eb;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 6px 0 0;
            color: #6b7280;
        }

        .container {
            max-width: 1400px;
            margin: auto;
            padding: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns:
                repeat(5, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow:
                0 4px 12px
                rgba(0,0,0,0.05);
        }

        .card-title {
            color: #6b7280;
            font-size: 14px;
        }

        .card-number {
            font-size: 32px;
            font-weight: bold;
            margin-top: 8px;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow:
                0 4px 12px
                rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f9fafb;
            padding: 14px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 14px;
            border-top:
                1px solid #e5e7eb;
            vertical-align: middle;
        }

        .nomor {
            font-size: 20px;
            font-weight: bold;
            color: #2563eb;
        }

        .status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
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

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        form {
            margin: 0;
        }

        button {
            border: none;
            padding: 8px 11px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 12px;
        }

        .btn-call {
            background: #16a34a;
            color: white;
        }

        .btn-process {
            background: #2563eb;
            color: white;
        }

        .btn-finish {
            background: #374151;
            color: white;
        }

        .btn-cancel {
            background: #dc2626;
            color: white;
        }

        .alert {
            background: #dcfce7;
            color: #166534;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }

        .refresh {
            text-align: right;
            margin-bottom: 10px;
            font-size: 13px;
            color: #9ca3af;
        }

        @media (max-width: 900px) {

            .cards {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .container {
                padding: 15px;
            }

        }

    </style>

</head>

<body>

<div class="header">

    <h1>
        Dashboard Antrean Pelayanan
    </h1>

    <p>
        Kelola antrean pelanggan hari ini
    </p>

</div>

<div class="container">

    @if (session('success'))

        <div class="alert">

            {{ session('success') }}

        </div>

    @endif


    <div class="cards">

        <div class="card">

            <div class="card-title">
                Total Antrean
            </div>

            <div class="card-number">
                {{ $total }}
            </div>

        </div>


        <div class="card">

            <div class="card-title">
                Menunggu
            </div>

            <div class="card-number">
                {{ $menunggu }}
            </div>

        </div>


        <div class="card">

            <div class="card-title">
                Dipanggil
            </div>

            <div class="card-number">
                {{ $dipanggil }}
            </div>

        </div>


        <div class="card">

            <div class="card-title">
                Diproses
            </div>

            <div class="card-number">
                {{ $diproses }}
            </div>

        </div>


        <div class="card">

            <div class="card-title">
                Selesai
            </div>

            <div class="card-number">
                {{ $selesai }}
            </div>

        </div>

    </div>


    <div class="refresh">
        Dashboard diperbarui otomatis
        setiap 5 detik
    </div>


    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>
                        No. Antrean
                    </th>

                    <th>
                        ID Pelanggan
                    </th>

                    <th>
                        Nama
                    </th>

                    <th>
                        Pelayanan
                    </th>

                    <th>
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

                    <td>

                        <div class="nomor">
                            {{ $antrean->nomor_antrean }}
                        </div>

                    </td>


                    <td>
                        {{ $antrean->id_pelanggan }}
                    </td>


                    <td>
                        {{ $antrean->nama }}
                    </td>


                    <td>
                        Pelayanan
                        {{ $antrean->kode_layanan }}
                    </td>


                    <td>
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

                        @else

                            <span class="status batal">
                                Batal
                            </span>

                        @endif

                    </td>


                    <td>

                        <div class="actions">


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
                        colspan="7"
                        class="empty"
                    >
                        Belum ada antrean hari ini.
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>

</html>