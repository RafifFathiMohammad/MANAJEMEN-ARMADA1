<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan_Bakar;
use App\Models\Laporan_Bahan_Bakar;

class Laporan_bahan_bakarController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $laporan_bahan_bakar = laporan_bahan_bakar::with('Bahan_Bakar',)->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('laporan_bahan_bakar', compact('laporan_bahan_bakar'));
    }
        public function create()
    {
        $Bahan_Bakar = Bahan_Bakar::all();
        return view('laporan_bahan_bakar.create', compact('Bahan_Bakar',));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
        'id_bahan_bakar'   => 'required|exists:1bb,id',
        ]);

        laporan_bahan_bakar::create($data);

        return redirect()->route('laporan_bahan_bakar.index')
                        ->with('success','Data berhasil ditambahkan');
    }
        public function destroy($id)
    {
        $laporan_bahan_bakar = laporan_bahan_bakar::findOrFail($id);
        $laporan_bahan_bakar->delete();

        return redirect()->route('laporan_bahan_bakar.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $laporan_bahan_bakar = laporan_bahan_bakar::findOrFail($id);
        return view('laporan_bahan_bakar.delete', compact('laporan_bahan_bakar'));
    }
}
