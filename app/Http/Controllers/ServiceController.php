<?php

namespace App\Http\Controllers;

use App\Models\TBB;
use App\Models\Service;
use App\Models\kendaraan;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $Service = Service::with('kendaraan')->get();
        $Service = Service::with('tbb')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('data_service', compact('Service'));
    }
    public function create()
    {
        $kendaraan = kendaraan::all();
        $TBB = TBB::all();
        return view('Service.create', compact('kendaraan', 'TBB'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'id_k'                      => 'required|exists:1dkendaraan,id',
        'Sebelum_Perbaikan'         => 'required|string|max:200',
        'Kerusakan'                 => 'required|string|max:200',
        'Sesudah_Perbaikan'         => 'required|string|max:200',
        'id_tbb'                    => 'required|exists:1tbb,id',
        'tanggal'                   => 'required|date',
        ]);

        Service::create($data);

        return redirect()->route('Service.index')
                        ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $Service = Service::findOrFail($id);
        $kendaraan = kendaraan::all();
        $TBB = TBB::all();
        return view('Service.edit', compact('Service','kendaraan','TBB'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
        'id_k'                      => 'required|exists:1perusahaan,id',
        'Sebelum_Perbaikan'         => 'required|',
        'Kerusakan'                 => 'required|',
        'Sesudah_Perbaikan'         => 'required|',
        'id_tbb'                    => 'required|exists:1tbb,id',
        'tanggal'                   => 'required|date',
            // add more validation rules if needed
        ]);

        $Service = Service::findOrFail($id);
        $Service->update($request->all());

        return redirect()->route('Service.index')->with('success', 'Data berhasil diperbarui!');
    }

        public function destroy($id)
    {
        $Service = Service::findOrFail($id);
        $Service->delete();

        return redirect()->route('Service.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $Service = Service::findOrFail($id);
        return view('Service.delete', compact('Service'));
    }
}
