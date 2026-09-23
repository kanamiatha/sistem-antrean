<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Ambil Antrean</title>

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
            max-width: 550px;
            margin: 40px auto;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            margin-bottom: 8px;
        }

        .header p {
            color: #6b7280;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
select,
textarea {

    width: 100%;
    padding: 13px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 15px;
    font-family: Arial, sans-serif;
    color: #1f2937;

}

input::placeholder,
textarea::placeholder {

    font-family: Arial, sans-serif;
    font-size: 15px;
    color: #6b7280;

}

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .wajib {
            color: red;
        }

        @media (max-width: 600px) {
            .container {
                margin: 10px auto;
            }

            .card {
                padding: 20px;
            }
        }
    </style>

</head>

<body>

<div class="container">

    <div class="header">

        <h1>Sistem Antrean Pelayanan</h1>

        <p>
            Silakan isi data untuk mendapatkan nomor antrean
        </p>

    </div>

    <div class="card">

        @if ($errors->any())

            <div class="error">

                <strong>Data belum lengkap.</strong>

                @foreach ($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        @endif

        <form
            action="{{ route('pelanggan.store') }}"
            method="POST"
        >

            @csrf

            <div class="form-group">

                <label>
                    ID Pelanggan / No. Meter / No. Registrasi / No.Agenda
                    <span class="wajib">*</span>
                </label>

                <input
    type="text"
    name="id_pelanggan"
    value="{{ old('id_pelanggan') }}"
    placeholder="Masukkan ID Pelanggan / No. Meter"
    maxlength="20"
    inputmode="numeric"
    pattern="[0-9]{1,20}"
    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,20)"
    required
>

            </div>

            <div class="form-group">

                <label>
                    Nama Pelanggan
                    <span class="wajib">*</span>
                </label>

                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama"
                    required
                >

            </div>

            <div class="form-group">

  <div class="form-group">

    <label>
        Nomor Telepon
        <span class="wajib">*</span>
    </label>

    <input
        type="text"
        name="telepon"
        value="{{ old('telepon') }}"
        placeholder="Contoh 081234567890"
        maxlength="13"
        inputmode="numeric"
        pattern="[0-9]{1,13}"
        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,13)"
        required
    >

</div>

</div>

            <div class="form-group">

    <label>
        Alamat
        <span class="wajib">*</span>
    </label>

    <textarea
        name="alamat"
        rows="3"
        placeholder="Masukkan alamat"
        required
    >{{ old('alamat') }}</textarea>

</div>

            <div class="form-group">

                <label>
                    Keperluan Pelayanan
                    <span class="wajib">*</span>
                </label>

                <select
    name="keperluan"
    required
>

    <option value="">
        Pilih pelayanan
    </option>

    <option value="pasang_baru_perubahan_daya_informasi_pelanggan">
        Pasang Baru - Perubahan Daya - Informasi Pelanggan (Pelayanan A)
    </option>

    <option value="p2tl">
        Penertiban Pemakaian Tenaga Listrik (Pelayanan B)
    </option>

    <option value="tagihan">
        Tagihan - Komplain Pembayaran (Pelayanan C)
    </option>

</select>

            </div>

            <div class="form-group">

                <label>
                    Keterangan Tambahan
                </label>

                <textarea
                    name="keterangan"
                    rows="3"
                    placeholder="Tuliskan keterangan jika diperlukan"
                ></textarea>

            </div>

            <button type="submit">
                Ambil Nomor Antrean
            </button>

        </form>

    </div>

</div>

</body>

</html>