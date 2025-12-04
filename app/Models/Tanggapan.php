<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    protected $guarded = [''];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class);
    }

    public function masyarakat()
    {
        return $this->belongsTo(Masyarakat::class);
    }
}
