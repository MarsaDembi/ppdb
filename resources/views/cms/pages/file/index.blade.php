@extends('cms.layouts.main', ['title' => 'Berkas'])

@section('content')
    <div class="page-header">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="mb-0 font-medium">Berkas Persyaratan</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item" aria-current="page">Berkas</li>
            </ul>
        </div>
    </div>
    <div class="row">
        {{-- Menggunakan col-md-8 dan card shadow-sm sesuai kode asli Anda --}}
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('file.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-12 gap-3 mb-3">
                            
                            {{-- Kartu Keluarga --}}
                            <div class="col-span-12 md:col-span-6">
                                <label class="form-label" for="family_card">Kartu Keluarga <span class="text-danger">*</span></label>
                                <input type="file" name="family_card" id="family_card" class="form-control"
                                    accept="image/jpeg,image/png,image/jpg"
                                    onchange="previewPhoto(event, 'family-preview')">
                                <small class="text-muted d-block mt-1">
                                    Maksimal 2MB. Ekstensi yang diizinkan: jpg, jpeg, png.
                                </small>

                                @error('family_card')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror

                                <div class="mt-2 border p-2 rounded max-w-[150px]">
                                    <img id="family-preview"
                                        src="{{ $data->file->family_card ? route('getImage', ['path' => 'file', 'imageName' => $data->file->family_card]) : '#' }}"
                                        alt="Preview Kartu Keluarga"
                                        style="max-width: 150px; max-height: 150px;"
                                        {{-- Logika Blade untuk display:none dipindahkan ke class/style --}}
                                        class="{{ $data->file->family_card ? '' : 'hidden' }}">
                                </div>
                            </div>

                            {{-- Akta Kelahiran --}}
                            <div class="col-span-12 md:col-span-6">
                                <label class="form-label" for="birth_certificate">Akta Kelahiran <span class="text-danger">*</span></label>
                                <input type="file" name="birth_certificate" id="birth_certificate" class="form-control"
                                    accept="image/jpeg,image/png,image/jpg" onchange="previewPhoto(event, 'birth-preview')">
                                <small class="text-muted d-block mt-1">
                                    Maksimal 2MB. Ekstensi yang diizinkan: jpg, jpeg, png.
                                </small>

                                @error('birth_certificate')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror

                                <div class="mt-2 border p-2 rounded max-w-[150px]">
                                    <img id="birth-preview"
                                        src="{{ $data->file->birth_certificate ? route('getImage', ['path' => 'file', 'imageName' => $data->file->birth_certificate]) : '#' }}"
                                        alt="Preview Akta Kelahiran"
                                        style="max-width: 150px; max-height: 150px;"
                                        class="{{ $data->file->birth_certificate ? '' : 'hidden' }}">
                                </div>
                            </div>

                            {{-- Ijazah / SKL --}}
                            <div class="col-span-12 md:col-span-6">
                                <label class="form-label" for="school_certificate">Ijazah / SKL <span class="text-danger">*</span></label>
                                <input type="file" name="school_certificate" id="school_certificate" class="form-control"
                                    accept="image/jpeg,image/png,image/jpg"
                                    onchange="previewPhoto(event, 'school-preview')">
                                <small class="text-muted d-block mt-1">
                                    Maksimal 2MB. Ekstensi yang diizinkan: jpg, jpeg, png.
                                </small>

                                @error('school_certificate')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror

                                <div class="mt-2 border p-2 rounded max-w-[150px]">
                                    <img id="school-preview"
                                        src="{{ $data->file->school_certificate ? route('getImage', ['path' => 'file', 'imageName' => $data->file->school_certificate]) : '#' }}"
                                        alt="Preview Ijazah/SKL"
                                        style="max-width: 150px; max-height: 150px;"
                                        class="{{ $data->file->school_certificate ? '' : 'hidden' }}">
                                </div>
                            </div>

                            {{-- Bukti Pembayaran --}}
                            <div class="col-span-12 md:col-span-6">
                                <label class="form-label" for="proof_payment">Bukti Pembayaran <span class="text-danger">*</span></label>
                                <input type="file" name="proof_payment" id="proof_payment" class="form-control"
                                    accept="image/jpeg,image/png,image/jpg"
                                    onchange="previewPhoto(event, 'payment-preview')">
                                <small class="text-muted d-block mt-1">
                                    Maksimal 2MB. Ekstensi yang diizinkan: jpg, jpeg, png.
                                </small>

                                @error('proof_payment')
                                    <small class="text-danger mt-1">{{ $message }}</small>
                                @enderror

                                <div class="mt-2 border p-2 rounded max-w-[150px]">
                                    <img id="payment-preview"
                                        src="{{ $data->file->proof_payment ? route('getImage', ['path' => 'file', 'imageName' => $data->file->proof_payment]) : '#' }}"
                                        alt="Preview Bukti Pembayaran"
                                        style="max-width: 150px; max-height: 150px;"
                                        class="{{ $data->file->proof_payment ? '' : 'hidden' }}">
                                </div>
                            </div>

                            {{-- Surat Pindah (Conditional) --}}
                            @if ($data->profile->is_transfer == '1')
                                <div class="col-span-12 md:col-span-6">
                                    <label class="form-label" for="transfer_letter">Surat Pindah <span
                                            class="text-danger">*</span></label>
                                    <input type="file" name="transfer_letter" id="transfer_letter" class="form-control"
                                        accept="image/jpeg,image/png,image/jpg"
                                        onchange="previewPhoto(event, 'transfer-preview')">
                                    <small class="text-muted d-block mt-1">
                                        Maksimal 2MB. Ekstensi yang diizinkan: jpg, jpeg, png.
                                    </small>

                                    @error('transfer_letter')
                                        <small class="text-danger mt-1">{{ $message }}</small>
                                    @enderror

                                    <div class="mt-2 border p-2 rounded max-w-[150px]">
                                        <img id="transfer-preview"
                                            src="{{ $data->file->transfer_letter ? route('getImage', ['path' => 'file', 'imageName' => $data->file->transfer_letter]) : '#' }}"
                                            alt="Preview Surat Pindah"
                                            style="max-width: 150px; max-height: 150px;"
                                            class="{{ $data->file->transfer_letter ? '' : 'hidden' }}">
                                    </div>
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-upload"></i> Upload Berkas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endsection

@push('custom-scripts')
    <script>
        function previewPhoto(event, previewId) {
            const input = event.target;
            const file = input.files && input.files[0];
            const preview = document.getElementById(previewId);

            // Ganti src placeholder jika tidak ada file sebelumnya
            if (!preview.src || preview.src.endsWith('#')) {
                preview.src = 'data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs='; // Placeholder transparan
            }

            if (file && preview) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    // Menggunakan class 'hidden' untuk menyembunyikan/menampilkan
                    preview.classList.remove('hidden'); 
                    preview.style.display = 'block'; // Jaga agar tetap block
                };
                reader.readAsDataURL(file);
            } else if (preview) {
                // Sembunyikan jika file dihapus atau tidak ada
                preview.src = '#';
                preview.classList.add('hidden');
                preview.style.display = 'none';
            }
        }
        
        // Inisialisasi tampilan awal (jika Anda ingin memastikan gambar lama tetap tersembunyi jika tidak ada)
        document.addEventListener('DOMContentLoaded', () => {
             const previews = document.querySelectorAll('img[id$="-preview"]');
             previews.forEach(preview => {
                 // Sembunyikan gambar yang src-nya '#' (placeholder)
                 if (preview.getAttribute('src') === '#') {
                     preview.classList.add('hidden');
                 }
             });
        });
    </script>
@endpush