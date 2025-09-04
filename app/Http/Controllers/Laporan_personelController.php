<?php

namespace App\Http\Controllers;

use App\Models\laporan_personel;
use App\Models\Antrian;
use Illuminate\Http\Request;

class Laporan_personelController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $laporan_personel = laporan_personel::with('Antrian')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('laporan_personel', compact('laporan_personel'));
    }
        public function create()
    {
        $Antrian = Antrian::all();
        return view('laporan_personel.create', compact('Antrian'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
        'id_s'   => 'required|exists:1antrian,id',
        'total_unit_diangkut' => 'required|integer',
        'jumlah_defect' => 'required|integer',
        ]);

        laporan_personel::create($data);

        return redirect()->route('laporan_personel.index')
                        ->with('success','Data berhasil ditambahkan');
    }
        public function destroy($id)
    {
        $laporan_personel = laporan_personel::findOrFail($id);
        $laporan_personel->delete();

        return redirect()->route('laporan_personel.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $laporan_personel = laporan_personel::findOrFail($id);
        return view('laporan_personel.delete', compact('laporan_personel'));
    }
}
