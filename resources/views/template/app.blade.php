<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Gaji Karyawan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #ffffffff;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }
        .sidebar a {
            color: #1a237e;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            transition: background 0.3s;
        }
        .sidebar a:hover {
            background-color: #bebebeff;
        }
        .sidebar .brand {
            font-size: 20px;
            font-weight: bold;
            padding: 10px 20px 20px;
            border-bottom: 1px solid #283593;
            margin-bottom: 10px;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }
        .navbar-top {
            background-color: #ffffff;
            padding: 15px 30px;
            margin-left: 250px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-money-bill-wave me-2"></i>
            Sistem Gaji
        </div>

        @if(Auth::user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}">
                <i class="fas fa-home me-2"></i> Dashboard
            </a>
            <a href="{{ route('admin.karyawan.index') }}">
                <i class="fas fa-users me-2"></i> Karyawan
            </a>
            <a href="{{ route('admin.karyawan.pending') }}">
                <i class="fas fa-clock me-2"></i> Approval
                @if($totalPending ?? 0 > 0)
                    <span class="badge bg-danger ms-1">{{ $totalPending }}</span>
                @endif
            </a>
            <a href="{{ route('admin.gaji.index') }}">
                <i class="fas fa-file-invoice-dollar me-2"></i> Gaji
            </a>
        @else
            <a href="{{ route('karyawan.dashboard') }}">
                <i class="fas fa-home me-2"></i> Dashboard
            </a>
            <a href="{{ route('karyawan.profil') }}">
                <i class="fas fa-user me-2"></i> Profil Saya
            </a>
        @endif
    </div>

    <!-- Navbar Top -->
    <div class="navbar-top">
        <span class="fw-bold">Halo, {{ Auth::user()->name }}!</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        {{-- Notifikasi sukses --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>