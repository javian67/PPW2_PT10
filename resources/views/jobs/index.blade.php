@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Daftar Lowongan</h2>
    <a href="{{ route('jobs.create') }}" class="btn btn-success mb-3">Tambah Lowongan</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach($jobs as $job)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        @if($job->logo)
                        <img src="{{ asset('storage/' . $job->logo) }}" width="60" height="60" class="me-3 rounded">
                        @else
                        <div class="me-3" style="width: 60px; height: 60px; background-color: #e9ecef; border-radius: 50%;"></div>
                        @endif
                        <div>
                            <h5 class="card-title mb-0">{{ $job->title }}</h5>
                            <p class="card-subtitle text-muted">{{ $job->company }}</p>
                        </div>
                    </div>
                    
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item">
                            <i class="fas fa-map-marker-alt me-2"></i> Lokasi: {{ $job->location }}
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-money-bill-alt me-2"></i> Gaji: Rp. {{ number_format($job->salary, 0, ',', '.') }}
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-clock me-2"></i> Tipe: 
                            <span class="badge {{ $job->job_type == 'Full-time' ? 'bg-primary' : 'bg-info' }}">{{ $job->job_type }}</span>
                        </li>
                    </ul>

                    <p class="card-text text-truncate">{{ $job->description }}</p>
                    
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    
                    <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" style="display:inline;">
                        @csrf 
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus lowongan {{ $job->title }}?')">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection