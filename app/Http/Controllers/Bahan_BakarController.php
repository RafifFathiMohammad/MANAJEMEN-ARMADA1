<?php

namespace App\Http\Controllers;

use App\Models\kendaraan;
use App\Models\Bahan_Bakar;
use App\Models\TBB;
use Illuminate\Http\Request;

class Bahan_BakarController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $Bahan_Bakar = Bahan_Bakar::with('kendaraan')->get();
        $Bahan_Bakar = Bahan_Bakar::with('tbb')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('data_bahan_bakar', compact('Bahan_Bakar'));
    }

    public function create()
    {
        $kendaraan = kendaraan::all();
        $TBB = TBB::all();
        return view('Bahan_Bakar.create', compact('kendaraan', 'TBB'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'id_k'              => 'required|exists:1dkendaraan,id',
        'bbsebelum'         => 'required|string|max:200',
        'pengisian'         => 'required|string|max:200',
        'bbsesudah'         => 'required|string|max:200',
        'id_tbb'            => 'required|exists:1tbb,id',
        'tanggal'           => 'required|date',
        ]);

        Bahan_Bakar::create($data);

        return redirect()->route('Bahan_Bakar.index')
                        ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $Bahan_Bakar = Bahan_Bakar::findOrFail($id);
        $kendaraan = kendaraan::all();
        $TBB = TBB::all();
        return view('Bahan_Bakar.edit', compact('Bahan_Bakar','kendaraan','TBB'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
        'id_k'              => 'required|exists:1perusahaan,id',
        'bbsebelum'         => 'required|',
        'pengisian'         => 'required|',
        'bbsesudah'         => 'required|',
        'id_tbb'            => 'required|exists:1tbb,id',
        'tanggal'           => 'required|date',
            // add more validation rules if needed
        ]);

        $Bahan_Bakar = Bahan_Bakar::findOrFail($id);
        $Bahan_Bakar->update($request->all());

        return redirect()->route('Bahan_Bakar.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $Bahan_Bakar = Bahan_Bakar::findOrFail($id);
        $Bahan_Bakar->delete();

        return redirect()->route('Bahan_Bakar.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $Bahan_Bakar = Bahan_Bakar::findOrFail($id);
        return view('Bahan_Bakar.delete', compact('Bahan_Bakar'));
    }
}
