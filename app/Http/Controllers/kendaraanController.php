<?php

namespace App\Http\Controllers;

use App\Models\kendaraan;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class kendaraanController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $kendaraan = kendaraan::with('perusahaan')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('data_kendaraan', compact('kendaraan'));
    }

    public function create()
    {
        $perusahaans = Perusahaan::all();
        return view('kendaraan.create', compact('perusahaans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_p' => 'required|exists:1perusahaan,id',
            'plat_nomor' => 'required|string|max:200',
            'nama' => 'required|string|max:200',
            'jenis' => 'required|string|max:200',
            'ramp' => 'required|string|max:200',
            'kapasitas' => 'required|integer',
            'dimensi_truck' => 'required|string|max:200',
            'status_ODOL' => 'required|string|max:200',
            'tahun_produksi' => 'required|integer',
            'keterangan' => 'required|string|max:200',
        ]);

        kendaraan::create($data);

        return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kendaraan = kendaraan::findOrFail($id);
        $perusahaans = Perusahaan::all();
        return view('kendaraan.edit', compact('kendaraan', 'perusahaans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
        'id_p'               => 'required|exists:1perusahaan,id', // FK check
        'plat_nomor'         => 'required|',
        'nama'               => 'required|',
        'jenis'              => 'required|',
        'ramp'               => 'required|',
        'kapasitas'          => 'required|integer',
        'dimensi_truck'      => 'required|',
        'status_ODOL'        => 'required|',
        'tahun_produksi'     => 'required|integer',
        'keterangan'         => 'required|',
            // add more validation rules if needed
        ]);

        $kendaraan = kendaraan::findOrFail($id);
        $kendaraan->update($request->all());

        return redirect()->route('kendaraan.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kendaraan = kendaraan::findOrFail($id);
        $kendaraan->delete();

        return redirect()->route('kendaraan.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $kendaraan = kendaraan::findOrFail($id);
        return view('kendaraan.delete', compact('kendaraan'));
    }

}
