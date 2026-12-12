<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Subway</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#008c15}
        .btn-subway{background:#ffc20e;color:#000;font-weight:bold;border:none}
        .btn-subway:hover{background:#e5ac00}
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-center mb-1" style="color:#008c15">SUBWAY<span style="color:#ffc20e">.</span></h3>
                    <p class="text-center text-muted mb-4">Login Administrator</p>

                    @if(session('success'))
                        <div class="alert alert-success py-2">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-warning py-2">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('login.attempt') }}" method="POST" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror" autofocus>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-subway w-100">Login</button>
                    </form>
                    <div class="text-center mt-3"><a href="{{ route('home') }}" class="small">&larr; Kembali ke website</a></div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
