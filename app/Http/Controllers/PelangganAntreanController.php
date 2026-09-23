<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use Illuminate\Http\Request;

class PelangganAntreanController extends Controller
{
    public function index()
    {
        return view('pelanggan.form-antrean');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|string|max:20',
            'nama' => 'required|string|max:30',
            'telepon' => 'nullable|string|max:13',
            'alamat' => 'nullable|string',
            'keperluan' => 'required|in:pasang_baru_perubahan_daya_informasi_pelanggan,p2tl,tagihan',
            'keterangan' => 'nullable|string',
        ]);

        if ($request->keperluan === 'pasang_baru_perubahan_daya_informasi_pelanggan') {
            $kodeLayanan = 'A';
            $namaKeperluan = 'Pasang Baru - Perubahan Daya - Informasi Pelanggan';
        } elseif ($request->keperluan === 'p2tl') {
            $kodeLayanan = 'B';
            $namaKeperluan = 'Penertiban Pemakaian Tenaga Listrik';
        } else {
            $kodeLayanan = 'C';
            $namaKeperluan = 'Tagihan - Komplain Pembayaran';
        }

        $tanggalHariIni = now()->toDateString();

        $nomorTerakhir = Antrean::where(
            'kode_layanan',
            $kodeLayanan
        )
        ->whereDate(
            'tanggal_antrean',
            $tanggalHariIni
        )
        ->max('nomor_urut');

        $nomorUrut = ($nomorTerakhir ?? 0) + 1;

        $nomorAntrean =
            $kodeLayanan . '-' .
            str_pad(
                $nomorUrut,
                2,
                '0',
                STR_PAD_LEFT
            );

        $antrean = Antrean::create([
            'id_pelanggan' => $request->id_pelanggan,
            'nama' => $request->nama,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'keperluan' => $namaKeperluan,
            'kode_layanan' => $kodeLayanan,
            'keterangan' => $request->keterangan,
            'nomor_urut' => $nomorUrut,
            'nomor_antrean' => $nomorAntrean,
            'status' => 'Menunggu',
            'tanggal_antrean' => $tanggalHariIni,
        ]);

        return redirect()
            ->route('pelanggan.tiket', $antrean);
    }

    public function tiket(Antrean $antrean)
    {
        return view(
            'pelanggan.tiket-antrean',
            compact('antrean')
        );
    }

    public function status(Antrean $antrean)
{
    return view(
        'pelanggan.status-antrean',
        compact('antrean')
    );
}

}
