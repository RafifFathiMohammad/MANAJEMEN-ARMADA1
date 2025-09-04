<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
{
    // 1) Point at your custom table
    protected $table = '1antrian';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [
        'id_p',
        'id_k',
        'id_jk',
        'jma',
        // etc.
    ];

            public function kendaraan()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(kendaraan::class, 'id_k', 'id');
    }
            public function Jenis()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Jenis::class, 'id_jk', 'id');
    }    
                public function personel()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Personel::class, 'id_p', 'id');
    }    
}

