<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function create()
    {
        return view('report-form');
    }

    public function store(Request $request)
    {
        // Validasi data input form
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'coordinates' => 'nullable|string'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            // Menyimpan file foto ke folder public/uploads/reports
            $imagePath = $request->file('image')->store('uploads/reports', 'public');
        }

        Report::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $imagePath,
            'coordinates' => $request->coordinates,
            'status' => 'pending'
        ]);

        return redirect()->route('report.create')->with('success', 'Laporan Anda berhasil dikirim dan akan segera diverifikasi!');
    }
}
