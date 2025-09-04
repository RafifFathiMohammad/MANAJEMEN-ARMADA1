<?php

namespace App\Http\Controllers;

use App\Models\Dealer;
use Illuminate\Http\Request;

class DealerController extends Controller
{
    public function index()
    {
        // Get all rows from 1dpersonel
        $Dealer = Dealer::all();

        // Render the 'dp' view (resources/views/dp.blade.php)
        return view('dealer', compact('Dealer'));
    }

    public function create()
    {
        return view('Dealer.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
        'nama'         => 'required|string|max:200',
        'area'         => 'required|string|max:200',
        ]);

        Dealer::create($data);

        return redirect()->route('Dealer.index')
                        ->with('success','Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $Dealer = Dealer::findOrFail($id);
        return view('Dealer.edit', compact('Dealer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|',
            'area' => 'required|',
            // add more validation rules if needed
        ]);

        $Dealer = Dealer::findOrFail($id);
        $Dealer->update($request->all());

        return redirect()->route('Dealer.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $Dealer = Dealer::findOrFail($id);
        $Dealer->delete();

        return redirect()->route('Dealer.index')->with('success', 'Data berhasil dihapus!');
    }

    public function deleteView($id)
    {
        $Dealer = Dealer::findOrFail($id);
        return view('Dealer.delete', compact('Dealer'));
    }

}
