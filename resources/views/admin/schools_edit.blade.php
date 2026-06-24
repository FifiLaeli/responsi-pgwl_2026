@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card card-dark p-4">
            <h3 class="fw-bold text-white mb-1">📝 Edit Data Spasial & Fasilitas Sekolah</h3>
            <p class="text-white-50 mb-4">Perbarui informasi atribut geospasial entitas sekolah.</p>

            <form action="{{ route('admin.schools.update', $school->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50">Nama Lembaga / Sekolah</label>
                        <input type="text" name="name" class="form-control bg-dark border-secondary text-white" value="{{ $school->name }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white-50">Jenjang</label>
                        <select name="level" class="form-select bg-dark border-secondary text-white" required>
                            <option value="SD" {{ $school->level == 'SD' ? 'selected' : '' }}>SD</option>
                            <option value="SMP" {{ $school->level == 'SMP' ? 'selected' : '' }}>SMP</option>
                            <option value="SMA_SMK" {{ $school->level == 'SMA_SMK' ? 'selected' : '' }}>SMA / SMK</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label text-white-50">Wilayah Kecamatan</label>
                        <select name="district_id" class="form-select bg-dark border-secondary text-white" required>
                            @foreach($districts as $district)
                                <option value="{{ $district->id }}" {{ $school->district_id == $district->id ? 'selected' : '' }}>
                                    {{ $district->name }} ({{ ucfirst($district->zone) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50">Latitude</label>
                        <input type="text" name="latitude" class="form-control bg-dark border-secondary text-white" value="{{ $school->latitude }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-white-50">Longitude</label>
                        <input type="text" name="longitude" class="form-control bg-dark border-secondary text-white" value="{{ $school->longitude }}" required>
                    </div>
                </div>

                <hr class="border-secondary my-4">
                <h5 class="text-info fw-bold mb-3">Indikator Kondisi Fasilitas</h5>

                <div class="row g-3">
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white-50">Kelayakan Bangunan Gedung</label>
                        <select name="building_condition" class="form-select bg-dark border-secondary text-white" required>
                            <option value="baik" {{ $school->facility->building_condition == 'baik' ? 'selected' : '' }}>Layak / Baik</option>
                            <option value="rusak_ringan" {{ $school->facility->building_condition == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="rusak_berat" {{ $school->facility->building_condition == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label text-white-50">Akses Jaringan Internet</label>
                        <select name="is_internet_available" class="form-select bg-dark border-secondary text-white" required>
                            <option value="1" {{ $school->facility->is_internet_available == 1 ? 'selected' : '' }}>Tersedia / Ada Koneksi</option>
                            <option value="0" {{ $school->facility->is_internet_available == 0 ? 'selected' : '' }}>Tidak Ada / Blankspot</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label text-white-50">Jumlah Guru</label>
                        <input type="number" name="teacher_count" class="form-control bg-dark border-secondary text-white" value="{{ $school->facility->teacher_count }}" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label text-white-50">Jumlah Murid</label>
                        <input type="number" name="student_count" class="form-control bg-dark border-secondary text-white" value="{{ $school->facility->student_count }}" required>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-custom-glow px-4 fw-bold">Perbarui Data</button>
                    <a href="{{ route('admin.schools.index') }}" class="btn btn-outline-secondary px-4 text-white">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
