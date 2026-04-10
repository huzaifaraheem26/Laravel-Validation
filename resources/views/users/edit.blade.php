@extends('layouts.app')
@section('title', 'Edit User')
@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-5">
        <div class="text-center mb-4">
            <div class="page-header-badge">Edit Record</div>
            <h2 class="fw-bold mb-1">Edit User</h2>
            <p class="text-muted small">Update user information</p>
        </div>
        <div class="card p-4">
            <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" class="form-control @error('age') is-invalid @enderror" value="{{ old('age', $user->age) }}" min="18" max="100">
                    @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-4">
                    <label class="form-label">
                        Profile Photo
                        <span style="color:var(--accent);font-weight:400;font-size:0.7rem;text-transform:none;letter-spacing:0;margin-left:6px;">(optional)</span>
                    </label>
                    @if($user->profile_photo)
                        <div class="mb-2 d-flex align-items-center gap-2">
                            <img src="{{ asset('storage/' . $user->profile_photo) }}" width="44" height="44" class="rounded-circle" style="object-fit:cover;border:2px solid var(--border-hover);">
                            <span style="color:var(--text-muted);font-size:0.78rem;">Current photo</span>
                        </div>
                    @endif
                    <input type="file" name="profile_photo" class="form-control @error('profile_photo') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp">
                    <div class="form-text mt-1">Leave empty to keep current photo</div>
                    @error('profile_photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Save Changes</button>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary flex-fill">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection