<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Manajemen Venues</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FAF6F0;
            color: #2B1E1A;
        }
        .card-venue {
            background-color: #FFFFFF;
            border: 1px solid #E6DDD2;
            border-radius: 14px;
        }
        .btn-venue {
            background-color: #2B1E1A;
            color: #FAF6F0;
            border: none;
        }
        .btn-venue:hover {
            background-color: #412F29;
            color: #FAF6F0;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100 py-4">
    <div class="container" style="max-width: 440px;">
        <div class="card card-venue p-4 shadow-sm">
            <h4 class="fw-bold mb-1">Daftar Akun Baru</h4>
            <p class="text-muted small mb-4">Akun baru otomatis terdaftar dengan role <strong>staff</strong>.</p>

            @if ($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-venue w-100 py-2 fw-semibold">Daftar</button>
            </form>

            <div class="text-center mt-3 small">
                Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Login di sini</a>
            </div>
        </div>
    </div>
</body>
</html>