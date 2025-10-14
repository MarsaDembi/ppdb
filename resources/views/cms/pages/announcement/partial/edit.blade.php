@extends('cms.layouts.main', ['title' => 'Pengumuman'])
@section('content')
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="mb-0 font-medium">Pengumuman</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('announcement.index') }}">Pengumuman</a></li>
                <li class="breadcrumb-item" aria-current="page">Edit Pengumuman</li>
            </ul>
        </div>
    </div>
    <!-- [ breadcrumb ] end -->

    <!-- [ Main Content ] start -->
    <div class="col-span-12">
        <div class="card">
            <div class="card-header">
                <h5>Form Edit Pengumuman</h5>
            </div>
            <form action="{{ route('announcement.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="grid grid-cols-12 gap-3">
                        <div class="col-span-12 md:col-span-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="title">Judul <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control"
                                    placeholder="Masukkan Judul Pengumuman" value="{{ old('title', $data->title) }}"
                                    required>
                                @error('title')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-span-12 md:col-span-6">
                            <div class="form-group mb-3">
                                <label class="form-label" for="is_published">Status <span class="text-danger">*</span></label>
                                <select name="is_published" id="is_published" class="form-control" required>
                                    <option value="" selected disabled>Pilih Status Pengumuman</option>
                                    <option value="1" {{ old('is_published', $data->is_published) == 1 ? 'selected' : '' }}>Publish</option>
                                    <option value="0" {{ old('is_published', $data->is_published) == 0 ? 'selected' : '' }}>Tidak Publish</option>
                                </select>
                                @error('is_published')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col-span-12">
                            <div class="form-group mb-3">
                                <label class="form-label" for="content">Deskripsi <span
                                        class="text-danger">*</span></label>
                                <textarea name="content" id="content" class="form-control" rows="5"
                                    placeholder="Masukkan Deskripsi Pengumuman" required>{{ old('content', $data->content) }}</textarea>
                                @error('content')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('announcement.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>

    <!-- [ Main Content ] end -->
@endsection
