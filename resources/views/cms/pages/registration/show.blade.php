@extends('cms.layouts.main', ['title' => 'Detail Peserta'])

@section('content')
<div class="pc-container">
  <div class="pcoded-content">
    <div class="page-header">
      <h5>Detail Peserta: {{ $participant->name }}</h5>
    </div>

    <p><strong>Program:</strong> {{ $participant->program }}</p>
    <p><strong>Status:</strong> {{ ucfirst($participant->status) }}</p>

    <h6>Berkas Diupload:</h6>
    @if($participant->files->count() > 0)
      <ul>
        @foreach($participant->files as $file)
          <li><a href="{{ asset($file->file_path) }}" target="_blank">{{ $file->file_name }}</a></li>
        @endforeach
      </ul>
    @else
      <p><em>Belum ada berkas diupload.</em></p>
    @endif

    <form action="{{ route('registration.updateStatus', $participant->id) }}" method="POST">
      @csrf
      <div class="mt-3">
        <label>Status Verifikasi:</label>
        <select name="status" class="form-select" required>
          <option value="pending" {{ $participant->status == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="accepted" {{ $participant->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
          <option value="rejected" {{ $participant->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
    </form>
  </div>
</div>
@endsection
