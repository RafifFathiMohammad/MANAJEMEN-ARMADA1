<?php

namespace App\Http\Controllers;

use App\Models\kendaraan;
use App\Models\laporan_kendaraan;
use Illuminate\Http\Request;

class Laporan_kendaraanController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $laporan_kendaraan = laporan_kendaraan::with('Kendaraan','Perusahaan','Dealer','Jenis')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('laporan_kendaraan', compact('laporan_kendaraan'));
    }
        public function create()
    {
        $Kendaraan = Kendaraan::all();
        return view('laporan_kendaraan.create', compact('Kendaraan'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
        'id_kendaraan'              => 'required|exists:1dkendaraan,id',
        'id_perusahaan'             => 'required|exists:1perusahaan,id',
        'id_dealer'                 => 'required|exists:1dealer,id',
        'id_jk'                     => 'required|exists:1jenis,id',
        'keluar_gudang'             => 'required|date',
        'sampai_dealer'             => 'required|date',
        'total_leadtime_per_hari'   => 'required|date_format:H:i',
        'total_leadtime_per_jam'    => 'required|date_format:H:i',
        'hari'                      => 'required|',
        'jam'                       => 'required|date_format:H:i',
        'defect'                    => 'required|integer',
        'status_leadtime'           => 'required|',
        'status_defect'             => 'required|',
        'area_bagian_defect'        => 'required|',
        'penilaian'                 => 'required|',
        ]);

        laporan_kendaraan::create($data);

        return redirect()->route('laporan_kendaraan.index')
                        ->with('success','Data berhasil ditambahkan');
    }
        public function destroy($id)
    {
        $laporan_kendaraan = laporan_kendaraan::findOrFail($id);
        $laporan_kendaraan->delete();

        return redirect()->route('laporan_kendaraan.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $laporan_kendaraan = laporan_kendaraan::findOrFail($id);
        return view('laporan_kendaraan.delete', compact('laporan_kendaraan'));
    }
}
