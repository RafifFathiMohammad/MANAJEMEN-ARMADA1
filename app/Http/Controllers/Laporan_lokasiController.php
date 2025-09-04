<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan_Lokasi;
use App\Models\Perusahaan;
use App\Models\Lokasi;

class Laporan_lokasiController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $laporan_lokasi = laporan_lokasi::with('lokasi','Perusahaan')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('laporan_lokasi', compact('laporan_lokasi'));
    }
        public function create()
    {
        $Lokasi = Lokasi::all();
        $Perusahaan = Perusahaan::all();
        return view('laporan_lokasi.create', compact('Lokasi','Perusahaan'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
        'id_lokasi'   => 'required|exists:1dlokasi,id',
        'id_perusahaan' => 'required|exists:1dpersonel,id',
        'kode_area' => 'required|',
        ]);

        laporan_lokasi::create($data);

        return redirect()->route('laporan_lokasi.index')
                        ->with('success','Data berhasil ditambahkan');
    }
        public function destroy($id)
    {
        $laporan_lokasi = laporan_lokasi::findOrFail($id);
        $laporan_lokasi->delete();

        return redirect()->route('laporan_lokasi.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $laporan_lokasi = laporan_lokasi::findOrFail($id);
        return view('laporan_lokasi.delete', compact('laporan_lokasi'));
    }
}
