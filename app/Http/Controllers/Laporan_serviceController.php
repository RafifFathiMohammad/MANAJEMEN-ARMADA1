<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan_Service;
use App\Models\Service;

class Laporan_serviceController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $Laporan_Service = Laporan_Service::with('Service',)->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('laporan_service', compact('Laporan_Service'));
    }
        public function create()
    {
        $Service = Service::all();
        return view('Laporan_service.create', compact('Service',));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
        'id_service'   => 'required|exists:1dservice,id',
        ]);

        Laporan_Service::create($data);

        return redirect()->route('laporan_service.index')
                        ->with('success','Data berhasil ditambahkan');
    }
        public function destroy($id)
    {
        $Laporan_Service = Laporan_Service::findOrFail($id);
        $Laporan_Service->delete();

        return redirect()->route('laporan_service.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $Laporan_Service = Laporan_Service::findOrFail($id);
        return view('laporan_service.delete', compact('Laporan_Service'));
    }
}
