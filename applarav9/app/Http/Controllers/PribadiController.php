<?php

namespace App\Http\Controllers;

use App\Models\Pribadi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PribadiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Sorting dinamis
        $sort_by = $request->get('sort_by', 'id_pribadi');
        $sort_order = $request->get('sort_order', 'asc');

        $allowed_sort = ['id_pribadi', 'nik', 'nama_mahasiswa', 'tempat_lahir'];
        if (!in_array($sort_by, $allowed_sort)) {
            $sort_by = 'id_pribadi';
        }

        $pribadi = Pribadi::orderBy($sort_by, $sort_order)
            ->paginate(5)
            ->withQueryString();

        return view('pribadi.index', compact('pribadi', 'sort_by', 'sort_order'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pribadi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'nama_mahasiswa' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
        ]);

        // Cari ID terkecil yang kosong agar mengisi celah
        $nextId = DB::table('pribadi')
            ->select(DB::raw('MIN(t1.id_pribadi + 1) AS next_id'))
            ->from('pribadi as t1')
            ->leftJoin('pribadi as t2', 't1.id_pribadi + 1', '=', 't2.id_pribadi')
            ->whereNull('t2.id_pribadi')
            ->value('next_id');

        if (!$nextId) {
            $nextId = 1; // jika tabel kosong
        }

        // Insert data dengan ID manual
        Pribadi::create([
            'id_pribadi' => $nextId,
            'nik' => $request->nik,
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        return redirect()->route('pribadi.index')->with('success', 'Data Mahasiswa Berhasil disimpan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pribadi $pribadi)
    {
        return view('pribadi.edit', compact('pribadi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pribadi $pribadi)
    {
        $request->validate([
            'nik' => 'required',
            'nama_mahasiswa' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
        ]);

        $pribadi->update([
            'nik' => $request->nik,
            'nama_mahasiswa' => $request->nama_mahasiswa,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        return redirect()->route('pribadi.index')->with('success', 'Data Pribadi berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pribadi $pribadi)
    {
        $pribadi->delete();

        return redirect()->route('pribadi.index')->with('success', 'Data Pribadi berhasil dihapus');
    }
}