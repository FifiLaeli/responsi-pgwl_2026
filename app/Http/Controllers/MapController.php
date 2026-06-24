<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;

class MapController extends Controller
{
    // Menampilkan halaman peta utama
    public function index()
    {
        return view('map');
    }

    // API internal untuk menyuplai data spasial ke Leaflet.js
    public function getGeoJson()
    {
        // Mengambil semua data sekolah beserta info kecamatan dan fasilitasnya
        $schools = School::with(['district', 'facility'])->get();

        $features = [];

        foreach ($schools as $school) {
            $features[] = [
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => [(float)$school->longitude, (float)$school->latitude]
                ],
                'properties' => [
                'id' => $school->id,
                'name' => $school->name,
                'level' => $school->level,
                'district' => $school->district->name,
                'zone' => $school->district->zone,
                'internet' => optional($school->facility)->is_internet_available
                    ? 'Ada'
                    : 'Tidak Ada',
                'condition' => optional($school->facility)->building_condition ?? '-',
                'teachers' => optional($school->facility)->teacher_count ?? 0,
                'students' => optional($school->facility)->student_count ?? 0,
                    ]
                    ];
                }

        return response()->json([
            'type' => 'FeatureCollection',
            'features' => $features
        ]);
    }
}
