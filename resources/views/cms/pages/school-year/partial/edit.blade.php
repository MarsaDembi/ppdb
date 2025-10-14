@extends('cms.layouts.main', ['title' => 'Tahun Ajaran'])
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="mb-0 font-medium">Tahun Ajaran</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('school-year.index') }}">Tahun Ajaran</a></li>
                <li class="breadcrumb-item" aria-current="page">Edit Tahun Ajaran</li>
            </ul>
        </div>
    </div>
    <!-- [ breadcrumb ] end -->

    <!-- [ Main Content ] start -->
    <div class="col-span-12">
        <div class="card">
            <div class="card-header">
                <h5>Form Edit Tahun Ajaran</h5>
            </div>
            <form action="{{ route('school-year.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="grid grid-cols-12 gap-3">
                        <div class="col-span-12 md:col-span-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="year">Tahun Ajaran <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="year" id="year" class="form-control"
                                    placeholder="Masukkan Tahun Ajaran. Cth: (2024/2025)" value="{{ old('year', $data->year) }}"
                                    required>
                                @error('year')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-span-12 md:col-span-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="is_active">Status <span class="text-danger">*</span></label>
                                <select name="is_active" id="is_active" class="form-control" required>
                                    <option value="" selected disabled>Pilih Status Tahun Ajaran</option>
                                    <option value="1" {{ old('is_active', $data->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('is_active', $data->is_active) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('is_active')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('school-year.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    <!-- [ Main Content ] end -->
@endsection
