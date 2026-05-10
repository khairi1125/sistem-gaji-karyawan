<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Gaji Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .login-title {
            color: #1a237e;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }
        .btn-login {
            background-color: #1a237e;
            color: white;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
        }
        .btn-login:hover {
            background-color: #283593;
            color: white;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h4 class="login-title">
            Sistem Gaji Karyawan
        </h4>

        {{-- Notifikasi sukses register --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p class="mb-0">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    autocomplete="username"
                    class="form-control" 
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                >
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    autocomplete="current-password"
                    class="form-control" 
                    placeholder="Masukkan password"
                    required
                >
            </div>
            <button type="submit" class="btn btn-login">
                Login
            </button>
        </form>

        <p class="text-center mt-3 mb-0">
            Belum punya akun? 
            <a href="{{ route('register') }}" style="color: #1a237e; font-weight: bold;">
                Daftar di sini
            </a>
        </p>
    </div>
</body>
</html>