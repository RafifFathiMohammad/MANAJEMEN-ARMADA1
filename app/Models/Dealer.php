<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dealer extends Model{
    // 1) Point at your custom table
    protected $table = '1dealer';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [
        'nama',
        'area',
        // etc.
    ];

}
