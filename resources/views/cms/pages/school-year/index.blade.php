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
                <li class="breadcrumb-item" aria-current="page">Tahun Ajaran</li>
            </ul>
        </div>
    </div>
    <!-- [ breadcrumb ] end -->

    <!-- [ Main Content ] start -->

    <!-- [ Persentase Pendaftaran ] start -->
    <div class="grid grid-cols-12 gap-x-6">
        <div class="col-span-12">
            <div class="card table-card">
                <div class="card-header flex items-center justify-between">
                    <h5>Daftar Tahun Ajaran</h5>
                    <a href="{{ route('school-year.create') }}" class="btn btn-primary">Tambah</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tahun Ajaran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr class="unread">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->year }}</td>
                                        <td>
                                            @if ($item->is_active)
                                                <span class="badge bg-theme-bg-1 text-white text-[12px]">Aktif</span>
                                            @else
                                                <span class="badge bg-theme-bg-2 text-white text-[12px]">Non Aktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('school-year.edit', $item->id) }}"
                                                class="badge bg-theme-bg-1 text-white text-[12px]">
                                                <i data-feather="edit"></i>
                                            </a>
                                            <form id="destroy-form-{{ $item->id }}"
                                                action="{{ route('school-year.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                    class="badge bg-theme-bg-2 text-white text-[12px] destroy-btn"
                                                    data-id="{{ $item->id }}">
                                                    <i data-feather="trash-2"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->
@endsection

@push('custom-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.destroy-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const id = this.getAttribute('data-id');
                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        text: 'Apakah Anda yakin ingin menghapus tahun ajaran ini?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, hapus',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('destroy-form-' + id).submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush
