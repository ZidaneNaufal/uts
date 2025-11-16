<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    use HasFactory;
    
    // Konfigurasi Tabel
    protected $table = 'biodata'; 
    public $timestamps = false; 

    // Relasi Pendidikan (Diurutkan dari lama ke baru)
    public function pendidikan()
    {
        return $this->hasMany(Pendidikan::class, 'biodata_id')->orderBy('tahun_mulai', 'asc');
    }

    // Relasi Pengalaman (Diurutkan dari lama ke baru)
    public function pengalaman()
    {
        return $this->hasMany(Pengalaman::class, 'biodata_id')->orderBy('tahun_mulai', 'asc');
    }

    // Relasi Keahlian (Diurutkan berdasarkan nama)
    public function keahlian()
    {
        return $this->hasMany(Keahlian::class, 'biodata_id')->orderBy('nama_keahlian', 'asc');
    }
}