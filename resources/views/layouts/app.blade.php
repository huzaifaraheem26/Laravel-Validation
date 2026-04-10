<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Validation')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base:      #0b0f1a;
            --bg-surface:   #111827;
            --bg-raised:    #1a2236;
            --border:       #1e2d47;
            --border-hover: #2e4470;
            --accent:       #f59e0b;
            --accent-hover: #fbbf24;
            --accent-dim:   rgba(245,158,11,0.12);
            --accent-glow:  rgba(245,158,11,0.25);
            --text-primary: #f0f4ff;
            --text-muted:   #6b7fa8;
            --text-dim:     #3d5080;
            --danger:       #f87171;
            --danger-dim:   rgba(248,113,113,0.12);
            --success:      #34d399;
            --success-dim:  rgba(52,211,153,0.10);
        }
 
        * { font-family: 'Sora', sans-serif; box-sizing: border-box; }
        body { background: var(--bg-base); color: var(--text-primary); min-height: 100vh; }
 
        /* Subtle grid background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(245,158,11,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(245,158,11,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }
 
        .container { position: relative; z-index: 1; }
 
        /* ── Navbar ── */
        .navbar {
            background: rgba(17, 24, 39, 0.85) !important;
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 14px 0;
        }
        .navbar-brand {
            color: var(--text-primary) !important;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .navbar-brand .brand-dot {
            width: 8px; height: 8px;
            background: var(--accent);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--accent);
            display: inline-block;
        }
        .nav-link {
            color: var(--text-muted) !important;
            font-size: 0.83rem;
            font-weight: 500;
            padding: 6px 14px !important;
            border-radius: 20px;
            transition: all 0.2s;
            border: 1px solid transparent;
        }
        .nav-link:hover {
            color: var(--accent) !important;
            border-color: var(--border-hover);
            background: var(--accent-dim);
        }
 
        
        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            color: var(--text-primary);
            box-shadow: 0 4px 32px rgba(0,0,0,0.4);
        }
 
        .form-label {
            color: var(--text-muted);
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 6px;
        }
        .form-control {
            background: var(--bg-raised);
            border: 1px solid var(--border);
            color: var(--text-primary);
            border-radius: 10px;
            padding: 11px 14px;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            background: var(--bg-raised);
            border-color: var(--accent);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px var(--accent-glow);
            outline: none;
        }
        .form-control::placeholder { color: var(--text-dim); }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback { color: var(--danger); font-size: 0.78rem; margin-top: 5px; }
        .form-text { color: var(--text-dim); font-size: 0.75rem; font-family: 'JetBrains Mono', monospace; }
 
        input[type="file"].form-control { padding: 9px 14px; cursor: pointer; }
        input[type="number"].form-control { font-family: 'JetBrains Mono', monospace; }
 
        
        .btn-primary {
            background: var(--accent);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 12px 28px;
            color: #0b0f1a;
            transition: all 0.2s;
            letter-spacing: 0.2px;
        }
        .btn-primary:hover {
            background: var(--accent-hover);
            color: #0b0f1a;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px var(--accent-glow);
        }
        .btn-lg { padding: 13px 28px; font-size: 0.95rem; }
 
        .btn-outline-primary {
            border: 1px solid var(--accent);
            color: var(--accent);
            border-radius: 10px;
            background: transparent;
            font-weight: 500;
            font-size: 0.83rem;
            padding: 6px 16px;
            transition: all 0.2s;
        }
        .btn-outline-primary:hover {
            background: var(--accent);
            color: #0b0f1a;
            border-color: var(--accent);
        }
        .btn-outline-danger {
            border: 1px solid #dc2626;
            color: var(--danger);
            border-radius: 10px;
            background: transparent;
            font-size: 0.83rem;
            padding: 6px 16px;
            transition: all 0.2s;
        }
        .btn-outline-danger:hover { background: #dc2626; color: #fff; border-color: #dc2626; }
        .btn-outline-secondary {
            border: 1px solid var(--border);
            color: var(--text-muted);
            border-radius: 10px;
            background: transparent;
            transition: all 0.2s;
        }
        .btn-outline-secondary:hover { background: var(--bg-raised); color: var(--text-primary); border-color: var(--border-hover); }
 
        /* ── Alerts ── */
        .alert-success {
            background: var(--success-dim);
            border: 1px solid rgba(52,211,153,0.25);
            color: var(--success);
            border-radius: 12px;
            font-size: 0.88rem;
        }
        .alert-danger {
            background: var(--danger-dim);
            border: 1px solid rgba(248,113,113,0.2);
            color: var(--danger);
            border-radius: 12px;
            font-size: 0.88rem;
        }
        .alert-danger strong { color: #fca5a5; }
        .btn-close { filter: invert(1) opacity(0.6); }

        /* ===== TABLE DARK FIX ===== */

.table {
    background: transparent;
    color: var(--text-primary);
}

/* HEADER */
.table thead,
.table thead tr,
.table thead th {
    background: var(--bg-surface) !important;
    color: var(--text-muted) !important;
    border-bottom: 1px solid var(--border);
}

/* ROWS */
.table tbody tr {
    background: var(--bg-surface) !important;
    border-bottom: 1px solid var(--border);
    transition: 0.2s;
}

/* HOVER */
.table tbody tr:hover {
    background: var(--bg-raised) !important;
}

/* CELLS */
.table td {
    background: transparent !important;
    color: var(--text-primary);
    border: none;
}


.table td:nth-child(3) {
    color: var(--text-muted) !important;
}

/* STRIPED REMOVE WHITE */
.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: var(--bg-surface) !important;
}

/* Vertical center align */
.table td, 
.table th {
    vertical-align: middle !important;
}

/* Image center */
.table td img {
    display: block;
    margin: auto;
}

/* Optional: center specific columns */
.table td,
.table th {
    text-align: center;
}
 
        /* ── Page Titles ── */
        h2, h3 { color: var(--text-primary); font-weight: 700; }
        h2 { font-size: 1.5rem; }
        p.text-muted { color: var(--text-muted) !important; font-size: 0.85rem; }
 
        /* ── Pagination ── */
        .pagination .page-link {
            background: var(--bg-surface);
            border-color: var(--border);
            color: var(--text-muted);
            font-size: 0.83rem;
        }
        .pagination .page-item.active .page-link {
            background: var(--accent);
            border-color: var(--accent);
            color: #0b0f1a;
            font-weight: 600;
        }
 
        /* ── Page header section ── */
        .page-header-badge {
            display: inline-block;
            background: var(--accent-dim);
            border: 1px solid rgba(245,158,11,0.2);
            color: var(--accent);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
 
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('users.index') }}">
            <span class="brand-dot"></span> Laravel Validation
        </a>
        <div class="navbar-nav ms-auto d-flex flex-row gap-2">
            <a class="nav-link" href="{{ route('users.create') }}">+ Add User</a>
            <a class="nav-link" href="{{ route('users.index') }}">All Users</a>
            <a class="nav-link" href="{{ route('upload.form') }}">File Upload</a>
        </div>
    </div>
</nav>
 
<div class="container mt-4">
 
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✓ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
 
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
 
    @yield('content')
</div>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>