<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use App\Models\kendaraan;
use Illuminate\Http\Request;


class LokasiController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $Lokasi = Lokasi::with('kendaraan')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('data_Lokasi', compact('Lokasi'));
    }

    public function create()
    {
        $kendaraan = kendaraan::all();
        return view('Lokasi.create', compact('kendaraan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([    
        'id_k'              => 'required|exists:1dkendaraan,id',
        'lokasi_terakhir'   => 'required|string|max:200',
        'lokasi_saat_ini'   => 'required|string|max:200',
        'tanggal'           => 'required|date',
        'alamat'            => 'required|string|max:200',
        ]);

        Lokasi::create($data);

        return redirect()->route('Lokasi.index')
                        ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $Lokasi = Lokasi::findOrFail($id);
        $kendaraan = kendaraan::all();
        return view('Lokasi.edit', compact('Lokasi','kendaraan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
        'id_k'              => 'required|exists:1perusahaan,id',
        'lokasi_terakhir'   => 'required|',
        'lokasi_saat_ini'   => 'required|',
        'tanggal'           => 'required|date',
        'alamat'            => 'required|',
            // add more validation rules if needed
        ]);

        $Lokasi = Lokasi::findOrFail($id);
        $Lokasi->update($request->all());

        return redirect()->route('Lokasi.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $Lokasi = Lokasi::findOrFail($id);
        $Lokasi->delete();

        return redirect()->route('Lokasi.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $Lokasi = Lokasi::findOrFail($id);
        return view('Lokasi.delete', compact('Lokasi'));
    }
    
}
