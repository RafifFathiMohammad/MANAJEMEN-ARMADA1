<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan_Service extends Model
{
    protected $table = '1lservice';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [
        'id_service',
        // etc.
    ];

        public function Service()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Service::class, 'id_service', 'id');
    }
}
