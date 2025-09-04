<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan_Lokasi extends Model
{
    protected $table = '1llokasi';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [
        'id_lokasi',
        'id_perusahaan',
        'kode_area',
        // etc.
    ];

        public function Lokasi()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Lokasi::class, 'id_lokasi', 'id');
    }
        public function Perusahaan()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id');
    }

}
