@extends('cms.layouts.main', ['title' => 'Detail Calon Peserta'])

@section('content')
    <!-- [ Breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="mb-0 font-medium">Detail Calon Peserta</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('registration.index') }}">Calon Peserta</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ul>
        </div>
    </div>
    <!-- [ Breadcrumb ] end -->

    <!-- [ Main Content ] start -->
    <div class="col-span-12">
        <div class="card">
            <form action="{{ route('registration.update', $data->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-header flex items-center justify-between">
                    <h5>Detail Calon Peserta Didik Baru ({{ $data->user->name }})</h5>
                    <div class="flex items-center justify-between gap-2">
                        <a href="{{ route('registration.index') }}"
                            class="btn btn-sm btn-secondary d-flex align-items-center gap-2">
                            <i data-feather="arrow-left"></i>
                        </a>
                        @hasrole('admin')
                            <button type="submit" class="btn btn-sm btn-primary d-flex align-items-center gap-2">
                                <i data-feather="save"></i>
                            </button>
                        @endhasrole
                    </div>
                </div>

                <div class="card-body">
                    <div class="grid grid-cols-12 gap-2">
                        @include('cms.pages.registration.partial.profile')
                    </div>
                    <div class="grid grid-cols-12 gap-2 mt-3">
                        @include('cms.pages.registration.partial.file')
                    </div>
                </div> <!-- card-body -->
            </form>
        </div> <!-- pcoded-content -->
    </div> <!-- pc-container -->
    <!-- [ Main Content ] end -->
@endsection
