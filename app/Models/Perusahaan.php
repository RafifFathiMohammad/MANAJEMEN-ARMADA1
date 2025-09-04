<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    protected $table = '1perusahaan';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = [
        'perusahaan',
        'alamat',
        'no_hp',
        // etc.
    ];
        public function personel()
    {
        return $this->hasMany(Personel::class);
    }

}

