<?php

namespace App\Http\Controllers;

use App\Models\Jenis;
use App\Models\Antrian;
use App\Models\Personel;
use App\Models\kendaraan;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    public function index()
    {
        $antrian = Antrian::all();
        return view('status_transport', compact('antrian'));
    }

    public function create()
    {
        $personel = personel::all();
        $kendaraan = kendaraan::all();
        $Jenis = Jenis::all();
        return view('Antrian.create', compact('kendaraan', 'Jenis','personel'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_k'   => 'required|integer',
            'id_jk'  => 'required|integer',
            'jma'    => 'required|date'
        ]);

        Antrian::create($data);

        return redirect()->route('status_transport.index')
                        ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $Antrian = Antrian::findOrFail($id);
        $kendaraan = kendaraan::all();
        $Jenis = Jenis::all();
        return view('Antrian.edit', compact('Antrian','kendaraan', 'Jenis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_k'   => 'required|integer',
            'id_jk'  => 'required|integer',
            'jma'    => 'required|date'
        ]);

        $Antrian = Antrian::findOrFail($id);
        $Antrian->update($request->all());

        return redirect()->route('status_transport.index')
                        ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        $Antrian = Antrian::findOrFail($id);
        $Antrian->delete();

        return redirect()->route('status_transport.index')
                        ->with('success', 'Data berhasil dihapus');
    }

        public function deleteView($id)
    {
        $Antrian = Antrian::findOrFail($id);
        return view('Antrian.delete', compact('Antrian'));
    }
}
