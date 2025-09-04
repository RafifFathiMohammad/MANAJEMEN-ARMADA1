<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Kesiapan;
use Illuminate\Http\Request;

class StatusController extends Controller
{
public function index()
    {
        // load related models
        $antrian  = \App\Models\Antrian::with(['personel','kendaraan', 'jenis'])->get();
        $kesiapan = \App\Models\Kesiapan::with(['kendaraan', 'jenis'])->get();

        return view('status_transport', compact('antrian', 'kesiapan'));
    }
}
