@extends('cms.layouts.main', ['title' => 'Peserta'])

@section('content')
    <!-- [ Breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="mb-0 font-medium">Data Peserta</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Peserta</li>
            </ul>
        </div>
    </div>
    <!-- [ Breadcrumb ] end -->

    <!-- [ Main Content ] start -->
    <div class="col-span-12">
        <div class="card">
            <div class="card-header">
                <div class="card-header flex items-center justify-between">
                    <h5>Daftar Peserta Didik Baru</h5>
                    @hasrole('kepalasekolah')
                        <a href="#!" class="btn btn-primary d-flex align-items-center gap-2">
                            <i data-feather="download-cloud"></i> Unduh
                        </a>
                    @endhasrole
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Program</th>
                                <th>Status</th>
                                <th>Berkas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($participants as $p)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->program }}</td>
                                    <td class="text-center">
                                        <span class="badge 
                                            @if ($p->status == 'pending') bg-warning 
                                            @elseif ($p->status == 'accepted') bg-success 
                                            @else bg-danger @endif">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($p->files->count() > 0)
                                            <ul class="mb-0">
                                                @foreach ($p->files as $f)
                                                
                                                    <li>
                                                        <a href="{{ asset($f->file_path) }}" target="_blank">
                                                            {{ $f->file_name }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <em>Tidak ada berkas</em>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('registration.show', $p->id) }}" 
                                           class="btn btn-sm btn-info">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Belum ada data peserta.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div> <!-- card-body -->
            </div> <!-- card -->
        </div> <!-- pcoded-content -->
    </div> <!-- pc-container -->
    <!-- [ Main Content ] end -->
@endsection
