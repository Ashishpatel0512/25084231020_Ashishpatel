<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventory Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body{background:#f0f2f5;font-family:'Segoe UI',sans-serif;}
        .main-navbar{background:linear-gradient(135deg,#11998e,#38ef7d);position:fixed;top:0;left:0;right:0;z-index:1000;height:60px;display:flex;align-items:center;padding:0 24px;box-shadow:0 2px 15px rgba(0,0,0,0.15);}
        .navbar-brand-text{color:white;font-size:18px;font-weight:700;text-decoration:none;}
        .navbar-user{margin-left:auto;}
        .navbar-user .dropdown-toggle{color:white;text-decoration:none;font-size:14px;}
        .sidebar{position:fixed;top:60px;left:0;bottom:0;width:230px;background:#1e293b;z-index:999;padding-top:15px;}
        .sidebar-section{color:#64748b;font-size:11px;text-transform:uppercase;letter-spacing:1.2px;padding:14px 20px 5px;font-weight:600;}
        .sidebar a{display:flex;align-items:center;gap:10px;color:#94a3b8;padding:11px 20px;text-decoration:none;font-size:14px;border-left:3px solid transparent;transition:all 0.2s;}
        .sidebar a:hover{background:#334155;color:#e2e8f0;}
        .sidebar a.active{background:#065f46;color:white;border-left-color:#34d399;}
        .sidebar a i{width:18px;text-align:center;}
        .main-content{margin-left:230px;margin-top:60px;padding:28px;min-height:calc(100vh - 60px);}
        .page-header{background:white;border-radius:12px;padding:18px 24px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 1px 8px rgba(0,0,0,0.06);}
        .page-header h4{margin:0;font-weight:700;color:#1e293b;}
        .page-header .subtitle{color:#64748b;font-size:13px;margin-top:3px;}
        .card{border:none;border-radius:14px;box-shadow:0 2px 15px rgba(0,0,0,0.07);}
        .card-header-green{background:linear-gradient(135deg,#11998e,#38ef7d);border-radius:14px 14px 0 0;padding:16px 22px;}
        .card-header-green h6{margin:0;color:white;font-weight:600;font-size:15px;}
        .stat-card{border-radius:14px;padding:24px;color:white;box-shadow:0 4px 20px rgba(0,0,0,0.12);}
        .stat-card .stat-number{font-size:2.5rem;font-weight:800;line-height:1;margin-bottom:6px;}
        .stat-card .stat-label{font-size:13px;opacity:0.9;}
        .stat-card .stat-icon{font-size:2rem;opacity:0.25;float:right;margin-top:-10px;}
        .table thead th{background:linear-gradient(135deg,#11998e,#38ef7d);color:white;border:none;font-weight:500;font-size:13px;padding:14px 16px;}
        .table tbody td{padding:12px 16px;vertical-align:middle;font-size:14px;}
        .table tbody tr:hover{background:#f0fdf4;}
        .btn-primary{background:linear-gradient(135deg,#11998e,#38ef7d);border:none;color:white;}
        .btn-primary:hover{background:linear-gradient(135deg,#0d8a7e,#2fd669);border:none;color:white;}
        .form-label{font-weight:600;font-size:14px;color:#374151;}
        .form-control:focus,.form-select:focus{border-color:#11998e;box-shadow:0 0 0 3px rgba(17,153,142,0.15);}
        .badge{font-size:12px;padding:5px 12px;border-radius:20px;font-weight:500;}
        .alert{border:none;border-radius:10px;}
        .low-stock-row{background:#fff7ed !important;}
        .auth-wrapper{min-height:calc(100vh - 60px);display:flex;align-items:center;justify-content:center;}
        .auth-card-box{width:100%;max-width:430px;}
        .auth-icon{width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#11998e,#38ef7d);display:flex;align-items:center;justify-content:center;margin:0 auto 15px;}
        @media(max-width:768px){.sidebar{display:none;}.main-content{margin-left:0;}}
    </style>
</head>
<body>
<div class="main-navbar">
    <a href="{{ Auth::check() ? route('dashboard') : route('login') }}" class="navbar-brand-text">
        <i class="fas fa-boxes-stacked me-2"></i>Inventory Manager
    </a>
    @auth
    <div class="navbar-user dropdown">
        <a href="#" class="dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2">
            <li><h6 class="dropdown-header" style="font-size:12px;">{{ Auth::user()->email }}</h6></li>
            <li><hr class="dropdown-divider my-1"></li>
            <li>
                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                   onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </li>
        </ul>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>
    @endauth
</div>

@auth
<div class="sidebar">
    <div class="sidebar-section">Main</div>
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active':'' }}">
        <i class="fas fa-chart-pie"></i> Dashboard
    </a>
    <div class="sidebar-section">Inventory</div>
    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active':'' }}">
        <i class="fas fa-box"></i> All Products
    </a>
    <a href="{{ route('products.create') }}">
        <i class="fas fa-plus-circle"></i> Add Product
    </a>
    <div class="sidebar-section">Categories</div>
    <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active':'' }}">
        <i class="fas fa-tags"></i> All Categories
    </a>
    <a href="{{ route('categories.create') }}">
        <i class="fas fa-plus"></i> Add Category
    </a>
</div>
@endauth

@auth
<div class="main-content">
@else
<div style="margin-top:60px;"><div class="auth-wrapper">
@endauth

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')

@auth
</div>
@else
</div></div>
@endauth
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
