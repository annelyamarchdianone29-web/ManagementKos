<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Management Kos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center vh-100">
    <div class="container" style="max-width: 420px;">
        <div class="card p-4 shadow-sm border-0 rounded-4">
            <h4 class="text-center fw-bold mb-1">Management Kos</h4>
            <p class="text-center text-muted small mb-4">Silakan login untuk masuk sistem</p>

            {{-- Alert jika salah email / password --}}
            @if(session('error'))
            <div class="alert alert-danger py-2 small">{{ session('error') }}</div>
            @endif

            {{-- Alert jika validasi gagal --}}
            @if($errors->any())
            <div class="alert alert-danger py-2 small">
                @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan Email"
                        value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">Masuk</button>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}?v={{ filemtime(public_path('js/script.js')) }}"></script>

</body>

</html>