<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Progdi;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;

class MahasiswaController extends Controller
{
    public function index(Request $request): View|Factory
    {
        // Query utama
        $query = DB::table('pribadis')
            ->leftJoin('mahasiswas', 'pribadis.id_pribadi', '=', 'mahasiswas.id_pri')
            ->leftJoin('progdis', 'mahasiswas.id_pro', '=', 'progdis.id_progdi')
            ->select(
                'pribadis.id_pribadi',
                'pribadis.nama_mahasiswa',
                'mahasiswas.nim',
                'progdis.nm_fakultas',
                'progdis.nm_progdi'
            );

        // Search
        if ($request->filled('search')) {
            $query->where('pribadis.nama_mahasiswa', 'like', '%' . $request->search . '%');
        }

        // Filter DU / Belum DU
        if ($request->filled('status')) {
            if ($request->status === 'blm') {
                $query->whereNull('mahasiswas.nim');
            } elseif ($request->status === 'sudah') {
                $query->whereNotNull('mahasiswas.nim');
            }
        }

        // Allowed sorting
        $allowedSort = [
            'pribadis.id_pribadi',
            'mahasiswas.nim',
            'pribadis.nama_mahasiswa',
            'progdis.nm_fakultas',
            'progdis.nm_progdi',
        ];

        // Default sort = ASC (data terlama / ID kecil dulu)
        $sortBy = $request->get('sort_by', 'pribadis.id_pribadi');
        if (!in_array($sortBy, $allowedSort)) {
            $sortBy = 'pribadis.id_pribadi';
        }

        $sortOrder = $request->get('sort_order', 'asc');
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'asc';
        }

        // Pagination
        $mahasiswa = $query
            ->orderBy($sortBy, $sortOrder)
            ->paginate(5)
            ->withQueryString();

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function daftar($id_pribadi)
    {
        $pribadi = DB::table('pribadis')
            ->where('id_pribadi', $id_pribadi)
            ->first();

        $progdi = Progdi::all();

        return view('mahasiswa.daftar', compact('pribadi', 'progdi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'id_pribadi' => 'required',
            'id_progdi' => 'required',
        ]);

        DB::table('mahasiswas')->insert([
            'nim' => $request->nim,
            'id_pri' => $request->id_pribadi,
            'id_pro' => $request->id_progdi,
        ]);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data Mahasiswa Baru Berhasil disimpan.');
    }
}
