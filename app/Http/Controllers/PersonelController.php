<?php

namespace App\Http\Controllers;

use App\Models\Personel;
use App\Models\Perusahaan;
use Illuminate\Http\Request;

class PersonelController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $Personel = Personel::with('perusahaan')->get();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('data_personel', compact('Personel'));
    }

    public function create()
    {
        $perusahaans = Perusahaan::all();
        return view('personel.create', compact('perusahaans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'nama'   => 'required|string|max:200',
        'id_p'   => 'required|exists:1perusahaan,id',
        'posisi' => 'required|string|max:200',
        'dealer' => 'required|string|max:200',
        'email'  => 'required|email|max:200',
        ]);

        Personel::create($data);

        return redirect()->route('personel.index')
                        ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $personel = Personel::findOrFail($id);
        $perusahaans = Perusahaan::all();
        return view('personel.edit', compact('personel', 'perusahaans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'   => 'required|',
            'id_p'   => 'required|exists:1perusahaan,id',
            'posisi' => 'required|',
            'dealer' => 'required|',
            'email'  => 'required|email|',
            // add more validation rules if needed
        ]);

        $personel = Personel::findOrFail($id);
        $personel->update($request->all());

        return redirect()->route('personel.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $personel = Personel::findOrFail($id);
        $personel->delete();

        return redirect()->route('personel.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $personel = Personel::findOrFail($id);
        return view('personel.delete', compact('personel'));
    }

}


