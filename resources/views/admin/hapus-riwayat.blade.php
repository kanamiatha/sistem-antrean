<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Verifikasi Hapus Data</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            font-family: Arial, sans-serif;

            background: #f4f7fb;
        }


        .card {
            width: 100%;

            max-width: 450px;

            background: white;

            padding: 30px;

            border-radius: 14px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 10px 30px
                rgba(0, 0, 0, 0.08);
        }


        h1 {
            margin-top: 0;

            margin-bottom: 8px;

            font-size: 23px;

            color: #1f2937;

            text-align: center;
        }


        .description {
            text-align: center;

            color: #6b7280;

            font-size: 14px;

            margin-bottom: 25px;
        }


        .warning {
            background: #fee2e2;

            color: #991b1b;

            padding: 13px;

            border-radius: 8px;

            font-size: 13px;

            margin-bottom: 20px;

            text-align: center;
        }


        .captcha-box {
            display: flex;

            align-items: center;

            justify-content: center;

            margin: 20px 0;
        }


        .captcha {
            padding: 15px 25px;

            background: #f3f4f6;

            border: 2px dashed #9ca3af;

            border-radius: 10px;

            font-size: 28px;

            font-weight: bold;

            letter-spacing: 8px;

            color: #111827;

            user-select: none;
        }


        label {
            display: block;

            margin-bottom: 7px;

            font-weight: bold;

            font-size: 14px;
        }


        input[type="text"] {
            width: 100%;

            padding: 13px;

            border: 1px solid #d1d5db;

            border-radius: 8px;

            font-size: 16px;

            text-align: center;

            letter-spacing: 3px;

            outline: none;

            text-transform: uppercase;
        }


        input[type="text"]:focus {
            border-color: #2563eb;
        }


        .error {
            margin-top: 8px;

            color: #dc2626;

            font-size: 13px;

            text-align: center;
        }


        .buttons {
            display: flex;

            gap: 10px;

            margin-top: 20px;
        }


        .button {
            flex: 1;

            padding: 12px;

            border: none;

            border-radius: 8px;

            font-weight: bold;

            cursor: pointer;

            text-decoration: none;

            text-align: center;

            font-size: 14px;
        }


        .cancel {
            background: #e5e7eb;

            color: #374151;
        }


        .delete {
            background: #dc2626;

            color: white;
        }


        .delete:hover {
            background: #b91c1c;
        }


        .cancel:hover {
            background: #d1d5db;
        }

    </style>

</head>


<body>


<div class="card">


    <h1>
        Verifikasi Hapus Data
    </h1>


    <p class="description">
        Masukkan kode yang tampil di bawah
        sebelum menghapus data riwayat.
    </p>


    <div class="warning">

        ⚠️ Data yang sudah dihapus
        tidak dapat dikembalikan.

    </div>


    <div class="captcha-box">

        <div class="captcha">

            {{ $kodeCaptcha }}

        </div>

    </div>


    <form
        action="{{ route('admin.riwayat.hapus') }}"
        method="POST"
    >

        @csrf


        <!-- CAPTCHA YANG DITAMPILKAN -->

        <input
            type="hidden"
            name="captcha_session"
            value="{{ $kodeCaptcha }}"
        >


        <label>
            Masukkan kode verifikasi
        </label>


        <input
    type="text"
    name="captcha"
    id="captcha"
    maxlength="5"
    autocomplete="off"
    autocapitalize="characters"
    spellcheck="false"
    oninput="this.value = this.value.toUpperCase()"
>


        @error('captcha')

            <div class="error">
                {{ $message }}
            </div>

        @enderror


        <div class="buttons">


            <a
                href="{{ route('admin.riwayat') }}"
                class="button cancel"
            >
                Batal
            </a>


            <button
                type="submit"
                class="button delete"
            >
                Hapus Data
            </button>


        </div>


    </form>


</div>


</body>

</html>