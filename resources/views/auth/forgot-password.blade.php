<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white text-center">
                    <h4>Reset Password Admin</h4>
                </div>
                <div class="card-body">

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if(session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    <p class="text-muted small">Fitur ini hanya berlaku untuk akun **Admin**. Masukkan email Admin Anda untuk mendapatkan link reset password.</p>

                    <form action="{{ route('password.email') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Admin</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@admin.com" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100">Kirim Link Reset Password</button>
                    </form>

                </div>
                <div class="card-footer bg-white text-center">
                    <a href="{{ route('login') }}" class="text-decoration-none small">Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>