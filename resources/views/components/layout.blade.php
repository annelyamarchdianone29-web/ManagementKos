<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
</head>

<body>

    <div class="sidebar">
        <a class="navbar-brand text-white" href="">
            Management Barang
        </a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
            @if (Auth::user()->role === 'admin')
            <a class="nav-link" href="{{ route('kamar.index') }}">Kamar</a>
            <a class="nav-link" href="{{ route('penghuni.index') }}">Penghuni</a>
            @endif
            <a class="nav-link" href="{{ route('pembayaran.index') }}">Pembayaran</a>
        </div>
        @auth
        <div class="sidebar-bottom">
            <div class="user-info">
                <strong>{{ Auth::user()->name }}</strong>
                <small>{{ Auth::user()->email }}</small>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    Logout
                </button>
            </form>
        </div>
        @endauth
    </div>

    <main class="main-content pb-5">

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        {{-- Isi halaman yang memakai layout ini akan masuk di sini --}}
        {{ $slot }}

    </main>
    <script src="{{ asset('js/script.js') }}?v={{ filemtime(public_path('js/script.js')) }}"></script>
</body>

</html>