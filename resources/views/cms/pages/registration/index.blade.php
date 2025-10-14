@extends('cms.layouts.main', ['title' => 'Calon Peserta'])

@section('content')
    <!-- [ Breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="mb-0 font-medium">Data Calon Peserta</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Calon Peserta</li>
            </ul>
        </div>
    </div>
    <!-- [ Breadcrumb ] end -->

    <!-- [ Main Content ] start -->
    <div class="col-span-12">
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h5>Daftar Calon Peserta Didik Baru</h5>
                @hasrole('kepalasekolah')
                    <a href="#!" class="btn btn-primary flex align-items-center gap-2">
                        <i data-feather="download-cloud"></i> Unduh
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
                        @if ($datas->count() < 1)
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Belum ada data peserta.
                                </td>
                            </tr>
                        @else
                            @foreach ($datas as $d)
                                <tr class="unread">
                                    <td></td>
                                    <td>{{ $d->registration_number }}</td>
                                    <td>{{ $d->user->name }}</td>
                                    <td>{{ $d->user->profile->program == 'a' ? 'Paket A' : ($d->user->profile->program == 'b' ? 'Paket B' : 'Paket C') }}
                                    </td>
                                    <td>
                                        @if ($d->status == 'pending')
                                            <i class="feather icon-clock text-warning-500 text-[30px]"></i>
                                        @else
                                            <i class="feather icon-x-circle text-danger-500 text-[30px]"></i>
                                        @endif
                                    </td>
                                    <td>
                                        <img class="rounded-full max-w-10" style="width: 40px"
                                            src="{{ $d->user->profile->photo ? route('getImage', ['path' => 'profile', 'imageName' => $d->user->profile->photo]) : asset('asset/cms/images/user/avatar-2.jpg') }}"
                                            alt="activity-user">
                                    </td>
                                    <td>
                                        <a href="{{ route('registration.show', $d->id) }}" class="btn btn-sm btn-info"><i
                                                data-feather="eye"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div> <!-- card-body -->
        </div> <!-- pcoded-content -->
    </div> <!-- pc-container -->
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
            order: [
                [1, 'asc']
            ],
            columnDefs: [{
                orderable: false,
                targets: 0
            }],
            "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                $('td:eq(0)', nRow).html(iDisplayIndexFull + 1);
            }
        });
    </script>
@endpush
