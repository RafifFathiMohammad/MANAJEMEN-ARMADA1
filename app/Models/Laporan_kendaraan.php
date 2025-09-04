<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Laporan_kendaraan extends Model
{
    // 1) Point at your custom table
    protected $table = '1lkendaraan';

    // 2) If your PK isn’t "id":
    // protected $primaryKey = 'your_pk_column';

    // 3) If you don’t have created_at/updated_at:
    public $timestamps = false;

    // 4) The columns you’ll fill/read
    protected $fillable = [
        'id_kendaraan',
        'id_perusahaan',
        'id_dealer',
        'id_jk',
        'keluar_gudang',
        'sampai_dealer',
        'total_leadtime_per_hari',
        'total_leadtime_per_jam',
        'hari',
        'jam',
        'defect',
        'status_leadtime',
        'status_defect',
        'area_bagian_defect',
        'penilaian',
        // etc.
    ];

        public function Kendaraan()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Kendaraan::class, 'id_kendaraan', 'id');
    }
            public function Perusahaan()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan', 'id');
    }
                public function Dealer()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Dealer::class, 'id_dealer', 'id');
    }

            public function Jenis()
    {
        // Model name, foreign key on this table, owner key on the other
        return $this->belongsTo(Jenis::class, 'id_jk', 'id');
    }

        // === Accessors ===
    public function getTotalLeadtimePerHariMenitAttribute()
    {
        if (!$this->total_leadtime_per_hari) return null;
        $time = Carbon::parse($this->total_leadtime_per_hari);
        return $time->hour * 60 + $time->minute;
    }

    public function getTotalLeadtimePerJamMenitAttribute()
    {
        if (!$this->total_leadtime_per_jam) return null;
        $time = Carbon::parse($this->total_leadtime_per_jam);
        return $time->hour * 60 + $time->minute;
    }
        public function getjamMenitAttribute()
    {
        if (!$this->jam) return null;
        $time = Carbon::parse($this->jam);
        return $time->hour * 60 + $time->minute;
    }
}
