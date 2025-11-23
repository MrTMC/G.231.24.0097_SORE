<?php

namespace App\Http\Controllers;

use App\Models\Progdi;
use Illuminate\Http\Request;

class ProgdiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Ambil parameter sort dari query string
        $sort_by = $request->get('sort_by', 'id_progdi'); // default sort by id_progdi
        $sort_order = $request->get('sort_order', 'asc');  // default ascending

        // Validasi kolom sort agar aman
        $allowed_sort = ['id_progdi', 'nm_fakultas', 'nm_progdi'];
        if (!in_array($sort_by, $allowed_sort)) {
            $sort_by = 'id_progdi';
        }

        $progdi = Progdi::orderBy($sort_by, $sort_order)->paginate(5)->withQueryString();

        return view('progdi.index', compact('progdi', 'sort_by', 'sort_order'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('progdi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nm_fakultas' => 'required',
            'nm_progdi'   => 'required',
        ]);

        // Insert data
        Progdi::create([
            'nm_fakultas' => $request->nm_fakultas,
            'nm_progdi'   => $request->nm_progdi,
        ]);

        return redirect()->route('progdi.index')
            ->with('success', 'Data Program Studi berhasil disimpan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Progdi $progdi)
    {
        return view('progdi.edit', compact('progdi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Progdi $progdi)
    {
        $request->validate([
            'nm_fakultas' => 'required',
            'nm_progdi'   => 'required',
        ]);

        $progdi->update([
            'nm_fakultas' => $request->nm_fakultas,
            'nm_progdi'   => $request->nm_progdi,
        ]);

        return redirect()->route('progdi.index')
            ->with('success', 'Data Program Studi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Progdi $progdi)
    {
        $progdi->delete();

        // Optional: Reindex ID agar berurutan dari 1 (hanya jika tabel tidak punya foreign key)
        // \DB::statement('SET @num := 0');
        // \DB::statement('UPDATE progdi SET id_progdi = (@num := @num + 1) ORDER BY id_progdi');

        return redirect()->route('progdi.index')
            ->with('success', 'Data Program Studi berhasil dihapus.');
    }
}
