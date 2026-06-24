<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolFacility extends Model
{
    use HasFactory;

    protected $fillable = ['school_id', 'is_internet_available', 'building_condition', 'teacher_count', 'student_count'];

    // Relasi ke tabel School (Kebalikan One to One)
    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
