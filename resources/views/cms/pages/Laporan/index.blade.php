@extends('cms.layouts.main', ['title' => 'Laporan Peserta'])

@section('content')
    <!-- [ Breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="mb-0 font-medium">Laporan Peserta Didik Baru</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Laporan Peserta</li>
            </ul>
        </div>
    </div>
    <!-- [ Breadcrumb ] end -->

    <!-- [ Main Content ] start -->
    <div class="col-span-12">
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h5>Laporan Daftar Peserta Didik Baru</h5>

                <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-2">
                    <label for="program" class="font-medium mr-2">Filter Program:</label>
                    {{-- submit on change so the page reloads with ?program=... --}}
                    <select name="program" id="program" onchange="this.form.submit()" class="form-select">
                        <option value="" {{ request('program') === null || request('program') == '' ? 'selected' : '' }}>
                            -- Semua Program --
                        </option>
                        <option value="a" {{ request('program') == 'a' ? 'selected' : '' }}>Paket A</option>
                        <option value="b" {{ request('program') == 'b' ? 'selected' : '' }}>Paket B</option>
                        <option value="c" {{ request('program') == 'c' ? 'selected' : '' }}>Paket C</option>
                    </select>
    </form>
                @hasrole('kepalasekolah||admin')
                  <a href="{{ route('laporan.print', ['program' => request('program')]) }}" 
   class="btn btn-secondary flex items-center gap-2" 
   target="_blank">
    <i data-feather="printer"></i> Print
</a>

                @endhasrole
            </div>

            <div class="card-body">
                <table class="table table-striped display responsive nowrap" width="100%" id="data-table">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>No Registrasi</th>
                            <th>Nama</th>
                            <th>Program</th>
                            <th>Status</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datas as $d)
                            <tr class="unread text-center">
                                <td></td>
                                <td>{{ $d->registration_number }}</td>
                                <td>{{ $d->user->name }}</td>
                                <td>
                                    @if ($d->user->profile->program == 'a')
                                        Paket A
                                    @elseif ($d->user->profile->program == 'b')
                                        Paket B
                                    @else
                                        Paket C
                                    @endif
                                </td>
                                <td>
                                    @if ($d->status == 'pending')
                                        <i class="feather icon-clock text-warning-500 text-[30px]" title="Menunggu Verifikasi"></i>
                                    @elseif ($d->status == 'rejected')
                                        <i class="feather icon-x-circle text-danger-500 text-[30px]" title="Ditolak"></i>
                                    @else
                                        <i class="feather icon-check-circle text-success-500 text-[30px]" title="Diterima"></i>
                                    @endif
                                </td>
                                <td>
                                    <img class="rounded-full max-w-10" style="width: 40px"
                                        src="{{ $d->user->profile->photo 
                                                ? route('getImage', ['path' => 'profile', 'imageName' => $d->user->profile->photo]) 
                                                : asset('asset/cms/images/user/avatar-2.jpg') }}"
                                        alt="foto peserta">
                                </td>
                                <td>
                                    <a href="{{ route('registration.show', $d->id) }}" class="btn btn-sm btn-info">
                                        <i data-feather="eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> <!-- card-body -->
        </div> <!-- card -->
    </div> <!-- col-span-12 -->
    <!-- [ Main Content ] end -->
@endsection

@push('custom-styles')
    <link href="{{ asset('asset/cms/vendor/DataTables/datatables.min.css') }}" rel="stylesheet">
@endpush

@push('custom-scripts')
    <script src="{{ asset('asset/cms/vendor/DataTables/datatables.min.js') }}"></script>
    <script>
        $('#data-table').DataTable({
            responsive: true,
            order: [[1, 'asc']],
            columnDefs: [{ orderable: false, targets: 0 }],
            language: { emptyTable: "Belum ada data peserta." },
            fnRowCallback: function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                $('td:eq(0)', nRow).html(iDisplayIndexFull + 1);
            }
        });
    </script>
@endpush
