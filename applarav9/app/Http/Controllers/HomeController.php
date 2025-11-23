<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Total calon mahasiswa (Belum DU)
        $blmDU = DB::table('pribadis')
            ->leftJoin('mahasiswas', 'pribadis.id_pribadi', '=', 'mahasiswas.id_pri')
            ->whereNull('mahasiswas.nim')
            ->count();

        // Total mahasiswa yang sudah DU
        $sudahDU = DB::table('mahasiswas')
            ->whereNotNull('nim')
            ->count();

        // Pie chart data: Belum DU vs Sudah DU
        $pieData = [
            'blm_du' => $blmDU,
            'sudah_du' => $sudahDU
        ];

        // Bar chart data: jumlah mahasiswa per Fakultas/Progdi
        $barQuery = DB::table('mahasiswas')
            ->join('progdis', 'mahasiswas.id_pro', '=', 'progdis.id_progdi')
            ->select('progdis.nm_progdi', DB::raw('COUNT(mahasiswas.id_pri) as total'))
            ->groupBy('progdis.nm_progdi')
            ->get();

        $barData = [
            'labels' => $barQuery->pluck('nm_progdi')->toArray(),
            'data' => $barQuery->pluck('total')->toArray()
        ];

        return view('home.index', compact('barData', 'pieData'));
    }
}
