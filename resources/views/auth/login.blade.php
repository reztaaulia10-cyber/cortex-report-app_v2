<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Summary Report</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <link rel="shortcut icon" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/svg/favicon.svg"
        type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/css/app.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/css/iconly.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1b2635 0%, #4680ff 100%);
        }

        .login-wrap {
            width: 100%;
            max-width: 420px;
            padding: 1rem;
        }
    </style>
</head>

<body>
    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/static/js/initTheme.js"></script>

    <div class="login-wrap">
        <div class="text-center mb-4 text-white">
            <i class="bi bi-shield-lock-fill display-4"></i>
            <p class="mb-0 opacity-75">Summary Report &mdash; Deployment Cortex XDR</p>
        </div>

        <div class="card shadow-lg border-0">
            <div class="card-body p-4">
                <h5 class="card-title text-center mb-3">Masuk ke akun Anda</h5>

                @if ($errors->any())
                    <div class="alert alert-light-danger py-2">
                        <div class="alert-body">{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <center><i class="bi bi-envelope"></i></center>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control"
                                required autofocus placeholder="nama@perusahaan.com">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <center><i class="bi bi-lock"></i></center>
                            </span>
                            <input type="password" name="password" class="form-control" required placeholder="Password">
                        </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center text-white-50 small mt-3 mb-0">
            &copy; {{ now()->year }} AVIRO
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/gh/zuramai/mazer@docs/demo/assets/compiled/js/app.js"></script>
</body>

</html>
