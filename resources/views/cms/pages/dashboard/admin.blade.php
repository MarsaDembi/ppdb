<!-- [ Persentase Pendaftaran ] start -->
<div class="grid grid-cols-12 gap-x-6">

    <!-- Paket A -->
    <div class="col-span-12 xl:col-span-4 md:col-span-6">
        <div class="card">
            <div class="card-header !pb-0 !border-b-0">
                <h5>Paket A (Setara SD)</h5>
            </div>
            <div class="card-body">
                <div class="flex items-center justify-between gap-3 flex-wrap">
                    <h3 class="font-light flex items-center mb-0">
                        <i class="feather icon-users text-danger-500 text-[30px] mr-1.5"></i>
                        {{ $recap['paketA'] }} Pendaftar
                    </h3>
                    <p class="mb-0 text-danger-600 font-semibold">{{ $recap['paketAPercentage'] }}%</p>
                </div>
                <div class="w-full bg-theme-bodybg rounded-lg h-1.5 mt-6 dark:bg-themedark-bodybg">
                    <div class="bg-red-500 h-full rounded-lg transition-all duration-700 ease-in-out" role="progressbar"
                        style="width: {{ $recap['paketAPercentage'] }}%"></div>
                </div>
                {{-- <p class="text-sm text-muted mt-2">Sebagian besar sudah melengkapi berkas pendaftaran.</p> --}}
            </div>
        </div>
    </div>

    <!-- Paket B -->
    <div class="col-span-12 xl:col-span-4 md:col-span-6">
        <div class="card">
            <div class="card-header !pb-0 !border-b-0">
                <h5>Paket B (Setara SMP)</h5>
            </div>
            <div class="card-body">
                <div class="flex items-center justify-between gap-3 flex-wrap">
                    <h3 class="font-light flex items-center mb-0">
                        <i class="feather icon-users text-primary-500 text-[30px] mr-1.5"></i>
                        {{ $recap['paketB'] }} Pendaftar
                    </h3>
                    <p class="mb-0 text-primary-600 font-semibold">{{ $recap['paketBPercentage'] }}%</p>
                </div>
                <div class="w-full bg-theme-bodybg rounded-lg h-1.5 mt-6 dark:bg-themedark-bodybg">
                    <div class="bg-blue-500 h-full rounded-lg transition-all duration-700 ease-in-out"
                        role="progressbar" style="width: {{ $recap['paketBPercentage'] }}%"></div>
                </div>
                {{-- <p class="text-sm text-muted mt-2">Sebagian peserta masih dalam proses verifikasi berkas.</p> --}}
            </div>
        </div>
    </div>

    <!-- Paket C -->
    <div class="col-span-12 xl:col-span-4">
        <div class="card">
            <div class="card-header !pb-0 !border-b-0">
                <h5>Paket C (Setara SMA)</h5>
            </div>
            <div class="card-body">
                <div class="flex items-center justify-between gap-3 flex-wrap">
                    <h3 class="font-light flex items-center mb-0">
                        <i class="feather icon-users text-secondary-500 text-[30px] mr-1.5"></i>
                        {{ $recap['paketC'] }} Pendaftar
                    </h3>
                    <p class="mb-0 text-secondary-600 font-semibold">{{ $recap['paketCPercentage'] }}%</p>
                </div>
                <div class="w-full bg-theme-bodybg rounded-lg h-1.5 mt-6 dark:bg-themedark-bodybg">
                    <div class="bg-green-500 h-full rounded-lg transition-all duration-700 ease-in-out"
                        role="progressbar" style="width: {{ $recap['paketCPercentage'] }}%"></div>
                </div>
                {{-- <p class="text-sm text-muted mt-2">Mayoritas peserta telah diterima dan siap mengikuti pembelajaran.</p> --}}
            </div>
        </div>
    </div>


    <!-- [ Persentase Pendaftaran ] end -->

    <div class="col-span-12">
        <div class="card table-card">
            <div class="card-header">
                <h5>Pendaftar Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Program</th>
                                <th>No Registrasi</th>
                                <th>Waktu Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($registrations->count() < 1)
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada pendaftar</td>
                                </tr>
                            @else
                                @foreach ($registrations as $registration)
                                    <tr class="unread">
                                        <td>
                                            <img class="rounded-full max-w-10" style="width: 40px"
                                                src="{{ $registration->user?->profile?->photo ? route('getImage', ['path' => 'profile', 'imageName' => $registration->user->profile->photo]) : asset('asset/cms/images/user/avatar-2.jpg') }}"
                                                alt="activity-user">
                                        </td>
                                        <td>
                                            <h6>{{ $registration->user?->name ?? '-' }}</h6>
                                        </td>
                                        <td>
                                            <h6>{{ $registration->user?->profile?->program == 'a' ? 'Paket A' : ($registration->user?->profile?->program == 'b' ? 'Paket B' : 'Paket C') }}
                                            </h6>
                                        </td>
                                        <td>
                                            <h6 class="text-muted">
                                                {{ $registration->registration_number }}
                                            </h6>
                                        </td>
                                        <td>
                                            <h6 class="text-muted">
                                                {{ $registration->created_at->format('d M H:i') }}
                                            </h6>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
