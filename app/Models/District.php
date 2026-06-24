<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'zone'];

    // Relasi: Satu kecamatan memiliki banyak sekolah (One to Many)
    public function schools()
    {
        return $this->hasMany(School::class);
    }
}
