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
                <li class="breadcrumb-item" aria-current="page">Pengumuman</li>
            </ul>
        </div>
    </div>
    <!-- [ breadcrumb ] end -->

    <!-- [ Main Content ] start -->

    <!-- [ Persentase Pendaftaran ] start -->
    <div class="col-span-12">
        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h5>Daftar Pengumuman</h5>
                <a href="{{ route('announcement.create') }}" class="btn btn-sm btn-primary">Tambah</a>
            </div>
            <div class="card-body">
                <table class="table table-striped display responsive nowrap" width="100%" id="data-table">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Publish</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($datas as $item)
                            <tr class="unread">
                                <td></td>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->content }}</td>
                                <td>
                                    @if ($item->is_published)
                                        <span class="badge bg-theme-bg-1 text-white text-[12px]">Publish</span>
                                    @else
                                        <span class="badge bg-theme-bg-2 text-white text-[12px]">Tidak Publish</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('announcement.edit', $item->id) }}"
                                        class="badge bg-theme-bg-1 text-white text-[12px]">
                                        <i data-feather="edit"></i>
                                    </a>
                                    <form id="destroy-form-{{ $item->id }}"
                                        action="{{ route('announcement.destroy', $item->id) }}" method="POST">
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
    <!-- [ Main Content ] end -->
@endsection

@push('custom-styles')
    <link href="{{ asset('asset/cms/vendor/DataTables/datatables.min.css') }}" rel="stylesheet">
@endpush

@push('custom-scripts')
    <script src="{{ asset('asset/cms/vendor/DataTables/datatables.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.destroy-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    const id = this.getAttribute('data-id');
                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        text: 'Apakah Anda yakin ingin menghapus pengumuman ini?',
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
        $('#data-table').DataTable({
            responsive: true,
            order: [
                [1, 'asc']
            ],
            columnDefs: [{
                orderable: false,
                targets: 0
            }],
            language: {
                emptyTable: "Belum ada data peserta."
            },
            "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                $('td:eq(0)', nRow).html(iDisplayIndexFull + 1);
            }
        });
    </script>
@endpush
