@extends('layouts.app')
@section('title', 'All Users')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="page-header-badge">User Management</div>
        <h2 class="fw-semibold mb-0">All Users</h2>
        <p class="text-muted small mb-0">Manage registered users</p>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary px-4">+ Add User</a>
</div>
 
@if($users->isEmpty())
    <div class="card p-5 text-center">
        <div style="font-size:2.5rem;margin-bottom:12px;opacity:0.3;">👤</div>
        <h5 style="color:var(--accent);">No users found.</h5>
        <p style="color:var(--text-muted);">Start by adding a new user.</p>
        <a href="{{ route('users.create') }}" class="btn btn-primary mx-auto" style="width:fit-content">Add First User</a>
    </div>
@else
    <div class="card">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Age</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td class="ps-4" style="color:var(--accent);font-family:'JetBrains Mono',monospace;font-size:0.8rem;">{{ $user->id }}</td>
                        <td>
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}" width="38" height="38" class="rounded-circle" style="object-fit:cover;border:2px solid var(--border-hover);">
                            @else
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-600" style="width:38px;height:38px;background:var(--accent-dim);border:1px solid rgba(245,158,11,0.25);color:var(--accent);font-size:14px;font-weight:700;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td style="font-weight:600;color:var(--text-primary);">{{ $user->name }}</td>
                        <td style="color:var(--text-muted);font-size:0.85rem;">{{ $user->email }}</td>
                        <td style="color:var(--text-muted);font-family:'JetBrains Mono',monospace;font-size:0.82rem;">{{ $user->age ?? '—' }}</td>
                        <td style="color:var(--text-dim);font-size:0.8rem;font-family:'JetBrains Mono',monospace;">{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
@endif
@endsection