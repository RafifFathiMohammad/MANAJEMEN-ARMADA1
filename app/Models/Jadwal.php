<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    // 1) Point at your custom table
    protected $table = '1jadwal';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [
        'id',
        'id_j',	
        'tanggal',
        // etc.
    ];

    public function dealer()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Dealer::class, 'id_j', 'id');
    }
  
}
