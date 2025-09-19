<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan_Personel extends Model
{
    // 1) Point at your custom table
    protected $table = '1lpersonel';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [
        'id_p',
        'id_k',
        'id_j',
        'total_unit_diangkut',
        'jumlah_defect',
        // etc.
    ];

        public function Personel()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Personel::class, 'id_p', 'id');
    }
        public function Kendaraan()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Kendaraan::class, 'id_k', 'id');
    }
        public function Jenis()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Jenis::class, 'id_j', 'id');
    }
}
