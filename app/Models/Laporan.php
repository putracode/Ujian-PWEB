<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $guarded = [''];

    public function masyarakat()
    {
        return $this->belongsTo(Masyarakat::class);
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function tanggapans()
    {
        return $this->hasMany(Tanggapan::class);
    }
}
