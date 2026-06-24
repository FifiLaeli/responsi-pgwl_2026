<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\District;
use App\Models\School;
use App\Models\SchoolFacility;

class KendalEducationalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Memasukkan Data Contoh Kecamatan Lintas Karakteristik Topografi
        $kota = District::create(['name' => 'Kendal Kota', 'zone' => 'kota']);
        $pesisir = District::create(['name' => 'Rowosari', 'zone' => 'pesisir']);
        $gunung = District::create(['name' => 'Sukorejo', 'zone' => 'pegunungan']);

        // 2. Memasukkan Sekolah Contoh & Isian Data Fasilitas Spasialnya

        // --- Sampel Zona Kota ---
        $school1 = School::create([
            'district_id' => $kota->id,
            'name' => 'SMP Negeri 1 Kendal',
            'level' => 'SMP',
            'latitude' => -6.91890000,
            'longitude' => 110.20520000
        ]);
        SchoolFacility::create([
            'school_id' => $school1->id,
            'is_internet_available' => true,
            'building_condition' => 'baik',
            'teacher_count' => 45,
            'student_count' => 720
        ]);

        // --- Sampel Zona Pesisir Utara ---
        $school2 = School::create([
            'district_id' => $pesisir->id,
            'name' => 'SDN 1 Rowosari',
            'level' => 'SD',
            'latitude' => -6.89720000,
            'longitude' => 110.05340000
        ]);
        SchoolFacility::create([
            'school_id' => $school2->id,
            'is_internet_available' => true,
            'building_condition' => 'rusak_ringan', // Sering terdampak korosi air garam / rob
            'teacher_count' => 12,
            'student_count' => 180
        ]);

        // --- Sampel Zona Pegunungan Selatan ---
        $school3 = School::create([
            'district_id' => $gunung->id,
            'name' => 'SMA Negeri 1 Sukorejo',
            'level' => 'SMA_SMK',
            'latitude' => -7.09840000,
            'longitude' => 110.04610000
        ]);
        SchoolFacility::create([
            'school_id' => $school3->id,
            'is_internet_available' => false, // Contoh kendala blankspot pegunungan
            'building_condition' => 'rusak_berat',
            'teacher_count' => 28,
            'student_count' => 540
        ]);
                    // ======================================================
            // TAMBAHAN DATA ZONA KOTA
            // ======================================================

            $school4 = School::create([
                'district_id' => $kota->id,
                'name' => 'SMA Negeri 1 Kendal',
                'level' => 'SMA_SMK',
                'latitude' => -6.919800,
                'longitude' => 110.203500
            ]);

            SchoolFacility::create([
                'school_id' => $school4->id,
                'is_internet_available' => true,
                'building_condition' => 'baik',
                'teacher_count' => 52,
                'student_count' => 980
            ]);

            $school5 = School::create([
                'district_id' => $kota->id,
                'name' => 'SD Negeri Patukangan',
                'level' => 'SD',
                'latitude' => -6.916500,
                'longitude' => 110.208100
            ]);

            SchoolFacility::create([
                'school_id' => $school5->id,
                'is_internet_available' => true,
                'building_condition' => 'baik',
                'teacher_count' => 20,
                'student_count' => 350
            ]);

            // ======================================================
            // TAMBAHAN DATA ZONA PESISIR
            // ======================================================

            $school6 = School::create([
                'district_id' => $pesisir->id,
                'name' => 'SMP Negeri 2 Rowosari',
                'level' => 'SMP',
                'latitude' => -6.892100,
                'longitude' => 110.048700
            ]);

            SchoolFacility::create([
                'school_id' => $school6->id,
                'is_internet_available' => true,
                'building_condition' => 'rusak_ringan',
                'teacher_count' => 18,
                'student_count' => 270
            ]);

            $school7 = School::create([
                'district_id' => $pesisir->id,
                'name' => 'SD Negeri Tambaksari',
                'level' => 'SD',
                'latitude' => -6.901200,
                'longitude' => 110.060800
            ]);

            SchoolFacility::create([
                'school_id' => $school7->id,
                'is_internet_available' => false,
                'building_condition' => 'rusak_ringan',
                'teacher_count' => 10,
                'student_count' => 140
            ]);

            // ======================================================
            // TAMBAHAN DATA ZONA PEGUNUNGAN
            // ======================================================

            $school8 = School::create([
                'district_id' => $gunung->id,
                'name' => 'SMP Negeri 2 Sukorejo',
                'level' => 'SMP',
                'latitude' => -7.102800,
                'longitude' => 110.041200
            ]);

            SchoolFacility::create([
                'school_id' => $school8->id,
                'is_internet_available' => false,
                'building_condition' => 'rusak_berat',
                'teacher_count' => 16,
                'student_count' => 210
            ]);

            $school9 = School::create([
                'district_id' => $gunung->id,
                'name' => 'SD Negeri Gentinggunung',
                'level' => 'SD',
                'latitude' => -7.108400,
                'longitude' => 110.036700
            ]);

            SchoolFacility::create([
                'school_id' => $school9->id,
                'is_internet_available' => false,
                'building_condition' => 'rusak_berat',
                'teacher_count' => 8,
                'student_count' => 95
            ]);
            $school10 = School::create([
                'district_id' => $kota->id,
                'name' => 'SMP Negeri 2 Kendal',
                'level' => 'SMP',
                'latitude' => -6.9215,
                'longitude' => 110.2090
            ]);

            SchoolFacility::create([
                'school_id' => $school10->id,
                'is_internet_available' => true,
                'building_condition' => 'baik',
                'teacher_count' => 35,
                'student_count' => 650
            ]);

            $school11 = School::create([
                'district_id' => $kota->id,
                'name' => 'SMK Negeri 1 Kendal',
                'level' => 'SMA_SMK',
                'latitude' => -6.9172,
                'longitude' => 110.2114
            ]);

            SchoolFacility::create([
                'school_id' => $school11->id,
                'is_internet_available' => true,
                'building_condition' => 'baik',
                'teacher_count' => 60,
                'student_count' => 1200
            ]);
            $school12 = School::create([
                'district_id' => $pesisir->id,
                'name' => 'SMP Negeri 1 Rowosari',
                'level' => 'SMP',
                'latitude' => -6.8942,
                'longitude' => 110.0551
            ]);

            SchoolFacility::create([
                'school_id' => $school12->id,
                'is_internet_available' => true,
                'building_condition' => 'rusak_ringan',
                'teacher_count' => 22,
                'student_count' => 330
            ]);

            $school13 = School::create([
                'district_id' => $pesisir->id,
                'name' => 'SMA Negeri Rowosari',
                'level' => 'SMA_SMK',
                'latitude' => -6.9001,
                'longitude' => 110.0498
            ]);

            SchoolFacility::create([
                'school_id' => $school13->id,
                'is_internet_available' => false,
                'building_condition' => 'rusak_ringan',
                'teacher_count' => 25,
                'student_count' => 410
            ]);
            $school14 = School::create([
                'district_id' => $gunung->id,
                'name' => 'SMK Negeri Sukorejo',
                'level' => 'SMA_SMK',
                'latitude' => -7.1015,
                'longitude' => 110.0420
            ]);

            SchoolFacility::create([
                'school_id' => $school14->id,
                'is_internet_available' => false,
                'building_condition' => 'rusak_berat',
                'teacher_count' => 24,
                'student_count' => 500
            ]);

            $school15 = School::create([
                'district_id' => $gunung->id,
                'name' => 'SD Negeri Kalibogor',
                'level' => 'SD',
                'latitude' => -7.1078,
                'longitude' => 110.0392
            ]);

            SchoolFacility::create([
                'school_id' => $school15->id,
                'is_internet_available' => false,
                'building_condition' => 'rusak_berat',
                'teacher_count' => 9,
                'student_count' => 110
            ]);
            $school16 = School::create([
    'district_id' => $kota->id,
    'name' => 'SD Negeri Karangsari',
    'level' => 'SD',
    'latitude' => -6.9158,
    'longitude' => 110.2075
]);

SchoolFacility::create([
    'school_id' => $school16->id,
    'is_internet_available' => true,
    'building_condition' => 'baik',
    'teacher_count' => 14,
    'student_count' => 240
]);

$school17 = School::create([
    'district_id' => $pesisir->id,
    'name' => 'SD Negeri Sendang Sikucing',
    'level' => 'SD',
    'latitude' => -6.9052,
    'longitude' => 110.0634
]);

SchoolFacility::create([
    'school_id' => $school17->id,
    'is_internet_available' => false,
    'building_condition' => 'rusak_ringan',
    'teacher_count' => 11,
    'student_count' => 160
]);

$school18 = School::create([
    'district_id' => $gunung->id,
    'name' => 'SD Negeri Selokaton',
    'level' => 'SD',
    'latitude' => -7.1121,
    'longitude' => 110.0354
]);

SchoolFacility::create([
    'school_id' => $school18->id,
    'is_internet_available' => false,
    'building_condition' => 'rusak_berat',
    'teacher_count' => 8,
    'student_count' => 90
]);

$school19 = School::create([
    'district_id' => $kota->id,
    'name' => 'SMP Negeri 3 Kendal',
    'level' => 'SMP',
    'latitude' => -6.9203,
    'longitude' => 110.2148
]);

SchoolFacility::create([
    'school_id' => $school19->id,
    'is_internet_available' => true,
    'building_condition' => 'baik',
    'teacher_count' => 30,
    'student_count' => 520
]);

$school20 = School::create([
    'district_id' => $pesisir->id,
    'name' => 'SMK Pesisir Rowosari',
    'level' => 'SMA_SMK',
    'latitude' => -6.8974,
    'longitude' => 110.0578
]);

SchoolFacility::create([
    'school_id' => $school20->id,
    'is_internet_available' => false,
    'building_condition' => 'rusak_ringan',
    'teacher_count' => 20,
    'student_count' => 380
]);
 }
}
