<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduLearn — E-Learning Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Fraunces:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #f8f7ff;
            --surface:  #ffffff;
            --surface2: #f1f0ff;
            --border:   #e4e2f7;
            --border2:  #c8c5f0;
            --text:     #1a1730;
            --muted:    #7c7a9e;
            --muted2:   #5c5a7e;
            --accent:   #6366f1;
            --accent2:  #4f46e5;
            --green:    #10b981;
            --amber:    #f59e0b;
            --red:      #ef4444;
            --rose:     #f43f5e;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Layout */
        .layout { display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 240px; background: var(--surface);
            border-right: 1px solid var(--border);
            position: fixed; top: 0; left: 0; bottom: 0;
            display: flex; flex-direction: column;
            padding: 24px 0; z-index: 100;
        }

        .sidebar-logo {
            padding: 0 24px 24px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
        }

        .logo-wrap {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none;
        }

        .logo-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--accent), #8b5cf6);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .logo-name {
            font-family: 'Fraunces', serif;
            font-size: 18px; color: var(--text);
            font-weight: 700;
        }

        /* Role badge */
        .role-badge {
            margin: 0 16px 20px;
            padding: 10px 14px;
            background: var(--surface2);
            border-radius: 10px;
            border: 1px solid var(--border);
            display: flex; align-items: center; gap: 10px;
        }

        .role-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            object-fit: cover; border: 2px solid var(--border2);
        }

        .role-info { flex: 1; min-width: 0; }
        .role-name { font-size: 13px; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .role-pill {
            display: inline-block; font-size: 10px; font-weight: 700;
            padding: 1px 7px; border-radius: 20px; margin-top: 2px;
            text-transform: uppercase; letter-spacing: 0.5px;
        }
        .pill-admin   { background: rgba(239,68,68,0.1);   color: var(--red);    }
        .pill-teacher { background: rgba(99,102,241,0.1);  color: var(--accent); }
        .pill-student { background: rgba(16,185,129,0.1);  color: var(--green);  }

        /* Nav */
        .nav-section {
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 1px; color: var(--muted);
            padding: 4px 24px 6px; margin-top: 8px;
        }

        .nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 24px; color: var(--muted);
            text-decoration: none; font-size: 13px; font-weight: 500;
            transition: all 0.15s; border-right: 2px solid transparent;
            position: relative;
        }
        .nav-item:hover { color: var(--text); background: var(--surface2); }
        .nav-item.active {
            color: var(--accent); background: rgba(99,102,241,0.08);
            border-right-color: var(--accent); font-weight: 600;
        }
        .nav-icon { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-footer {
            margin-top: auto; padding: 16px 16px 0;
            border-top: 1px solid var(--border);
        }

        .logout-btn {
            display: flex; align-items: center; gap: 10px;
            width: 100%; padding: 9px 12px;
            background: none; border: 1px solid var(--border);
            border-radius: 8px; cursor: pointer;
            color: var(--muted); font-size: 13px; font-weight: 500;
            font-family: inherit; text-align: left;
            transition: all 0.15s;
        }
        .logout-btn:hover { border-color: var(--red); color: var(--red); background: rgba(239,68,68,0.05); }

        /* Main */
        .main { margin-left: 240px; flex: 1; padding: 32px 36px; min-height: 100vh; }

        /* Page header */
        .page-hd {
            display: flex; justify-content: space-between; align-items: flex-start;
            margin-bottom: 28px;
        }
        .page-hd h1 {
            font-family: 'Fraunces', serif;
            font-size: 26px; font-weight: 700; color: var(--text);
        }
        .page-hd p { color: var(--muted); font-size: 13px; margin-top: 3px; }

        /* Cards */
        .card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 14px; overflow: hidden;
        }
        .card-body { padding: 24px; }
        .card-header {
            padding: 16px 24px; border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }

        /* Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 24px; }
        .stats-grid-4 { grid-template-columns: repeat(4, 1fr); }

        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 12px; padding: 18px 20px;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(99,102,241,0.1); }

        .stat-icon { font-size: 22px; margin-bottom: 10px; }
        .stat-label { font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.7px; color: var(--muted); }
        .stat-value { font-size: 28px; font-weight: 700; color: var(--text); line-height: 1.1; margin-top: 4px; font-family: 'Fraunces', serif; }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 20px; border-radius: 9px;
            font-size: 13px; font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
            border: none; cursor: pointer; text-decoration: none;
            transition: all 0.15s; white-space: nowrap;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-primary:hover { background: var(--accent2); color: #fff; transform: translateY(-1px); box-shadow: 0 4px 14px rgba(99,102,241,0.35); }
        .btn-outline { background: transparent; color: var(--muted2); border: 1.5px solid var(--border2); }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }
        .btn-ghost { background: var(--surface2); color: var(--muted2); border: 1px solid var(--border); }
        .btn-ghost:hover { color: var(--text); }
        .btn-green { background: var(--green); color: #fff; }
        .btn-green:hover { background: #059669; color: #fff; transform: translateY(-1px); }
        .btn-danger { background: rgba(239,68,68,0.08); color: var(--red); border: 1px solid rgba(239,68,68,0.2); }
        .btn-danger:hover { background: rgba(239,68,68,0.15); }
        .btn-amber { background: rgba(245,158,11,0.1); color: var(--amber); border: 1px solid rgba(245,158,11,0.2); }
        .btn-amber:hover { background: rgba(245,158,11,0.18); }
        .btn-sm { padding: 5px 12px; font-size: 12px; border-radius: 7px; }
        .btn-xs { padding: 3px 9px; font-size: 11px; border-radius: 6px; }

        /* Alerts */
        .alert-success {
            background: rgba(16,185,129,0.08); border: 1px solid rgba(16,185,129,0.25);
            color: var(--green); border-radius: 10px; padding: 12px 16px;
            margin-bottom: 20px; font-size: 13px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .alert-error {
            background: rgba(239,68,68,0.08); border: 1px solid rgba(239,68,68,0.25);
            color: var(--red); border-radius: 10px; padding: 12px 16px;
            margin-bottom: 20px; font-size: 13px;
        }
        .close-btn { background: none; border: none; cursor: pointer; font-size: 18px; opacity: 0.6; }

        /* Course cards */
        .course-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; }

        .course-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 14px; overflow: hidden;
            transition: all 0.2s;
        }
        .course-card:hover { transform: translateY(-3px); box-shadow: 0 8px 28px rgba(99,102,241,0.12); border-color: var(--border2); }

        .course-thumb {
            height: 170px; background: var(--surface2);
            overflow: hidden; position: relative;
        }
        .course-thumb img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }
        .course-card:hover .course-thumb img { transform: scale(1.05); }

        .course-body { padding: 16px; }
        .course-meta { display: flex; gap: 6px; margin-bottom: 8px; flex-wrap: wrap; }

        .tag {
            font-size: 10px; font-weight: 700; padding: 2px 8px;
            border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .tag-category { background: rgba(99,102,241,0.1); color: var(--accent); }
        .tag-beginner     { background: rgba(16,185,129,0.1); color: var(--green); }
        .tag-intermediate { background: rgba(245,158,11,0.1); color: var(--amber); }
        .tag-advanced     { background: rgba(239,68,68,0.1);  color: var(--red);   }
        .tag-draft        { background: rgba(124,122,158,0.1); color: var(--muted); }
        .tag-published    { background: rgba(16,185,129,0.1); color: var(--green); }

        .course-title {
            font-family: 'Fraunces', serif; font-size: 15px;
            font-weight: 700; color: var(--text); margin-bottom: 6px;
            line-height: 1.3;
        }
        .course-teacher { font-size: 12px; color: var(--muted); margin-bottom: 10px; }

        .course-footer {
            display: flex; justify-content: space-between; align-items: center;
            padding-top: 10px; border-top: 1px solid var(--border);
        }
        .course-price { font-family: 'Fraunces', serif; font-size: 17px; font-weight: 700; color: var(--accent); }
        .course-free  { color: var(--green); font-weight: 700; font-size: 14px; }
        .course-enroll-count { font-size: 11px; color: var(--muted); }

        .course-actions { display: flex; gap: 6px; margin-top: 12px; }

        /* Table */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            font-size: 11px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.7px; color: var(--muted);
            padding: 10px 14px; background: var(--surface2);
            border-bottom: 1px solid var(--border);
        }
        tbody tr { border-bottom: 1px solid var(--border); transition: background 0.1s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--surface2); }
        tbody td { padding: 12px 14px; vertical-align: middle; }

        /* User row */
        .user-cell { display: flex; align-items: center; gap: 10px; }
        .user-av { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border); }
        .user-name { font-weight: 600; font-size: 13px; }
        .user-email { font-size: 12px; color: var(--muted); }

        /* Filter bar */
        .filter-bar { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .fi { height: 38px; background: var(--surface); border: 1.5px solid var(--border); border-radius: 8px; padding: 0 14px; font-size: 13px; color: var(--text); font-family: inherit; outline: none; transition: border 0.15s; }
        .fi-search { flex: 1; min-width: 180px; }
        .fi::placeholder { color: var(--muted); }
        .fi:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }

        /* Form */
        .form-wrap { max-width: 680px; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px; }
        .field { margin-bottom: 18px; }
        .field > label { display: block; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.7px; color: var(--muted2); margin-bottom: 7px; }
        .field input, .field select, .field textarea { width: 100%; background: var(--surface2); border: 1.5px solid var(--border); border-radius: 9px; padding: 10px 13px; font-size: 14px; color: var(--text); font-family: inherit; outline: none; transition: all 0.15s; }
        .field input::placeholder, .field textarea::placeholder { color: var(--muted); }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); background: var(--surface); }
        .field input.err, .field select.err, .field textarea.err { border-color: var(--red); }
        .field textarea { min-height: 110px; resize: vertical; }
        .field-error { color: var(--red); font-size: 12px; margin-top: 5px; }
        .req { color: var(--rose); margin-left: 2px; }

        .section-sep { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.9px; color: var(--muted); display: flex; align-items: center; gap: 12px; margin: 4px 0 20px; }
        .section-sep::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .toggle-row { display: flex; gap: 10px; }
        .toggle-opt { flex: 1; display: flex; align-items: center; justify-content: center; gap: 7px; padding: 9px; border: 1.5px solid var(--border); border-radius: 8px; cursor: pointer; transition: all 0.15s; color: var(--muted2); font-size: 13px; font-weight: 500; }
        .toggle-opt input { display: none; }
        .toggle-opt:has(input:checked) { border-color: var(--accent); background: rgba(99,102,241,0.07); color: var(--accent); }

        /* Upload zone */
        .upload-zone { border: 2px dashed var(--border2); border-radius: 12px; padding: 28px 20px; text-align: center; cursor: pointer; transition: all 0.2s; position: relative; background: var(--surface2); }
        .upload-zone:hover { border-color: var(--accent); background: rgba(99,102,241,0.04); }
        .upload-zone input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
        .upload-emoji { font-size: 28px; margin-bottom: 8px; }
        .upload-text { font-size: 13px; color: var(--muted2); }
        .upload-text span { color: var(--accent); font-weight: 600; }
        .upload-hint { font-size: 11px; color: var(--muted); margin-top: 4px; }
        .preview-box { display: none; margin-top: 12px; padding: 10px; background: var(--surface); border: 1px solid var(--border); border-radius: 10px; align-items: center; gap: 12px; }
        .preview-box img { width: 64px; height: 64px; border-radius: 8px; object-fit: cover; }
        .preview-name { font-size: 13px; font-weight: 500; }
        .preview-size { font-size: 11px; color: var(--muted); }

        /* Pagination */
        .pagination-wrap { display: flex; justify-content: space-between; align-items: center; margin-top: 16px; padding-top: 16px; border-top: 1px solid var(--border); }
        .pagination-info { font-size: 12px; color: var(--muted); }
        .pagination-links { display: flex; gap: 4px; }
        .page-btn { min-width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border: 1.5px solid var(--border); border-radius: 7px; font-size: 13px; color: var(--muted2); text-decoration: none; font-weight: 500; transition: all 0.15s; }
        .page-btn:hover { border-color: var(--accent); color: var(--accent); }
        .page-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }
        .page-btn.disabled { opacity: 0.35; pointer-events: none; }

        /* Enrolled badge */
        .enrolled-badge { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 600; color: var(--green); background: rgba(16,185,129,0.1); padding: 3px 9px; border-radius: 20px; }

        /* Empty */
        .empty { text-align: center; padding: 48px 20px; color: var(--muted); }
        .empty-icon { font-size: 44px; margin-bottom: 12px; opacity: 0.4; }
        .empty h3 { font-family: 'Fraunces', serif; font-size: 17px; color: var(--muted2); margin-bottom: 5px; }
        .empty p { font-size: 13px; }

        /* Role select in table */
        .role-select { background: var(--surface2); border: 1px solid var(--border); border-radius: 6px; padding: 4px 8px; font-size: 12px; color: var(--text); font-family: inherit; outline: none; }
        .role-select:focus { border-color: var(--accent); }
    </style>
</head>
<body>
<div class="layout">

    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-logo">
            <a href="{{ route('dashboard') }}" class="logo-wrap">
                <div class="logo-icon">📚</div>
                <span class="logo-name">EduLearn</span>
            </a>
        </div>

        {{-- User info --}}
        @auth
        <div class="role-badge">
            <img src="{{ auth()->user()->avatarUrl() }}" class="role-avatar" alt="">
            <div class="role-info">
                <div class="role-name">{{ auth()->user()->name }}</div>
                <span class="role-pill pill-{{ auth()->user()->role }}">
                    {{ auth()->user()->role }}
                </span>
            </div>
        </div>

        <nav>
            <div class="nav-section">Main</div>

            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">🏠</span> Dashboard
            </a>

            <a href="{{ route('courses.index') }}"
               class="nav-item {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                <span class="nav-icon">📖</span> Courses
            </a>

            {{-- Teacher / Admin --}}
            @if(auth()->user()->isTeacherOrAdmin())
            <a href="{{ route('courses.create') }}"
               class="nav-item {{ request()->routeIs('courses.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> New Course
            </a>
            @endif

            {{-- Admin only --}}
            @if(auth()->user()->isAdmin())
            <div class="nav-section">Admin</div>
            <a href="{{ route('admin.users.index') }}"
               class="nav-item {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Manage Users
            </a>
            @endif
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <span>🚪</span> Sign Out
                </button>
            </form>
        </div>
        @endauth
    </aside>

    {{-- Main --}}
    <main class="main">
        @if(session('success'))
        <div class="alert-success">
            <span>✓ {{ session('success') }}</span>
            <button class="close-btn" onclick="this.parentElement.remove()">&times;</button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert-error">⚠ {{ session('error') }}</div>
        @endif

        @yield('content')
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.querySelector('input[type="file"]');
    const box   = document.getElementById('preview-box');
    const img   = document.getElementById('preview-img');
    const nm    = document.getElementById('preview-name');
    const sz    = document.getElementById('preview-size');

    if (input && box && img) {
        input.addEventListener('change', function () {
            const f = this.files[0];
            if (!f) return;
            const r = new FileReader();
            r.onload = e => {
                img.src = e.target.result;
                if(nm) nm.textContent = f.name;
                if(sz) sz.textContent = (f.size/1024).toFixed(1) + ' KB';
                box.style.display = 'flex';
            };
            r.readAsDataURL(f);
        });
    }
});
</script>
</body>
</html>