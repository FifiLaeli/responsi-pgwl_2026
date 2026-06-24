<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function index()
{
    // Menghitung jumlah sekolah per kategori zonasi topografi
    $zoneCounts = DB::table('districts')
        ->join('schools', 'districts.id', '=', 'schools.district_id')
        ->select('districts.zone', DB::raw('count(schools.id) as total'))
        ->groupBy('districts.zone')
        ->pluck('total', 'zone')
        ->toArray();

    // Menghitung jumlah kondisi gedung 'rusak_berat' di setiap zonasi
    $damagedBuildings = DB::table('districts')
        ->join('schools', 'districts.id', '=', 'schools.district_id')
        ->join('school_facilities', 'schools.id', '=', 'school_facilities.school_id')
        ->select('districts.zone', DB::raw("SUM(CASE WHEN school_facilities.building_condition = 'rusak_berat' THEN 1 ELSE 0 END) as total_rusak"))
        ->groupBy('districts.zone')
        ->pluck('total_rusak', 'zone')
        ->toArray();

    // Pastikan semua indeks zona terisi biar tidak error di Chart.js jika data kosong
    $zones = ['kota', 'pesisir', 'pegunungan'];
    $chartData = [];
    foreach ($zones as $zone) {
        $chartData['count'][$zone] = $zoneCounts[$zone] ?? 0;
        $chartData['damaged'][$zone] = $damagedBuildings[$zone] ?? 0;
    }

    return view('charts', compact('chartData'));
}
}
