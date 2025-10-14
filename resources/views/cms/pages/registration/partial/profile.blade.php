<div class="col-span-12 xl:col-span-4 md:col-span-4">
    <img src="{{ $data->user->profile->photo ? route('getImage', ['path' => 'profile', 'imageName' => $data->user->profile->photo]) : asset('asset/cms/images/user/avatar-2.jpg') }}"
        alt="user-image" class="img-fluid rounded-start mx-auto">
</div>
<div class="col-span-12 xl:col-span-8 md:col-span-8">
    <div class="grid grid-cols-12 gap-2">
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">No Registrasi</label>
                <input type="text" class="form-control" value="{{ $data->registration_number }}" readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold" for="status">Status</label>
                @hasrole('admin')
                    <select name="status" id="status" class="form-select">
                        <option value="" selected disabled>Pilih Status Pendaftaran</option>
                        <option value="pending" {{ $data->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="rejected" {{ $data->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        <option value="accepted" {{ $data->status == 'accepted' ? 'selected' : '' }}>Diterima</option>
                    </select>
                @endhasrole
                @hasrole('kepalasekolah')
                    <input type="text" class="form-control"
                        value="{{ $data->status == 'pending' ? 'Pending' : ($data->status == 'rejected' ? 'Ditolak' : 'Diterima') }}"
                        readonly>
                @endhasrole
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">Program</label>
                <input type="text" class="form-control"
                    value="{{ $data->user->profile->program == 'a' ? 'Paket A' : ($data->user->profile->program == 'b' ? 'Paket B' : 'Paket C') }}"
                    readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">Pindahan</label>
                <input type="text" class="form-control"
                    value="{{ $data->user->profile->is_transfer ? 'Ya' : 'Tidak' }}" readonly>
            </div>
        </div>
        <div class="col-span-12 grid grid-cols-12 gap-3" id="transfer"
            style="{{ $data->user->profile->is_transfer ? '' : 'display: none;' }}">
            <div class="col-span-12 xl:col-span-6 md:col-span-6">
                <div class="form-group mb-3">
                    <label class="form-label font-semibold">Sekolah Sebelumnya</label>
                    <input type="text" class="form-control"
                        value="{{ $data->user->profile->previous_school ?? 'Belum diisi' }}" readonly>
                </div>
            </div>
            <div class="col-span-12 xl:col-span-6 md:col-span-6">
                <div class="form-group mb-3">
                    <label class="form-label font-semibold">Kelas</label>
                    <input type="text" class="form-control"
                        value="{{ $data->user->profile->class ?? 'Belum diisi' }}" readonly>
                </div>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">Nama Lengkap</label>
                <input type="text" class="form-control" value="{{ $data->user->name }}" readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">NISN</label>
                <input type="text" class="form-control" value="{{ $data->user->profile->nisn ?? 'Belum diisi' }}"
                    readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">NIK</label>
                <input type="text" class="form-control" value="{{ $data->user->profile->nik ?? 'Belum diisi' }}"
                    readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">Jenis Kelamin</label>
                <input type="text" class="form-control"
                    value="{{ $data->user->profile->gender == 'male' ? 'Laki-laki' : ($data->user->profile->gender == 'female' ? 'Perempuan' : 'Belum diisi') }}"
                    readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">Tempat Lahir</label>
                <input type="text" class="form-control"
                    value="{{ $data->user->profile->birth_place ?? 'Belum diisi' }}" readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">Tanggal Lahir</label>
                <input type="text" class="form-control"
                    value="{{ $data->user->profile->birth_date ?? 'Belum diisi' }}" readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">Nama Ayah</label>
                <input type="text" class="form-control"
                    value="{{ $data->user->profile->father_name ?? 'Belum diisi' }}" readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">Nama Ibu</label>
                <input type="text" class="form-control"
                    value="{{ $data->user->profile->mother_name ?? 'Belum diisi' }}" readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">No. Telepon</label>
                <input type="text" class="form-control"
                    value="{{ $data->user->profile->phone ?? 'Belum diisi' }}" readonly>
            </div>
        </div>
        <div class="col-span-12 xl:col-span-6 md:col-span-6">
            <div class="form-group mb-3">
                <label class="form-label font-semibold">Alamat</label>
                <textarea name="address" id="address" class="form-control" readonly rows="5">{{ $data->user->profile->address ?? 'Belum diisi' }}</textarea>
            </div>
        </div>
    </div>
</div>
