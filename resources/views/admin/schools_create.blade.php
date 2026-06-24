@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card card-dark p-4">
            <h3 class="fw-bold text-white mb-1">Tambah Lokasi & Fasilitas Sekolah</h3>
            <p class="text-white-50 mb-4">Input objek spasial baru yang akan langsung terintegrasi dengan DBeaver.</p>

            <form action="{{ route('admin.schools.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50">Nama Lembaga / Sekolah</label>
                        <input type="text" name="name" class="form-control bg-dark border-secondary text-white" placeholder="Contex: SMAN 1 Boja" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white-50">Jenjang</label>
                        <select name="level" class="form-select bg-dark border-secondary text-white" required>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA_SMK">SMA / SMK</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white-50">Wilayah Kecamatan</label>
                        <select name="district_id" class="form-select bg-dark border-secondary text-white" required>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}">{{ $district->name }} ({{ ucfirst($district->zone) }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50">Latitude (Garis Lintang Spasial)</label>
                        <input type="text" name="latitude" class="form-control bg-dark border-secondary text-white" placeholder="Contoh: -7.094552" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50">Longitude (Garis Bujur Spasial)</label>
                        <input type="text" name="longitude" class="form-control bg-dark border-secondary text-white" placeholder="Contoh: 110.046124" required>
                    </div>
                </div>

                <hr class="border-secondary my-4">
                <h5 class="text-info fw-bold mb-3">Indikator Kondisi Fasilitas</h5>

                <div class="row g-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white-50">Kelayakan Bangunan Gedung</label>
                        <select name="building_condition" class="form-select bg-dark border-secondary text-white" required>
                            <option value="baik">Layak / Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat / Butuh Rehabilitasi</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white-50">Akses Jaringan Internet</label>
                        <select name="is_internet_available" class="form-select bg-dark border-secondary text-white" required>
                            <option value="1">Tersedia / Ada Koneksi</option>
                            <option value="0">Tidak Ada / Blankspot</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label text-white-50">Jumlah Guru</label>
                        <input type="number" name="teacher_count" class="form-control bg-dark border-secondary text-white" value="0" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label text-white-50">Jumlah Murid</label>
                        <input type="number" name="student_count" class="form-control bg-dark border-secondary text-white" value="0" required>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-custom-glow px-4 fw-bold">Simpan ke Database</button>
                    <a href="{{ route('admin.schools.index') }}" class="btn btn-outline-secondary px-4 text-white">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
