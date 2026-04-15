<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Chirper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fc; }
        .card-login { border: none; border-radius: 15px; }
        .btn-primary { background-color: #4e73df; }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg card-login p-4" style="max-width: 420px; width: 100%;">
            <div class="text-center mb-4">
                <i class="bi bi-twitter display-1 text-primary"></i>
                <h2 class="fw-bold mt-2">Login to Chirper</h2>
                <p class="text-muted small">Use your login to access chirps.</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-bold small">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" class="form-control" placeholder="user@email.com" required autofocus>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small">Password</label>
                    <input name="password" type="password" class="form-control" placeholder="******" required>
                </div>

                <div class="mb-3 form-check">
                    <input name="remember" type="checkbox" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                    LOGIN
                </button>
            </form>

            <hr>
            <div class="text-center">
                <a href="{{ route('register') }}" class="small text-decoration-none fw-bold">Don't have an account? Sign up!</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>