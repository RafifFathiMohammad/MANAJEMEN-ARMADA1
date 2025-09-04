<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan_Bakar extends Model
{
    // 1) Point at your custom table
    protected $table = '1bb';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [

        'id_k',
        'bbsebelum',
        'pengisian',
        'bbsesudah',
        'id_tbb',
        'tanggal',
        // etc.
    ];
            public function kendaraan()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(kendaraan::class, 'id_k', 'id');
    }
            public function tbb()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(TBB::class, 'id_tbb', 'id');
    }    
}
