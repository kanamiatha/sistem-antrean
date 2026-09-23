<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminAntreanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return redirect()
            ->route('admin.antrean.layanan', 'A');
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN ANTREAN A / B / C
    |--------------------------------------------------------------------------
    */

    public function layanan($kode)
    {
        $kode = strtoupper($kode);

        // Hanya izinkan A, B, dan C
        if (!in_array($kode, ['A', 'B', 'C'])) {
            abort(404);
        }

        $tanggalHariIni = now()->toDateString();


        // Ambil antrean sesuai pelayanan
        $antreans = Antrean::whereDate(
            'tanggal_antrean',
            $tanggalHariIni
        )
        ->where(
            'kode_layanan',
            $kode
        )
        ->orderBy(
            'nomor_urut',
            'asc'
        )
        ->get();


        // Antrean yang sedang dipanggil
        $sedangDipanggil = $antreans
            ->firstWhere(
                'status',
                'Dipanggil'
            );


        // Kalau sudah masuk proses,
        // tetap tampilkan sebagai antrean aktif
        if (!$sedangDipanggil) {

            $sedangDipanggil = $antreans
                ->firstWhere(
                    'status',
                    'Diproses'
                );

        }


        // Antrean berikutnya
        $antreanBerikutnya = $antreans
            ->firstWhere(
                'status',
                'Menunggu'
            );


        // Statistik
        $total = $antreans->count();

        $menunggu = $antreans
            ->where(
                'status',
                'Menunggu'
            )
            ->count();

        $dipanggil = $antreans
            ->where(
                'status',
                'Dipanggil'
            )
            ->count();

        $diproses = $antreans
            ->where(
                'status',
                'Diproses'
            )
            ->count();

        $selesai = $antreans
            ->where(
                'status',
                'Selesai'
            )
            ->count();


        // Nama pelayanan
        $namaLayanan = match ($kode) {

            'A' => 'Pasang Baru',

            'B' => 'Penagihan',

            'C' => 'Komplain',

        };


        return view(
            'admin.antrean-layanan',
            compact(
                'kode',
                'namaLayanan',
                'antreans',
                'sedangDipanggil',
                'antreanBerikutnya',
                'total',
                'menunggu',
                'dipanggil',
                'diproses',
                'selesai'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PANGGIL ANTREAN BERIKUTNYA
    |--------------------------------------------------------------------------
    */

    public function panggilBerikutnya($kode)
    {
        $kode = strtoupper($kode);

        if (!in_array($kode, ['A', 'B', 'C'])) {
            abort(404);
        }

        $tanggalHariIni = now()->toDateString();


        $hasil = DB::transaction(function () use (
            $kode,
            $tanggalHariIni
        ) {

            // Cek apakah masih ada antrean aktif
            $antreanAktif = Antrean::whereDate(
                'tanggal_antrean',
                $tanggalHariIni
            )
            ->where(
                'kode_layanan',
                $kode
            )
            ->whereIn(
                'status',
                [
                    'Dipanggil',
                    'Diproses'
                ]
            )
            ->lockForUpdate()
            ->first();


            // Tidak boleh panggil baru jika masih ada yang aktif
            if ($antreanAktif) {

                return [
                    'berhasil' => false,

                    'pesan' =>
                        'Antrean ' .
                        $antreanAktif->nomor_antrean .
                        ' masih sedang dilayani. ' .
                        'Selesaikan terlebih dahulu.'
                ];

            }


            // Cari antrean menunggu dengan nomor terkecil
            $antreanBerikutnya = Antrean::whereDate(
                'tanggal_antrean',
                $tanggalHariIni
            )
            ->where(
                'kode_layanan',
                $kode
            )
            ->where(
                'status',
                'Menunggu'
            )
            ->orderBy(
                'nomor_urut',
                'asc'
            )
            ->lockForUpdate()
            ->first();


            // Tidak ada lagi antrean menunggu
            if (!$antreanBerikutnya) {

                return [
                    'berhasil' => false,

                    'pesan' =>
                        'Tidak ada antrean yang menunggu.'
                ];

            }


            // Panggil antrean
            $antreanBerikutnya->update([
                'status' => 'Dipanggil',
            ]);


            return [
                'berhasil' => true,

                'pesan' =>
                    'Antrean ' .
                    $antreanBerikutnya->nomor_antrean .
                    ' berhasil dipanggil.'
            ];

        });


        // Jika gagal
        if (!$hasil['berhasil']) {

            return redirect()
                ->route(
                    'admin.antrean.layanan',
                    $kode
                )
                ->with(
                    'error',
                    $hasil['pesan']
                );

        }


        // Jika berhasil
        return redirect()
            ->route(
                'admin.antrean.layanan',
                $kode
            )
            ->with(
                'success',
                $hasil['pesan']
            );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS
    |--------------------------------------------------------------------------
    */
public function panggilUlang(Antrean $antrean)
{
    $antrean->update([
        'status' => 'Dipanggil'
    ]);


    return redirect()
        ->route(
            'admin.antrean.layanan',
            $antrean->kode_layanan
        )
        ->with(
            'success',
            'Antrean ' .
            $antrean->nomor_antrean .
            ' dipanggil ulang.'
        );
}
    public function updateStatus(
        Request $request,
        Antrean $antrean
    ) {

        $request->validate([
            'status' =>
                'required|in:Menunggu,Dipanggil,Diproses,Selesai,Batal',
        ]);


        $antrean->update([
            'status' => $request->status,
        ]);


        return redirect()
            ->route(
                'admin.antrean.layanan',
                $antrean->kode_layanan
            )
            ->with(
                'success',
                'Status antrean ' .
                $antrean->nomor_antrean .
                ' berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | RIWAYAT ANTREAN
    |--------------------------------------------------------------------------
    */

    public function riwayat(Request $request)
    {
        $query = Antrean::query();


        // ==========================
        // FILTER TANGGAL
        // ==========================

        if ($request->filled('tanggal')) {

            $query->whereDate(
                'tanggal_antrean',
                $request->tanggal
            );

        }


        // ==========================
        // FILTER PELAYANAN A B C
        // ==========================

        if ($request->filled('kode')) {

            $kode = strtoupper(
                $request->kode
            );

            if (in_array($kode, ['A', 'B', 'C'])) {

                $query->where(
                    'kode_layanan',
                    $kode
                );

            }

        }


        // ==========================
        // FILTER STATUS
        // ==========================

        if ($request->filled('status')) {

            $statusYangDiizinkan = [
                'Menunggu',
                'Dipanggil',
                'Diproses',
                'Selesai',
                'Batal'
            ];


            if (
                in_array(
                    $request->status,
                    $statusYangDiizinkan
                )
            ) {

                $query->where(
                    'status',
                    $request->status
                );

            }

        }


        // ==========================
// PENCARIAN
// ==========================

if ($request->filled('cari')) {

    $cari = trim($request->cari);

    $query->where(function ($q) use ($cari) {

        $q->where(
            'nomor_antrean',
            'like',
            '%' . $cari . '%'
        );

        $q->orWhere(
            'id_pelanggan',
            'like',
            '%' . $cari . '%'
        );

        $q->orWhere(
            'nama',
            'like',
            '%' . $cari . '%'
        );

    });
}


        // ==========================
        // URUTKAN DATA TERBARU
        // ==========================

        $antreans = $query
            ->orderBy(
                'tanggal_antrean',
                'desc'
            )
            ->orderBy(
                'created_at',
                'desc'
            )
            ->paginate(20)
            ->withQueryString();


        return view(
            'admin.riwayat',
            compact('antreans')
        );
    }

    /*
|--------------------------------------------------------------------------
| EXPORT RIWAYAT
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| FORM HAPUS RIWAYAT
|--------------------------------------------------------------------------
*/

public function formHapus(Request $request)
{
    // Buat kode CAPTCHA acak
    $kodeCaptcha = strtoupper(
        substr(
            str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'),
            0,
            5
        )
    );

    // Simpan kode CAPTCHA ke session
    session([
        'kode_captcha_hapus' => $kodeCaptcha
    ]);

    // Simpan filter yang sedang digunakan
    session([
        'filter_hapus_riwayat' => $request->only([
            'cari',
            'tanggal',
            'kode',
            'status'
        ])
    ]);

    return view(
        'admin.hapus-riwayat',
        compact('kodeCaptcha')
    );
}


/*
|--------------------------------------------------------------------------
| PROSES HAPUS RIWAYAT
|--------------------------------------------------------------------------
*/

public function hapusRiwayat(Request $request)
{
    // Validasi kode CAPTCHA
    $request->validate([
        'captcha' => [
            'required',
            'same:captcha_session'
        ],
        'captcha_session' => [
            'required'
        ]
    ], [
        'captcha.required' =>
            'Kode verifikasi wajib diisi.',

        'captcha.same' =>
            'Kode verifikasi salah.'
    ]);


    // Cek CAPTCHA dari session
    if (
        strtoupper($request->captcha)
        !==
        strtoupper(session('kode_captcha_hapus'))
    ) {

        return back()
            ->withInput()
            ->withErrors([
                'captcha' =>
                    'Kode verifikasi salah.'
            ]);

    }


    /*
    |--------------------------------------------------------------------------
    | AMBIL FILTER YANG DIPAKAI SAAT KLIK TAMPILKAN
    |--------------------------------------------------------------------------
    */

    $filter = session(
        'filter_hapus_riwayat',
        []
    );


    $query = Antrean::query();


    // ==========================
    // FILTER PENCARIAN
    // ==========================

    if (!empty($filter['cari'])) {

        $cari = $filter['cari'];

        $query->where(function ($q) use ($cari) {

            $q->where(
                'nomor_antrean',
                'like',
                '%' . $cari . '%'
            )

            ->orWhere(
                'id_pelanggan',
                'like',
                '%' . $cari . '%'
            )

            ->orWhere(
                'nama',
                'like',
                '%' . $cari . '%'
            );

        });

    }


    // ==========================
    // FILTER TANGGAL
    // ==========================

    if (!empty($filter['tanggal'])) {

        $query->whereDate(
            'tanggal_antrean',
            $filter['tanggal']
        );

    }


    // ==========================
    // FILTER PELAYANAN
    // ==========================

    if (!empty($filter['kode'])) {

        $kode = strtoupper(
            $filter['kode']
        );

        if (in_array($kode, ['A', 'B', 'C'])) {

            $query->where(
                'kode_layanan',
                $kode
            );

        }

    }


    // ==========================
    // FILTER STATUS
    // ==========================

    if (!empty($filter['status'])) {

        $statusYangDiizinkan = [
            'Menunggu',
            'Dipanggil',
            'Diproses',
            'Selesai',
            'Batal'
        ];

        if (
            in_array(
                $filter['status'],
                $statusYangDiizinkan
            )
        ) {

            $query->where(
                'status',
                $filter['status']
            );

        }

    }


    // ==========================
    // HITUNG DATA YANG AKAN DIHAPUS
    // ==========================

    $jumlahData = $query->count();


    // ==========================
    // HAPUS DATA SESUAI FILTER
    // ==========================

    $query->delete();


    // Hapus session filter
    session()->forget(
        'filter_hapus_riwayat'
    );


    // Hapus CAPTCHA
    session()->forget(
        'kode_captcha_hapus'
    );


    return redirect()
        ->route('admin.riwayat')
        ->with(
            'success',
            $jumlahData .
            ' data riwayat antrean berhasil dihapus.'
        );
}

public function exportRiwayat(Request $request)
{
    $query = Antrean::query();


    // ==========================
    // FILTER TANGGAL
    // ==========================

    if ($request->filled('tanggal')) {

        $query->whereDate(
            'tanggal_antrean',
            $request->tanggal
        );

    }


    // ==========================
    // FILTER PELAYANAN
    // ==========================

    if ($request->filled('kode')) {

        $kode = strtoupper(
            $request->kode
        );

        if (in_array($kode, ['A', 'B', 'C'])) {

            $query->where(
                'kode_layanan',
                $kode
            );

        }

    }


    // ==========================
    // FILTER STATUS
    // ==========================

    if ($request->filled('status')) {

        $statusYangDiizinkan = [
            'Menunggu',
            'Dipanggil',
            'Diproses',
            'Selesai',
            'Batal'
        ];

        if (
            in_array(
                $request->status,
                $statusYangDiizinkan
            )
        ) {

            $query->where(
                'status',
                $request->status
            );

        }

    }


    // ==========================
    // PENCARIAN
    // ==========================

    if ($request->filled('cari')) {

        $cari = $request->cari;

        $query->where(function ($q) use ($cari) {

            $q->where(
                'nomor_antrean',
                'like',
                '%' . $cari . '%'
            )

            ->orWhere(
                'id_pelanggan',
                'like',
                '%' . $cari . '%'
            )

            ->orWhere(
                'nama',
                'like',
                '%' . $cari . '%'
            );

        });

    }


    // ==========================
    // URUTKAN DATA TERBARU
    // ==========================

    $antreans = $query
        ->orderBy(
            'tanggal_antrean',
            'desc'
        )
        ->orderBy(
            'created_at',
            'desc'
        )
        ->get();


    // ==========================
    // NAMA FILE
    // ==========================

    $filename =
        'riwayat-antrean-' .
        now()->format('Y-m-d-H-i-s') .
        '.csv';


    // ==========================
    // DOWNLOAD CSV
    // ==========================

    return response()->streamDownload(

        function () use ($antreans) {

            $file = fopen(
                'php://output',
                'w'
            );


            // HEADER EXCEL

            fputcsv($file, [

    'Tanggal',
    'Nomor Antrean',
    'ID Pelanggan',
    'Nama',
    'Pelayanan',
    'Keperluan',
    'Status'

], ';');


            // DATA ANTREAN

            foreach ($antreans as $antrean) {

                fputcsv($file, [

    $antrean->tanggal_antrean,

    $antrean->nomor_antrean,

    $antrean->id_pelanggan,

    $antrean->nama,

    'Pelayanan ' .
    $antrean->kode_layanan,

    $antrean->keperluan,

    $antrean->status

], ';');

            }


            fclose($file);

        },

        $filename,

        [

            'Content-Type' =>
                'text/csv; charset=UTF-8',

        ]

    );
}


    /*
    |--------------------------------------------------------------------------
    | LAPORAN DAN STATISTIK
    |--------------------------------------------------------------------------
    */

    public function laporan(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal
            ?? now()
                ->startOfMonth()
                ->toDateString();


        $tanggalAkhir = $request->tanggal_akhir
            ?? now()
                ->toDateString();


        // Semua antrean dalam rentang tanggal
        $data = Antrean::whereBetween(
            'tanggal_antrean',
            [
                $tanggalAwal,
                $tanggalAkhir
            ]
        )->get();


        // =========================
        // STATISTIK UTAMA
        // =========================

        $total = $data->count();


        $totalA = $data
            ->where(
                'kode_layanan',
                'A'
            )
            ->count();


        $totalB = $data
            ->where(
                'kode_layanan',
                'B'
            )
            ->count();


        $totalC = $data
            ->where(
                'kode_layanan',
                'C'
            )
            ->count();


        // =========================
        // STATISTIK STATUS
        // =========================

        $menunggu = $data
            ->where(
                'status',
                'Menunggu'
            )
            ->count();


        $dipanggil = $data
            ->where(
                'status',
                'Dipanggil'
            )
            ->count();


        $diproses = $data
            ->where(
                'status',
                'Diproses'
            )
            ->count();


        $selesai = $data
            ->where(
                'status',
                'Selesai'
            )
            ->count();


        $batal = $data
            ->where(
                'status',
                'Batal'
            )
            ->count();


        // =========================
        // REKAP PER TANGGAL
        // =========================

        $rekapHarian = $data
            ->groupBy(
                'tanggal_antrean'
            )
            ->map(function ($items, $tanggal) {

                return [

                    'tanggal' =>
                        $tanggal,


                    'total' =>
                        $items->count(),


                    'a' =>
                        $items
                            ->where(
                                'kode_layanan',
                                'A'
                            )
                            ->count(),


                    'b' =>
                        $items
                            ->where(
                                'kode_layanan',
                                'B'
                            )
                            ->count(),


                    'c' =>
                        $items
                            ->where(
                                'kode_layanan',
                                'C'
                            )
                            ->count(),


                    'selesai' =>
                        $items
                            ->where(
                                'status',
                                'Selesai'
                            )
                            ->count(),


                    'batal' =>
                        $items
                            ->where(
                                'status',
                                'Batal'
                            )
                            ->count(),

                ];

            })
            ->sortByDesc(
                'tanggal'
            );

        return view(
            'admin.laporan',
            compact(
                'tanggalAwal',
                'tanggalAkhir',
                'total',
                'totalA',
                'totalB',
                'totalC',
                'menunggu',
                'dipanggil',
                'diproses',
                'selesai',
                'batal',
                'rekapHarian'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EXPORT LAPORAN
    |--------------------------------------------------------------------------
    */

    public function exportLaporan(Request $request)
{
    $tanggalAwal = $request->tanggal_awal
        ?? now()->startOfMonth()->toDateString();

    $tanggalAkhir = $request->tanggal_akhir
        ?? now()->toDateString();

    $antreans = Antrean::whereBetween(
        'tanggal_antrean',
        [
            $tanggalAwal,
            $tanggalAkhir
        ]
    )
    ->orderBy('tanggal_antrean', 'asc')
    ->orderBy('kode_layanan', 'asc')
    ->orderBy('nomor_urut', 'asc')
    ->get();

    $filename =
        'laporan-antrean-' .
        $tanggalAwal .
        '-sampai-' .
        $tanggalAkhir .
        '.csv';

    return response()->streamDownload(

        function () use ($antreans) {

            $file = fopen(
                'php://output',
                'w'
            );

            fputcsv($file, [
                'Tanggal',
                'Nomor Antrean',
                'ID Pelanggan',
                'Nama',
                'Pelayanan',
                'Keperluan',
                'Status'
            ], ';');

            foreach ($antreans as $antrean) {

                fputcsv($file, [
                    $antrean->tanggal_antrean,
                    $antrean->nomor_antrean,
                    $antrean->id_pelanggan,
                    $antrean->nama,
                    'Pelayanan ' . $antrean->kode_layanan,
                    $antrean->keperluan,
                    $antrean->status
                ], ';');
            }

            fclose($file);
        },

        $filename,

        [
            'Content-Type' =>
                'text/csv; charset=UTF-8',
        ]
    );
}
}