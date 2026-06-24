<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Report;
use App\Models\District;
use App\Models\SchoolFacility;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Ringkasan Dashboard Utama Admin
    public function index()
    {
        $totalSchools = School::count();
        $pendingReports = Report::where('status', 'pending')->count();
        $processedReports = Report::where('status', 'process')->count();

        return view('admin.index', compact('totalSchools', 'pendingReports', 'processedReports'));
    }

    // [READ] Menampilkan Tabel Daftar Sekolah
    public function schoolIndex()
    {
        $schools = School::with(['district', 'facility'])->get();
        return view('admin.schools', compact('schools'));
    }

    // [CREATE] Menampilkan Form Tambah Sekolah Baru
    public function schoolCreate()
    {
        $districts = District::all(); // Untuk pilihan dropdown kecamatan
        return view('admin.schools_create', compact('districts'));
    }

    // [CREATE] Menyimpan Data Sekolah Baru ke Database (Terbaca di DBeaver)
    public function schoolStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'district_id' => 'required|exists:districts,id',
            'level' => 'required|in:SD,SMP,SMA_SMK',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'building_condition' => 'required|in:baik,rusak_ringan,rusak_berat',
            'is_internet_available' => 'required|boolean',
            'teacher_count' => 'required|integer|min:0',
            'student_count' => 'required|integer|min:0',
        ]);

        // 1. Simpan ke tabel schools
        $school = School::create([
            'name' => $request->name,
            'district_id' => $request->district_id,
            'level' => $request->level,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        // 2. Simpan ke tabel school_facilities (Relasi One-to-One)
        SchoolFacility::create([
            'school_id' => $school->id,
            'building_condition' => $request->building_condition,
            'is_internet_available' => $request->is_internet_available,
            'teacher_count' => $request->teacher_count,
            'student_count' => $request->student_count,
        ]);

        return redirect()->route('admin.schools.index')->with('success', 'Data sekolah & fasilitas spasial berhasil ditambahkan!');
    }

    // [UPDATE] Menampilkan Form Edit Sekolah
    public function schoolEdit($id)
    {
        $school = School::with('facility')->findOrFail($id);
        $districts = District::all();
        return view('admin.schools_edit', compact('school', 'districts'));
    }

    // [UPDATE] Memperbarui Data Sekolah di Database
    public function schoolUpdate(Request $request, $id)
    {
        $school = School::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'district_id' => 'required|exists:districts,id',
            'level' => 'required|in:SD,SMP,SMA_SMK',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'building_condition' => 'required|in:baik,rusak_ringan,rusak_berat',
            'is_internet_available' => 'required|boolean',
            'teacher_count' => 'required|integer|min:0',
            'student_count' => 'required|integer|min:0',
        ]);

        // Update data utama sekolah
        $school->update([
            'name' => $request->name,
            'district_id' => $request->district_id,
            'level' => $request->level,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        // Update data fasilitas sekolah
        $school->facility()->update([
            'building_condition' => $request->building_condition,
            'is_internet_available' => $request->is_internet_available,
            'teacher_count' => $request->teacher_count,
            'student_count' => $request->student_count,
        ]);

        return redirect()->route('admin.schools.index')->with('success', 'Data sekolah berhasil diperbarui!');
    }

    // [DELETE] Menghapus Data Sekolah
    public function schoolDestroy($id)
    {
        $school = School::findOrFail($id);
        $school->delete(); // Karena constrained('cascade'), data di tabel fasilitas otomatis ikut terhapus

        return redirect()->route('admin.schools.index')->with('success', 'Data sekolah telah berhasil dihapus dari sistem!');
    }

    // Manajemen Validasi Laporan Pengaduan Warga
    public function reportIndex()
    {
        $reports = Report::orderBy('created_at', 'desc')->get();
        return view('admin.reports', compact('reports'));
    }

    public function reportUpdateStatus(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $report->update(['status' => $request->status]);

        return redirect()->route('admin.reports.index')->with('success', 'Status pengaduan berhasil diperbarui!');
    }
}
