<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kendaraan extends Model
{
    // 1) Point at your custom table
    protected $table = '1dkendaraan';

    protected $primaryKey = 'id'; 

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [

        'id_p',
        'plat_nomor',
        'nama',
        'jenis',
        'ramp',
        'kapasitas',
        'dimensi_truck',
        'dealer',
        'status_ODOL',
        'tahun_produksi',
        'keterangan',
        // etc.
    ];

    public function perusahaan()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Perusahaan::class, 'id_p', 'id');
    }
}
