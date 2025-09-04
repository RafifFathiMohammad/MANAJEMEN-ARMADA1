<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{

    public function index()
    {
        // Get all rows from 1dpersonel
        $penjadwal = Jadwal::with('Dealer')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('jadwal', compact('penjadwal'));
    }

    public function create()
    {
        $Dealer = Dealer::all();
        return view('Jadwal.create', compact('Dealer'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'id_j'            => 'required|integer',
        'tanggal'         => 'required|date',
        ]);

        Jadwal::create($data);

        return redirect()->route('Jadwal.index')
                        ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $Jadwal = Jadwal::findOrFail($id);
        $Dealer = Dealer::all();
        return view('Jadwal.edit', compact('Jadwal','Dealer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_j'      => 'required|integer',
            'tanggal'   => 'required|date',
            // add more validation rules if needed
        ]);

        $Jadwal = Jadwal::findOrFail($id);
        $Jadwal->update($request->all());

        return redirect()->route('Jadwal.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $Jadwal = Jadwal::findOrFail($id);
        $Jadwal->delete();

        return redirect()->route('Jadwal.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $Jadwal = Jadwal::findOrFail($id);
        return view('Jadwal.delete', compact('Jadwal'));
    }

}
