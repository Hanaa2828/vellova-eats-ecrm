<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Vellova Eats') — Es Pisang Ijo Jogja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --pandan: #164a32;
            --pandan-hover: #0f3624;
            --cream: #fbf8f3;
            --sirup: #c83e4d;
        }

        body {
            background-color: var(--cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #24211e;
        }

        h1,
        h2,
        h3,
        .navbar-brand,
        .font-display {
            font-family: 'Fraunces', serif;
        }

        .bg-vellova {
            background-color: var(--pandan);
        }

        .btn-vellova {
            background-color: var(--pandan);
            color: #fff;
            border-radius: .65rem;
            border: none;
        }

        .btn-vellova:hover {
            background-color: var(--pandan-hover);
            color: #fff;
        }

        .hero-box {
            background: linear-gradient(120deg, #164a32 0%, #1e6243 60%, #267852 100%);
            color: #fff;
            border-radius: 1.25rem;
            overflow: hidden;
        }

        .menu-card {
            border: 1px solid #ece5d8;
            border-radius: 1rem;
            overflow: hidden;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(22, 74, 50, .10) !important;
        }

        .menu-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .promo-strip {
            background: #fff5f6;
            border: 1px solid #f2cfd3;
            border-left: 4px solid var(--sirup);
            border-radius: .75rem;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-vellova shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">Vellova Eats</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('menu') }}">Katalog Menu</a></li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile') }}">Profil & Riwayat
                                ({{ Auth::user()->name }})</a></li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="btn btn-light btn-sm fw-semibold text-success"
                                href="{{ route('register') }}">Daftar Member</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-5 text-center text-muted small">
        © {{ date('Y') }} Vellova Eats · Stand Depan FISIPOL UGM, Yogyakarta · Buka Senin–Sabtu
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>