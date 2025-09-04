<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan_Bahan_Bakar extends Model
{
    protected $table = '1lbahan_bakar';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [
        'id_bahan_bakar',
        // etc.
    ];

        public function Bahan_Bakar()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Bahan_Bakar::class, 'id_bahan_bakar', 'id');
    }
}
