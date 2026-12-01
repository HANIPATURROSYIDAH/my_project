
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SMP Alam NWDI</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf4ee;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
        }

        .login-title {
            color: #176b4d;
            font-weight: bold;
            text-align: center;
            margin-bottom: 8px;
        }

        .login-description {
            color: #68736f;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
        }

        .btn-login {
            background: #176b4d;
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #0f5132;
            color: white;
        }
    </style>
</head>
<body>

<div class="login-card">

    <h3 class="login-title">SMP ALAM NWDI</h3>
    <p class="login-description">Login Administrator</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.authenticate') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Admin</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required>
        </div>

        <button type="submit" class="btn btn-login">
            Login
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ url('/') }}" class="text-decoration-none text-success">
            ← Kembali ke Website
        </a>
    </div>

</div>

</body>
</html>
