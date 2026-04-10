@extends('layouts.app')
@section('title', 'File Upload')
@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="text-center mb-4">
            <div class="page-header-badge">Upload</div>
            <h2 class="fw-bold mb-1">File Upload</h2>
            <p class="text-muted small">Upload a file with validation</p>
        </div>
        <div class="card p-4">
            <form action="{{ route('upload.file') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Your name">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="your@email.com">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">Upload File</label>
                    <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp">
                    <div class="form-text mt-1">JPG · PNG · WebP &nbsp;·&nbsp; Max 2MB</div>
                    @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Upload File</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection