<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenis extends Model
{
    // 1) Point at your custom table
    protected $table = '1jenis';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [
        'id',	
        'jenis_kendaraan',
        'tipe_kendaraan',
        // etc.
    ];  
}
