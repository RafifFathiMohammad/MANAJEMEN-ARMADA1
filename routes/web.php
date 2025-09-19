<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonelController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\kendaraanController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\Bahan_BakarController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\KesiapanController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\DealerController;
use App\Http\Controllers\Laporan_personelController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\Laporan_kendaraanController;
use App\Http\Controllers\Laporan_lokasiController;
use App\Http\Controllers\Laporan_bahan_bakarController;
use App\Http\Controllers\Laporan_serviceController;
use App\Http\Controllers\QrController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', function () {
    return view('welcome');
});

Route::get('/berita', function () {
    return view('berita');
});

Route::get('/tentang', function () {
    return view('tentang');
});

Route::get('/form', function () {
    return view('login');
});

Route::get('/main', function () {
    return view('main');
});

//Route::get('/dp', function () {
//    return view('dp');
//});

//Route::get('/dk', function () {
//    return view('dk');
//});

//Route::get('/dl', function () {
//    return view('dl');
//});

// Route::get('/dbb', function () {
//     return view('dbb');
// });

// Route::get('/ds', function () {
//     return view('ds');
// });

Route::get('/scan', function () {
    return view('scan');
});

//Route::get('/st', function () {
//   return view('st');
//});

Route::get('/jadwal', function () {
    return view('jadwal');
});

Route::get('/pl', function () {
    return view('pl');
});

Route::get('/kl', function () {
    return view('kl');
});

Route::get('/ll', function () {
    return view('ll');
});

Route::get('/bl', function () {
    return view('bl');
});

Route::get('/sl', function () {
    return view('sl');
});

Route::get('/level', function () {
    return view('level');
});

Route::get('/admin', function () {
    return view('admin');
});

// show the form
Route::get('login', function () {
    return view('auth.login');
})->name('login');

// handle the POST
Route::post('login', [App\Http\Controllers\Auth\LoginController::class, 'login']);




Route::get('/admin', [AdminController::class, 'index'])
     ->name('admin.index');

Route::get('/admin/{user}/edit', [AdminController::class, 'edit'])
     ->name('admin.edit');

Route::get('/admin/{user}/delete', [AdminController::class, 'delete'])
     ->name('admin.delete');



Route::get('/level', [LevelController::class, 'index'])
     ->name('level.index');

Route::get('/level/{user}/edit', [LevelController::class, 'edit'])
     ->name('level.edit');
     
Route::get('/level/{user}/delete', [LevelController::class, 'delete'])
     ->name('level.delete');

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



Route::get('/data_personel', [PersonelController::class, 'index'])
     ->name('personel.index');

Route::get('/data_personel/create', [PersonelController::class, 'create'])
     ->name('personel.create');

Route::post('/data_personel', [PersonelController::class, 'store'])
     ->name('personel.store');

Route::get('/data_personel/{user}/edit', [PersonelController::class, 'edit'])
     ->name('personel.edit');

Route::put('/personel/{id}', [PersonelController::class, 'update'])
    ->name('personel.update');
     
Route::delete('/personel/{id}', [PersonelController::class, 'destroy'])
    ->name('personel.destroy');

Route::get('/personel/{id}/delete', [PersonelController::class, 'deleteView'])
    ->name('personel.delete.view');



Route::get('/data_kendaraan', [kendaraanController::class, 'index'])
     ->name('kendaraan.index');

Route::get('/data_kendaraan/create', [kendaraanController::class, 'create'])
     ->name('kendaraan.create');

Route::post('/data_kendaraan', [kendaraanController::class, 'store'])
     ->name('kendaraan.store');

Route::get('/data_kendaraan/{user}/edit', [kendaraanController::class, 'edit'])
     ->name('kendaraan.edit');

Route::put('/kendaraan/{id}', [kendaraanController::class, 'update'])
    ->name('kendaraan.update');
     
Route::delete('/kendaraan/{id}', [kendaraanController::class, 'destroy'])
    ->name('kendaraan.destroy');
    
Route::get('/kendaraan/{id}/delete', [kendaraanController::class, 'deleteView'])
    ->name('kendaraan.delete.view');



Route::get('/data_lokasi', [LokasiController::class, 'index'])
     ->name('Lokasi.index');

Route::get('/data_lokasi/create', [LokasiController::class, 'create'])
     ->name('Lokasi.create');

Route::post('/data_lokasi', [LokasiController::class, 'store'])
     ->name('Lokasi.store');

Route::get('/data_lokasi/{user}/edit', [LokasiController::class, 'edit'])
     ->name('Lokasi.edit');

Route::put('/Lokasi/{id}', [LokasiController::class, 'update'])
    ->name('Lokasi.update');
     
Route::delete('/Lokasi/{id}', [LokasiController::class, 'destroy'])
    ->name('Lokasi.destroy');
    
Route::get('/Lokasi/{id}/delete', [LokasiController::class, 'deleteView'])
    ->name('Lokasi.delete.view');



Route::get('/data_bahan_bakar', [Bahan_BakarController::class, 'index'])
     ->name('Bahan_Bakar.index');

Route::get('/data_bahan_bakar/create', [Bahan_BakarController::class, 'create'])
     ->name('Bahan_Bakar.create');

Route::post('/data_bahan_bakar', [Bahan_BakarController::class, 'store'])
     ->name('Bahan_Bakar.store');

Route::get('/data_bahan_bakar/{user}/edit', [Bahan_BakarController::class, 'edit'])
     ->name('Bahan_Bakar.edit');

Route::put('/Bahan_Bakar/{id}', [Bahan_BakarController::class, 'update'])
    ->name('Bahan_Bakar.update');
     
Route::delete('/Bahan_Bakar/{id}', [Bahan_BakarController::class, 'destroy'])
    ->name('Bahan_Bakar.destroy');
    
Route::get('/Bahan_Bakar/{id}/delete', [Bahan_BakarController::class, 'deleteView'])
    ->name('Bahan_Bakar.delete.view');



Route::get('/data_service', [ServiceController::class, 'index'])
     ->name('Service.index');

Route::get('/data_service/create', [ServiceController::class, 'create'])
     ->name('Service.create');

Route::post('/data_service', [ServiceController::class, 'store'])
     ->name('Service.store');

Route::get('/data_service/{user}/edit', [ServiceController::class, 'edit'])
     ->name('Service.edit');

Route::put('/Service/{id}', [ServiceController::class, 'update'])
    ->name('Service.update');
     
Route::delete('/Service/{id}', [ServiceController::class, 'destroy'])
    ->name('Service.destroy');
    
Route::get('/Service/{id}/delete', [ServiceController::class, 'deleteView'])
    ->name('Service.delete.view');



Route::get('/status_transport', [StatusController::class, 'index'])
    ->name('status_transport.index');



Route::get('/status_transport/antrian', [AntrianController::class, 'index'])
    ->name('Antrian.index');

Route::get('/status_transport/antrian/create', [AntrianController::class, 'create'])
     ->name('Antrian.create');

Route::post('/status_transport/antrian/', [AntrianController::class, 'store'])
     ->name('Antrian.store');

Route::get('/status_transport/antrian/{user}/edit', [AntrianController::class, 'edit'])
     ->name('Antrian.edit');

Route::put('/Antrian/{id}', [AntrianController::class, 'update'])
    ->name('Antrian.update');
     
Route::delete('/Antrian/{id}', [AntrianController::class, 'destroy'])
    ->name('Antrian.destroy');
    
Route::get('/Antrian/{id}/delete', [AntrianController::class, 'deleteView'])
    ->name('Antrian.delete.view');


Route::get('/status_transport/kesiapan', [KesiapanController::class, 'index'])
    ->name('Kesiapan.index');

Route::get('/status_transport/kesiapan/create', [KesiapanController::class, 'create'])
     ->name('Kesiapan.create');

Route::post('/status_transport/kesiapan', [KesiapanController::class, 'store'])
     ->name('Kesiapan.store');

Route::get('/status_transport/kesiapan/{user}/edit', [KesiapanController::class, 'edit'])
     ->name('Kesiapan.edit');

Route::put('/Kesiapan/{id}', [KesiapanController::class, 'update'])
    ->name('Kesiapan.update');
     
Route::delete('/Kesiapan/{id}', [KesiapanController::class, 'destroy'])
    ->name('Kesiapan.destroy');
    
Route::get('/Kesiapan/{id}/delete', [KesiapanController::class, 'deleteView'])
    ->name('Kesiapan.delete.view');


Route::get('/perusahaan', [PerusahaanController::class, 'index'])
    ->name('Perusahaan.index');

Route::get('/perusahaan/create', [PerusahaanController::class, 'create'])
     ->name('Perusahaan.create');

Route::post('/perusahaan', [PerusahaanController::class, 'store'])
     ->name('Perusahaan.store');

Route::get('/perusahaan/{user}/edit', [PerusahaanController::class, 'edit'])
     ->name('Perusahaan.edit');

Route::put('/Perusahaan/{id}', [PerusahaanController::class, 'update'])
    ->name('Perusahaan.update');
     
Route::delete('/Perusahaan/{id}', [PerusahaanController::class, 'destroy'])
    ->name('Perusahaan.destroy');
    
Route::get('/Perusahaan/{id}/delete', [PerusahaanController::class, 'deleteView'])
    ->name('Perusahaan.delete.view');

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


Route::get('/laporan_personel', [Laporan_personelController::class, 'index'])
     ->name('laporan_personel.index');

Route::get('/laporan_personel/create', [Laporan_personelController::class, 'create'])
     ->name('laporan_personel.create');

Route::post('/laporan_personel', [Laporan_personelController::class, 'store'])
     ->name('laporan_personel.store');

Route::delete('/laporan_personel/{id}', [Laporan_personelController::class, 'destroy'])
    ->name('laporan_personel.destroy');
    
Route::get('/laporan_personel/{id}/delete', [Laporan_personelController::class, 'deleteView'])
    ->name('laporan_personel.delete.view');


Route::get('/laporan_kendaraan', [Laporan_kendaraanController::class, 'index'])
     ->name('laporan_kendaraan.index');    

Route::get('/laporan_kendaraan/create', [laporan_kendaraanController::class, 'create'])
     ->name('laporan_kendaraan.create');

Route::post('/laporan_kendaraan', [laporan_kendaraanController::class, 'store'])
     ->name('laporan_kendaraan.store');

Route::delete('/laporan_kendaraan/{id}', [laporan_kendaraanController::class, 'destroy'])
    ->name('laporan_kendaraan.destroy');
    
Route::get('/laporan_kendaraan/{id}/delete', [laporan_kendaraanController::class, 'deleteView'])
    ->name('laporan_kendaraan.delete.view');


Route::get('/laporan_lokasi', [Laporan_lokasiController::class, 'index'])
     ->name('laporan_lokasi.index');   

Route::get('/laporan_lokasi/create', [Laporan_lokasiController::class, 'create'])
     ->name('laporan_lokasi.create');

Route::post('/laporan_lokasi', [Laporan_lokasiController::class, 'store'])
     ->name('laporan_lokasi.store');

Route::delete('/laporan_lokasi/{id}', [Laporan_lokasiController::class, 'destroy'])
    ->name('laporan_lokasi.destroy');
    
Route::get('/laporan_lokasi/{id}/delete', [Laporan_lokasiController::class, 'deleteView'])
    ->name('laporan_lokasi.delete.view');


Route::get('/laporan_bahan_bakar', [Laporan_bahan_bakarController::class, 'index'])
     ->name('laporan_bahan_bakar.index');   

Route::get('/laporan_bahan_bakar/create', [Laporan_bahan_bakarController::class, 'create'])
     ->name('laporan_bahan_bakar.create');

Route::post('/laporan_bahan_bakar', [Laporan_bahan_bakarController::class, 'store'])
     ->name('laporan_bahan_bakar.store');

Route::delete('/laporan_bahan_bakar/{id}', [Laporan_bahan_bakarController::class, 'destroy'])
    ->name('laporan_bahan_bakar.destroy');
    
Route::get('/laporan_bahan_bakar/{id}/delete', [Laporan_bahan_bakarController::class, 'deleteView'])
    ->name('laporan_bahan_bakar.delete.view');


Route::get('/laporan_service', [Laporan_serviceController::class, 'index'])
     ->name('laporan_service.index');   

Route::get('/laporan_service/create', [Laporan_serviceController::class, 'create'])
     ->name('laporan_service.create');

Route::post('/laporan_service', [Laporan_serviceController::class, 'store'])
     ->name('laporan_service.store');

Route::delete('/laporan_service/{id}', [Laporan_serviceController::class, 'destroy'])
    ->name('laporan_service.destroy');
    
Route::get('/laporan_service/{id}/delete', [Laporan_serviceController::class, 'deleteView'])
    ->name('laporan_service.delete.view');
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//Route::get('/absen_qr', [QrController::class, 'youtube'])->name('qr.youtube');

// Page shown after the QR is scanned
Route::view('/scan', 'scan')->name('scan');

// QR image itself – now encoding the /after-scan URL
Route::get('/absen_qr', [QrController::class, 'absen'])->name('qr.absen');



//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

Route::get('/dealer', [DealerController::class, 'index'])
    ->name('Dealer.index');

Route::get('/dealer/create', [DealerController::class, 'create'])
     ->name('Dealer.create');

Route::post('/dealer', [DealerController::class, 'store'])
     ->name('Dealer.store');
     
Route::get('/dealer/{user}/edit', [DealerController::class, 'edit'])
     ->name('Dealer.edit');

Route::put('/Dealer/{id}', [DealerController::class, 'update'])
    ->name('Dealer.update');
     
Route::delete('/Dealer/{id}', [DealerController::class, 'destroy'])
    ->name('Dealer.destroy');
    
Route::get('/Dealer/{id}/delete', [DealerController::class, 'deleteView'])
    ->name('Dealer.delete.view');


Route::get('/jadwal', [JadwalController::class, 'index'])
    ->name('Jadwal.index');

Route::get('/jadwal/create', [JadwalController::class, 'create'])
     ->name('Jadwal.create');

Route::post('/jadwal', [JadwalController::class, 'store'])
     ->name('Jadwal.store');
     
Route::get('/jadwal/{user}/edit', [JadwalController::class, 'edit'])
     ->name('Jadwal.edit');

Route::put('/Jadwal/{id}', [JadwalController::class, 'update'])
    ->name('Jadwal.update');
     
Route::delete('/Jadwal/{id}', [JadwalController::class, 'destroy'])
    ->name('Jadwal.destroy');
    
Route::get('/Jadwal/{id}/delete', [JadwalController::class, 'deleteView'])
    ->name('Jadwal.delete.view');