<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $fillable = ['district_id', 'name', 'level', 'latitude', 'longitude'];

    // Relasi ke tabel District (Kebalikan One to Many)
    public function district()
    {
        return $this->belongsTo(District::class);
    }

    // Relasi ke tabel Fasilitas Sekolah (One to One)
    public function facility()
    {
        return $this->hasOne(SchoolFacility::class);
    }
}
