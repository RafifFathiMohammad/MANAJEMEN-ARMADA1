<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use App\Models\Kesiapan;
use App\Models\kendaraan;
use Illuminate\Http\Request;

class KesiapanController extends Controller
{
    public function index()
    {
        $kesiapan = Kesiapan::all();
        return view('status_transport', compact('kesiapan'));
    }

    public function create()
    {
        $kendaraan = kendaraan::all();
        $Jenis = Jenis::all();
        return view('Kesiapan.create', compact('kendaraan', 'Jenis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_k'   => 'required|integer',
            'id_jk'  => 'required|integer'
        ]);

        Kesiapan::create($data);

        return redirect()->route('status_transport.index')
                        ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $Kesiapan = Kesiapan::findOrFail($id);
        $kendaraan = kendaraan::all();
        $Jenis = Jenis::all();
        return view('Kesiapan.edit', compact('Kesiapan','kendaraan', 'Jenis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_k'   => 'required|integer',
            'id_jk'  => 'required|integer'
        ]);

        $Kesiapan = Kesiapan::findOrFail($id);
        $Kesiapan->update($request->all());

        return redirect()->route('status_transport.index')
                        ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $Kesiapan = Kesiapan::findOrFail($id);
        $Kesiapan->delete();

        return redirect()->route('status_transport.index')
                        ->with('success', 'Data berhasil dihapus');
    }

            public function deleteView($id)
    {
        $Kesiapan = Kesiapan::findOrFail($id);
        return view('Kesiapan.delete', compact('Kesiapan'));
    }
}
