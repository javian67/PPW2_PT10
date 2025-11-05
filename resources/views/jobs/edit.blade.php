@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Edit Lowongan: {{ $job->title }}</h2>

    <form action="{{ route('jobs.update', $job->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') 

        <input type="text" name="title" placeholder="Judul Lowongan" 
               class="form-control mb-2" value="{{ old('title', $job->title) }}" required>

        <textarea name="description" placeholder="Deskripsi" 
                  class="form-control mb-2" required>{{ old('description', $job->description) }}</textarea>

        <input type="text" name="location" placeholder="Lokasi" 
               class="form-control mb-2" value="{{ old('location', $job->location) }}" required>

        <input type="text" name="company" placeholder="Nama Perusahaan" 
               class="form-control mb-2" value="{{ old('company', $job->company) }}" required>

        <input type="number" name="salary" placeholder="Gaji" 
               class="form-control mb-2" value="{{ old('salary', $job->salary) }}">

        <select name="job_type" class="form-control mb-2" required>
            <option value="Full-time" {{ old('job_type', $job->job_type) == 'Full-time' ? 'selected' : '' }}>Full-time</option>
            <option value="Part-time" {{ old('job_type', $job->job_type) == 'Part-time' ? 'selected' : '' }}>Part-time</option>
        </select>
        
        @if($job->logo)
            <p>Logo saat ini:</p>
            <img src="{{ asset('storage/' . $job->logo) }}" width="100" class="mb-2">
        @endif
        <input type="file" name="logo" class="form-control mb-2">
        <small class="text-muted mb-3 d-block">Biarkan kosong jika tidak ingin mengganti logo.</small>
        
        <button type="submit" class="btn btn-warning">Update Lowongan</button>
        <a href="{{ route('jobs.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection