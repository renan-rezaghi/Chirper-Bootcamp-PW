<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Chirper</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fc; }
        .card-register { border: none; border-radius: 15px; }
        .btn-primary { background-color: #4e73df; }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg card-register p-4" style="max-width: 500px; width: 100%;">
            <div class="text-center mb-4">
                <i class="bi bi-person-plus-fill display-1 text-primary"></i>
                <h2 class="fw-bold mt-2">Create Account</h2>
                <p class="text-muted small">Sign up to start posting.</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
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
                    <label class="form-label fw-bold small">Full Name</label>
                    <input name="name" value="{{ old('name') }}" type="text" class="form-control" placeholder="Enter your name..." required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Email</label>
                    <input name="email" value="{{ old('email') }}" type="email" class="form-control" placeholder="example@email.com" required>
                </div>

                <div class="row mb-4">
                    <div class="col-6">
                        <label class="form-label fw-bold small">Password</label>
                        <input name="password" type="password" class="form-control" placeholder="******" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small">Confirm Password</label>
                        <input name="password_confirmation" type="password" class="form-control" placeholder="******" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold shadow-sm">
                    Create Account
                </button>
            </form>

            <hr>
            <div class="text-center">
                <a href="{{ route('login') }}" class="small text-decoration-none fw-bold">Already have an account? Login!</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>