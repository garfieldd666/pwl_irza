<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokeStore | JB Kartu Pokemon</title>
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --poke-green: #2d6a4f;
            --poke-green-light: #52b788;
            --poke-white: #ffffff;
            --poke-bg: #f0f4f2;
        }

        body { 
            font-family: 'Inter', sans-serif;
            background-color: var(--poke-bg); 
            color: #1b4332;
        }

        /* Navbar Styling */
        .navbar {
            background: linear-gradient(45deg, var(--poke-green), var(--poke-green-light)) !important;
            padding: 0.8rem 0;
            border-bottom: 3px solid rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-size: 1.4rem;
            letter-spacing: -0.5px;
        }

        .nav-link {
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .dropdown-menu {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: 10px;
        }

        .dropdown-item {
            padding: 0.6rem 1.2rem;
            font-weight: 500;
            border-radius: 8px;
            margin: 0 5px;
            width: auto;
        }

        /* Content Area */
        .main-content { 
            min-height: 85vh; 
            padding: 3rem 0; 
        }

        /* Footer Style */
        .footer {
            background-color: var(--poke-white);
            padding: 2rem 0;
            border-top: 1px solid rgba(0,0,0,0.05);
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navbar hanya muncul jika bukan halaman login/register -->
    @if(!Route::is('login') && !Route::is('register'))
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('dashboard') }}">
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/98/International_Pok%C3%A9mon_logo.svg" height="35" class="me-3">
                <span class="d-none d-sm-inline">POKESTORE</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center mt-3 mt-lg-0">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-grid-fill me-1"></i> Dashboard
                            </a>
                        </li>

                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('cards.index') ? 'active fw-bold' : '' }}" href="{{ route('cards.index') }}">
                                    <i class="bi bi-collection-fill me-1"></i> Katalog
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('cards.create') ? 'active fw-bold' : '' }}" href="{{ route('cards.create') }}">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Kartu
                                </a>
                            </li>
                            <li class="nav-item me-lg-3">
                                <a class="nav-link {{ request()->routeIs('transactions.index') ? 'active fw-bold' : '' }}" href="{{ route('transactions.index') }}">
                                    <i class="bi bi-receipt me-1"></i> Transaksi
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('cards.index') || request()->routeIs('cards.show') ? 'active fw-bold' : '' }}" href="{{ route('cards.index') }}">
                                    <i class="bi bi-shop me-1"></i> Katalog
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('wishlist.index') ? 'active fw-bold' : '' }}" href="{{ route('wishlist.index') }}">
                                    <i class="bi bi-heart me-1"></i> Wishlist
                                </a>
                            </li>
                            <li class="nav-item me-lg-3">
                                <a class="nav-link {{ request()->routeIs('transactions.index') ? 'active fw-bold' : '' }}" href="{{ route('transactions.index') }}">
                                    <i class="bi bi-receipt me-1"></i> Riwayat
                                </a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle bg-white text-success rounded-pill px-4 py-2 shadow-sm fw-bold" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end p-2">
                                <li>
                                    <div class="px-3 py-2 small text-muted text-uppercase fw-bold" style="font-size: 10px;">Role: {{ auth()->user()->role }}</div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center">
                                            <i class="bi bi-box-arrow-right me-2"></i> Keluar Aplikasi
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-light rounded-pill px-4 fw-bold text-success shadow-sm" href="{{ route('login') }}">Masuk</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    @endif

    <!-- Container Utama -->
    <main class="container main-content">
        @yield('content')
    </main>

    <!-- Footer Sederhana -->
    <footer class="footer">
        <div class="container">
            <p class="mb-0">© {{ date('Y') }} <strong>❤️AripinPokeStore❤️</strong></p>
        </div>
    </footer>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>