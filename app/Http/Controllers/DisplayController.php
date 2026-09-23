<?php

namespace App\Http\Controllers;

use App\Models\Antrean;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DisplayController extends Controller
{
    public function index(): View
    {
        return view('display.index');
    }

    public function data(): JsonResponse
    {
        $today = now()->toDateString();

        $antreanA = Antrean::where('kode_layanan', 'A')
            ->where('status', 'DIPANGGIL')
            ->whereDate('tanggal_antrean', $today)
            ->latest('id')
            ->first();

        $antreanB = Antrean::where('kode_layanan', 'B')
            ->where('status', 'DIPANGGIL')
            ->whereDate('tanggal_antrean', $today)
            ->latest('id')
            ->first();

        $antreanC = Antrean::where('kode_layanan', 'C')
            ->where('status', 'DIPANGGIL')
            ->whereDate('tanggal_antrean', $today)
            ->latest('id')
            ->first();

        return response()->json([
            'A' => $antreanA ? [
                'nomor' => $antreanA->nomor_antrean,
                'status' => $antreanA->status,
            ] : null,

            'B' => $antreanB ? [
                'nomor' => $antreanB->nomor_antrean,
                'status' => $antreanB->status,
            ] : null,

            'C' => $antreanC ? [
                'nomor' => $antreanC->nomor_antrean,
                'status' => $antreanC->status,
            ] : null,
        ]);
    }
}