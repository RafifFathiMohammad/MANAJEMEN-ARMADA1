<?php

namespace App\Http\Controllers;

use App\Models\laporan_personel;
use App\Models\Personel;
use App\Models\kendaraan;
use App\Models\Jenis;
use Illuminate\Http\Request;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;

class Laporan_personelController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $laporan_personel = laporan_personel::with('Personel','Kendaraan','Jenis')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('laporan_personel', compact('laporan_personel'));
    }
        public function create()
    {
        $Personel = Personel::all();
        $Kendaraan = Kendaraan::all();
        $Jenis = Jenis::all();
        return view('laporan_personel.create', compact('Personel','Kendaraan','Jenis'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
        'id_p'   => 'required|exists:1dpersonel,id',
        'id_k'   => 'required|exists:1dkendaraan,id',
        'id_j'   => 'required|exists:1jenis,id',
        'total_unit_diangkut' => 'integer',
        'jumlah_defect' => 'integer',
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

    // app/Http/Controllers/Laporan_personelController.php

}



