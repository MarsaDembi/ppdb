<div class="col-span-12 xl:col-span-4 md:col-span-4">
    <div class="form-group mb-3 text-center">
        <label class="form-label font-semibold">Kartu Keluarga</label>
        <img src="{{ $data->user->file->family_card ? route('getImage', ['path' => 'file', 'imageName' => $data->user->file->family_card]) : asset('asset/images/logo-pkbm.png') }}"
            alt="family-image" class="img-fluid rounded-start mx-auto" style="width: 200px; height: 200px;">
    </div>
</div>
<div class="col-span-12 xl:col-span-4 md:col-span-4">
    <div class="form-group mb-3 text-center">
        <label class="form-label font-semibold">Akta Kelahiran</label>
        <img src="{{ $data->user->file->birth_certificate ? route('getImage', ['path' => 'file', 'imageName' => $data->user->file->birth_certificate]) : asset('asset/images/logo-pkbm.png') }}"
            alt="birth-image" class="img-fluid rounded-start mx-auto" style="width: 200px; height: 200px;">
    </div>
</div>
<div class="col-span-12 xl:col-span-4 md:col-span-4">
    <div class="form-group mb-3 text-center">
        <label class="form-label font-semibold">Ijazah / SKL</label>
        <img src="{{ $data->user->file->school_certificate ? route('getImage', ['path' => 'file', 'imageName' => $data->user->file->school_certificate]) : asset('asset/images/logo-pkbm.png') }}"
            alt="school-image" class="img-fluid rounded-start mx-auto" style="width: 200px; height: 200px;">
    </div>
</div>
<div class="col-span-12 xl:col-span-4 md:col-span-4">
    <div class="form-group mb-3 text-center">
        <label class="form-label font-semibold">Bukti Pembayaran</label>
        <img src="{{ $data->user->file->proof_payment ? route('getImage', ['path' => 'file', 'imageName' => $data->user->file->proof_payment]) : asset('asset/images/logo-pkbm.png') }}"
            alt="payment-image" class="img-fluid rounded-start mx-auto" style="width: 200px; height: 200px;">
    </div>
</div>
@if ($data->user->profile->is_transfer)
    <div class="col-span-12 xl:col-span-4 md:col-span-4">
        <div class="form-group mb-3 text-center">
            <label class="form-label font-semibold">Surat Pindah</label>
            <img src="{{ $data->user->file->transfer_letter ? route('getImage', ['path' => 'file', 'imageName' => $data->user->file->transfer_letter]) : asset('asset/images/logo-pkbm.png') }}"
                alt="transfer-image" class="img-fluid rounded-start mx-auto" style="width: 200px; height: 200px;">
        </div>
    </div>
@endif
