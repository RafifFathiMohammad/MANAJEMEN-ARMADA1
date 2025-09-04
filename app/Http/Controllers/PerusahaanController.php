<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
        public function index()
    {
        // Get all rows from 1dpersonel
        $Perusahaan = Perusahaan::all();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('perusahaan', compact('Perusahaan'));
    }

    public function create()
    {
        return view('Perusahaan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'id'           => 'required|integer',
        'perusahaan'   => 'required|string|max:200',
        'alamat'       => 'required|string|max:200',
        'no_hp'        => 'required|string|max:200',
        ]);

        Perusahaan::create($data);

        return redirect()->route('Perusahaan.index')
                        ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $Perusahaan = Perusahaan::findOrFail($id);
        return view('Perusahaan.edit', compact('Perusahaan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'perusahaan'    => 'required|',
            'alamat'        => 'required|',
            'no_hp'         => 'required|',
            // add more validation rules if needed
        ]);

        $Perusahaan = Perusahaan::findOrFail($id);
        $Perusahaan->update($request->all());

        return redirect()->route('Perusahaan.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $Perusahaan = Perusahaan::findOrFail($id);
        $Perusahaan->delete();

        return redirect()->route('Perusahaan.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $Perusahaan = Perusahaan::findOrFail($id);
        return view('Perusahaan.delete', compact('Perusahaan'));
    }

}
