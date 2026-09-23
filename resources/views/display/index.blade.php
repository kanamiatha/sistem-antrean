<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>Display Antrean</title>

    <style>

        /* =====================================================
           RESET
        ===================================================== */

        * {
            box-sizing: border-box;
        }


        /* =====================================================
           HTML BODY
        ===================================================== */

        html,
        body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }


        /* =====================================================
           BODY
        ===================================================== */

        body {
            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background: #f3f6fa;

            color: #111827;

            overflow: hidden;
        }


        /* =====================================================
           CONTAINER UTAMA
        ===================================================== */

        .display-container {
            width: 100%;
            min-height: 100vh;

            padding: 35px 45px;

            display: flex;
            flex-direction: column;
        }


        /* =====================================================
           HEADER
        ===================================================== */

        .display-header {
            text-align: center;
            margin-bottom: 30px;
        }


        .display-title {
            margin: 0;

            font-size:
                clamp(32px, 4vw, 60px);

            font-weight: 800;

            letter-spacing: 1px;
        }


        .display-subtitle {
            margin-top: 8px;

            font-size:
                clamp(18px, 1.5vw, 26px);

            color: #6b7280;
        }


        /* =====================================================
           GRID 3 LAYANAN
        ===================================================== */

        .queue-grid {
            width: 100%;

            flex: 1;

            display: grid;

            grid-template-columns:
                repeat(3, minmax(0, 1fr));

            gap: 25px;
        }


        /* =====================================================
           KARTU LAYANAN
        ===================================================== */

        .queue-card {
            background: #ffffff;

            border:
                2px solid #e5e7eb;

            border-radius: 25px;

            min-width: 0;

            display: flex;

            flex-direction: column;

            justify-content: center;

            align-items: center;

            text-align: center;

            padding: 30px;

            box-shadow:
                0 10px 30px
                rgba(0, 0, 0, 0.08);

            transition:
                transform 0.3s ease;
        }


        /* =====================================================
           NAMA LAYANAN
        ===================================================== */

        .service-title {
            font-size:
                clamp(24px, 2.5vw, 42px);

            font-weight: 800;

            margin-bottom: 20px;

            color: #111827;
        }


        /* =====================================================
           NOMOR ANTREAN
        ===================================================== */

        .queue-number {
            font-size:
                clamp(70px, 9vw, 160px);

            line-height: 1;

            font-weight: 900;

            letter-spacing: 2px;

            margin:
                10px 0 25px;

            color: #2563eb;

            word-break: break-word;
        }


        /* =====================================================
           STATUS
        ===================================================== */

        .queue-status {
            font-size:
                clamp(18px, 1.8vw, 30px);

            font-weight: 700;

            letter-spacing: 1px;

            color: #16a34a;
        }


        /* =====================================================
           BELUM ADA ANTREAN
        ===================================================== */

        .queue-number.empty-number {
            color: #9ca3af;
        }


        .queue-status.waiting {
            color: #9ca3af;
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        .display-footer {
            text-align: center;

            padding-top: 25px;

            font-size:
                clamp(14px, 1.2vw, 20px);

            color: #6b7280;
        }


        /* =====================================================
           ANIMASI NOMOR BERUBAH
        ===================================================== */

        .queue-card.changed {
            animation:
                queueChanged 0.8s ease;
        }


        @keyframes queueChanged {

            0% {
                transform:
                    scale(1);
            }

            50% {
                transform:
                    scale(1.04);
            }

            100% {
                transform:
                    scale(1);
            }
        }


        /* =====================================================
           TABLET / LAYAR KECIL
        ===================================================== */

        @media (max-width: 1000px) {

            .display-container {
                padding:
                    25px;
            }


            .queue-grid {
                gap:
                    15px;
            }


            .queue-card {
                padding:
                    20px;

                border-radius:
                    18px;
            }
        }


        /* =====================================================
           MOBILE / PORTRAIT
        ===================================================== */

        @media (max-width: 700px) {

            body {
                overflow:
                    auto;
            }


            .display-container {
                min-height:
                    100vh;

                padding:
                    20px;
            }


            .queue-grid {
                grid-template-columns:
                    1fr;
            }


            .queue-card {
                min-height:
                    250px;
            }
        }


        /* =====================================================
           FULLSCREEN TV
        ===================================================== */

        @media (min-width: 1200px) {

            .display-container {
                padding:
                    35px 50px;
            }
        }

    </style>

</head>


<body>

    <div class="display-container">

        <!-- =====================================================
             HEADER
        ====================================================== -->

        <header class="display-header">

            <h1 class="display-title">
                ANTREAN PELAYANAN
            </h1>

            <h3 class="display-title">
                PLN ULP AMPERA
            </h3>

            <div class="display-subtitle">
                Nomor yang sedang dilayani
            </div>

        </header>


        <!-- =====================================================
             3 KOTAK LAYANAN
        ====================================================== -->

        <main class="queue-grid">


            <!-- =================================================
                 LAYANAN A
            ================================================== -->

            <section
                class="queue-card"
                id="card-A"
            >

                <div class="service-title">
                    LAYANAN A
                </div>


                <div
                    class="queue-number empty-number"
                    id="queue-A"
                >
                    -
                </div>


                <div
                    class="queue-status waiting"
                    id="status-A"
                >
                    MENUNGGU
                </div>

            </section>


            <!-- =================================================
                 LAYANAN B
            ================================================== -->

            <section
                class="queue-card"
                id="card-B"
            >

                <div class="service-title">
                    LAYANAN B
                </div>


                <div
                    class="queue-number empty-number"
                    id="queue-B"
                >
                    -
                </div>


                <div
                    class="queue-status waiting"
                    id="status-B"
                >
                    MENUNGGU
                </div>

            </section>


            <!-- =================================================
                 LAYANAN C
            ================================================== -->

            <section
                class="queue-card"
                id="card-C"
            >

                <div class="service-title">
                    LAYANAN C
                </div>


                <div
                    class="queue-number empty-number"
                    id="queue-C"
                >
                    -
                </div>


                <div
                    class="queue-status waiting"
                    id="status-C"
                >
                    MENUNGGU
                </div>

            </section>


        </main>


        <!-- =====================================================
             FOOTER
        ====================================================== -->

        <footer class="display-footer">

            Silakan menunggu hingga nomor antrean Anda dipanggil

        </footer>


    </div>


    <script>

        /* ========================================================
           MENYIMPAN NOMOR SEBELUMNYA
        ======================================================== */

        const previousQueue = {
            A: null,
            B: null,
            C: null
        };


        /* ========================================================
           UPDATE DISPLAY SATU LAYANAN
        ======================================================== */

        function updateService(service, data) {

            const numberElement =
                document.getElementById(
                    `queue-${service}`
                );


            const statusElement =
                document.getElementById(
                    `status-${service}`
                );


            const cardElement =
                document.getElementById(
                    `card-${service}`
                );


            /* ====================================================
               JIKA TIDAK ADA DATA ANTREAN
            ==================================================== */

            if (!data) {

                numberElement.textContent = '-';

                numberElement.classList.add(
                    'empty-number'
                );

                statusElement.textContent =
                    'MENUNGGU';

                statusElement.classList.add(
                    'waiting'
                );

                previousQueue[service] = null;

                return;
            }


            /* ====================================================
               CEK APAKAH NOMOR BERUBAH
            ==================================================== */

            if (
                previousQueue[service] !== null &&
                previousQueue[service] !== data.nomor
            ) {

                cardElement.classList.remove(
                    'changed'
                );

                void cardElement.offsetWidth;

                cardElement.classList.add(
                    'changed'
                );
            }


            /* ====================================================
               SIMPAN NOMOR TERBARU
            ==================================================== */

            previousQueue[service] =
                data.nomor;


            /* ====================================================
               TAMPILKAN NOMOR
            ==================================================== */

            numberElement.textContent =
                data.nomor;

            numberElement.classList.remove(
                'empty-number'
            );


            /* ====================================================
               TAMPILKAN STATUS
            ==================================================== */

            if (data.status === 'Menunggu') {

                statusElement.textContent =
                    'MENUNGGU';

                statusElement.classList.add(
                    'waiting'
                );

            } else {

                statusElement.textContent =
                    'SEDANG DILAYANI';

                statusElement.classList.remove(
                    'waiting'
                );
            }

        }


        /* ========================================================
           AMBIL DATA DARI LARAVEL
        ======================================================== */

        async function loadQueue() {

            try {

                const response =
                    await fetch(
                        '{{ route("display.data") }}',
                        {
                            method: 'GET',

                            headers: {
                                'Accept':
                                    'application/json'
                            },

                            cache: 'no-store'
                        }
                    );


                /* ==================================================
                   CEK RESPONSE
                ================================================== */

                if (!response.ok) {

                    throw new Error(
                        'Gagal mengambil data antrean'
                    );
                }


                /* ==================================================
                   BACA JSON
                ================================================== */

                const data =
                    await response.json();


                /* ==================================================
                   UPDATE LAYANAN A
                ================================================== */

                updateService(
                    'A',
                    data.A
                );


                /* ==================================================
                   UPDATE LAYANAN B
                ================================================== */

                updateService(
                    'B',
                    data.B
                );


                /* ==================================================
                   UPDATE LAYANAN C
                ================================================== */

                updateService(
                    'C',
                    data.C
                );

            }
            catch (error) {

                console.error(
                    'Display antrean:',
                    error
                );

            }

        }


        /* ========================================================
           LOAD PERTAMA KALI
        ======================================================== */

        loadQueue();


        /* ========================================================
           UPDATE SETIAP 1 DETIK
        ======================================================== */

        setInterval(
            loadQueue,
            1000
        );


        /* ========================================================
           DOUBLE CLICK UNTUK FULLSCREEN
        ======================================================== */

        document.addEventListener(
            'dblclick',
            function () {

                if (!document.fullscreenElement) {

                    document.documentElement
                        .requestFullscreen()
                        .catch(() => {});

                }
                else {

                    document
                        .exitFullscreen()
                        .catch(() => {});

                }

            }
        );

    </script>


</body>

</html>