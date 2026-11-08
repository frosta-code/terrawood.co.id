<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin CMS') — Terrawood.co.id</title>
    <link href="{{ asset('uploads/branding/terrawood-icon.png') }}" rel="icon" type="image/png">
    <link href="{{ asset('uploads/branding/terrawood-icon.png') }}" rel="shortcut icon" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <style>
        :root {
            --bg: #f6f5f2;
            --surface: #ffffff;
            --sidebar: #161615;
            --sidebar-text: #a8a6a1;
            --sidebar-active: #ffffff;
            --primary: #161615;
            --accent: #8b6f47;
            --border: #e5e3dc;
            --text: #1c1b19;
            --muted: #6e6c67;
            --success: #166534;
            --success-bg: #dcfce7;
            --danger: #991b1b;
            --danger-bg: #fee2e2;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
            font-size: 14px;
            line-height: 1.5;
        }
        .sidebar {
            width: 260px;
            background: var(--sidebar);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 50;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: -0.02em;
        }
        .sidebar-nav { padding: 1rem 0.75rem; flex: 1; }
        .nav-group-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #66645e;
            padding: 0.75rem 0.75rem 0.35rem;
            font-weight: 600;
        }
        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.65rem 0.85rem;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 2px;
            font-weight: 500;
            transition: all 0.15s;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(255,255,255,0.1);
            color: var(--sidebar-active);
        }
        .main-content {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }
        .page-container { padding: 2rem; max-width: 1280px; width: 100%; }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 1rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--border);
        }
        .card-title { font-size: 1rem; font-weight: 600; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
        @media (max-width: 900px) {
            .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; }
            .sidebar { position: static; width: 100%; }
            body { flex-direction: column; }
            .main-content { margin-left: 0; }
        }
        .form-group { margin-bottom: 1rem; }
        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.35rem;
            color: var(--text);
            font-size: 13px;
        }
        .form-hint { font-size: 12px; color: var(--muted); margin-top: 0.25rem; }
        .form-control {
            width: 100%;
            padding: 0.6rem 0.85rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: #fff;
            color: var(--text);
        }
        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(139,111,71,0.12);
        }
        textarea.form-control { min-height: 90px; resize: vertical; }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 1.1rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 13px;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none;
            transition: all 0.15s;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: #2d2c29; }
        .btn-secondary { background: #fff; color: var(--text); border-color: var(--border); }
        .btn-secondary:hover { background: var(--bg); }
        .btn-danger { background: var(--danger-bg); color: var(--danger); }
        .btn-sm { padding: 0.35rem 0.7rem; font-size: 12px; }
        .badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-success { background: var(--success-bg); color: var(--success); }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-dark { background: #e5e3dc; color: #1c1b19; }
        .alert {
            padding: 0.9rem 1.2rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        .alert-success { background: var(--success-bg); color: var(--success); border: 1px solid #bbf7d0; }
        .alert-danger { background: var(--danger-bg); color: var(--danger); border: 1px solid #fecaca; }

        /* Toggle Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #d1d5db;
            transition: .2s;
            border-radius: 24px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 18px; width: 18px;
            left: 3px; bottom: 3px;
            background-color: white;
            transition: .2s;
            border-radius: 50%;
        }
        input:checked + .slider { background-color: #16a34a; }
        input:checked + .slider:before { transform: translateX(20px); }

        table { width: 100%; border-collapse: collapse; }
        th, td {
            text-align: left;
            padding: 0.75rem 0.85rem;
            border-bottom: 1px solid var(--border);
            font-size: 13.5px;
        }
        th { font-weight: 600; color: var(--muted); font-size: 12px; text-transform: uppercase; background: #faf9f6; }
        .img-preview {
            height: 64px;
            width: 96px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: #eae8e1;
        }
        .drag-handle {
            cursor: grab;
            color: var(--muted);
            font-size: 18px;
            padding: 0 0.5rem;
            user-select: none;
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span>TERRAWOOD CMS</span>
            <span class="badge badge-success" style="font-size:10px;">HEADLESS</span>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-group-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span>Dashboard</span>
            </a>

            <div class="nav-group-label">Halaman & Konten Dinamis</div>
            <a href="{{ route('admin.home') }}" class="nav-item {{ request()->routeIs('admin.home*') ? 'active' : '' }}">
                <span>1. Home Page Builder</span>
            </a>
            <a href="{{ route('admin.products') }}" class="nav-item {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                <span>2. Our Product (Master)</span>
            </a>
            <a href="{{ route('admin.faqs') }}" class="nav-item {{ request()->routeIs('admin.faqs*') ? 'active' : '' }}">
                <span>3. FAQ (Drag & Drop)</span>
            </a>
            <a href="{{ route('admin.about') }}" class="nav-item {{ request()->routeIs('admin.about*') ? 'active' : '' }}">
                <span>4. About Us Builder</span>
            </a>
            <a href="{{ route('admin.messages') }}" class="nav-item {{ request()->routeIs('admin.messages*') ? 'active' : '' }}">
                <span>5. Contact Us & Inbox</span>
                @php $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count(); @endphp
                @if($unreadCount > 0)
                    <span class="badge badge-warning">{{ $unreadCount }}</span>
                @endif
            </a>

            <div class="nav-group-label">Konfigurasi Global & SEO</div>
            <a href="{{ route('admin.settings') }}" class="nav-item {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <span>Navbar, Footer & Global</span>
            </a>
            <a href="{{ route('admin.seo') }}" class="nav-item {{ request()->routeIs('admin.seo*') ? 'active' : '' }}">
                <span>SEO & URL Slug Manager</span>
            </a>
        </nav>
        <div style="padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,0.08);">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-secondary" style="width:100%; justify-content:center; background:rgba(255,255,255,0.06); color:#fff; border:none;">
                    Logout ({{ auth()->user()->name ?? 'Admin' }})
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <header class="topbar">
            <div>
                <h1 style="font-size: 1.15rem; font-weight: 700;">@yield('header', 'Dashboard CMS')</h1>
            </div>
            <div style="display:flex; align-items:center; gap:0.75rem;">
                <span class="badge badge-success">Auto-WebP Active</span>
                <a href="{{ url('/') }}" target="_blank" class="btn btn-secondary">
                    Lihat Website Publik &rarr;
                </a>
            </div>
        </header>

        <div class="page-container">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin-left:1.2rem;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
