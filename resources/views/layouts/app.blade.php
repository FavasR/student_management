<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School Management System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #1a2f4e;
            --sidebar-hover: #243d63;
            --accent: #3b82f6;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        .sidebar {
            width: 240px;
            min-width: 240px;
            min-height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 24px 20px 16px;
            border-bottom: 1px solid #2d4a6e;
        }
        .sidebar-brand h5 {
            color: #fff;
            margin: 0;
            font-size: 1.1rem;
            font-weight: 700;
        }
        .sidebar-brand small { color: #7fa8cc; font-size: 0.75rem; }
        .nav-section {
            color: #5a85aa;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 16px 20px 4px;
            font-weight: 600;
        }
        .sidebar a, .sidebar .logout-btn {
            display: block;
            padding: 10px 20px;
            color: #a8c5e0;
            text-decoration: none;
            font-size: 0.875rem;
            border-left: 3px solid transparent;
            transition: all 0.2s;
            background: none;
            border-top: none;
            border-right: none;
            border-bottom: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }
        .sidebar a:hover, .sidebar .logout-btn:hover { background: var(--sidebar-hover); color: #fff; }
        .sidebar a.active { background: var(--sidebar-hover); color: #fff; border-left-color: var(--accent); }
        .sidebar a i, .sidebar .logout-btn i { width: 20px; margin-right: 8px; }

        .main-wrapper {
            margin-left: 240px;
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar h6 { margin: 0; color: #1a2f4e; font-weight: 600; }
        .topbar .user-info { color: #64748b; font-size: 0.875rem; }
        .page-content { padding: 28px; }

       
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 8px rgba(0,0,0,0.07);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            border-radius: 12px 12px 0 0 !important;
            padding: 16px 20px;
            font-weight: 600;
            color: #1a2f4e;
        }

        .stat-card {
            border-radius: 12px;
            padding: 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .stat-card .icon {
            font-size: 2.5rem;
            opacity: 0.25;
            position: absolute;
            right: 16px;
            bottom: 10px;
        }
        .stat-card h3 { font-size: 2rem; font-weight: 700; margin: 8px 0 4px; }
        .stat-card p  { margin: 0; opacity: 0.85; font-size: 0.875rem; }

       
        .btn-primary   { background: #1a2f4e; border-color: #1a2f4e; }
        .btn-primary:hover { background: #243d63; border-color: #243d63; }

        
        .table th { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; }
        .badge-grade { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; }
    </style>
</head>
<body>

<div class="d-flex">
    
    <div class="sidebar">
        <div class="sidebar-brand">
            <h5><i class="fas fa-school me-2" style="color:#3b82f6"></i>SchoolMS</h5>
            <small>Management System</small>
        </div>
        <nav>
            <div class="nav-section">Main</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-gauge-high"></i> Dashboard
            </a>

            <div class="nav-section">Students</div>
            <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                <i class="fas fa-user-graduate"></i> All Students
            </a>
            <a href="{{ route('students.create') }}" class="{{ request()->routeIs('students.create') ? 'active' : '' }}">
                <i class="fas fa-user-plus"></i> Register Student
            </a>

            <div class="nav-section">Academics</div>
            <a href="{{ route('subjects.index') }}" class="{{ request()->routeIs('subjects.*') ? 'active' : '' }}">
                <i class="fas fa-book-open"></i> Subjects
            </a>
            <a href="{{ route('academic-years.index') }}" class="{{ request()->routeIs('academic-years.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Academic Years
            </a>
            <a href="{{ route('terms.index') }}" class="{{ request()->routeIs('terms.*') ? 'active' : '' }}">
                <i class="fas fa-layer-group"></i> Terms
            </a>

            <div class="nav-section">Marks</div>
            <a href="{{ route('marks.create') }}" class="{{ request()->routeIs('marks.create') ? 'active' : '' }}">
                <i class="fas fa-pen-to-square"></i> Enter Marks
            </a>
            <a href="{{ route('marks.index') }}" class="{{ request()->routeIs('marks.index') ? 'active' : '' }}">
                <i class="fas fa-file-lines"></i> View Reports
            </a>

            <div class="nav-section">Account</div>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;padding:0;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </nav>
    </div>

    <div class="main-wrapper flex-grow-1">
        <div class="topbar">
            <h6>@yield('page-title', 'Dashboard')</h6>
            <span class="user-info">
                <i class="fas fa-circle-user me-1"></i>
                {{ Auth::user()->name }}
            </span>
        </div>

        <div class="page-content">
            {{-- Success message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="fas fa-circle-check me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Error messages --}}
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-circle-exclamation me-2"></i>
                    <strong>Please fix the following errors:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>