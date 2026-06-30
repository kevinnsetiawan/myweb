<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kevin Setiawan | Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div id="preloader">
        <div class="loader-ring"></div>
    </div>

    <div class="cursor-dot"></div>
    <div class="cursor-ring"></div>

    <div id="scroll-progress"></div>

    <div id="bg-orb"></div>
    <div id="bg-orb-2"></div>
    <div class="grid-overlay"></div>

    <canvas id="particle-canvas"></canvas>

    <button id="back-to-top" aria-label="Back to top">
        <i class="fas fa-arrow-up"></i>
    </button>

    <header class="header">
        <div class="container nav-container">
            <a href="{{ route('home') }}" class="logo">Kevin.dev</a>
            <nav class="nav">
                <ul class="nav-list">
                    <li><a href="{{ route('home') }}" class="nav-link">Beranda</a></li>
                    <li><a href="#about" class="nav-link">Tentang</a></li>
                    <li><a href="#experience" class="nav-link">Pengalaman</a></li>
                    <li><a href="#skills" class="nav-link">Keahlian</a></li>
                    <li><a href="{{ route('projects.index') }}" class="nav-link">Proyek</a></li>
                    <li><a href="#contact" class="btn btn-primary btn-sm">Kontak</a></li>
                </ul>
                <div class="nav-right">
                    <button class="theme-toggle" id="theme-toggle" aria-label="Toggle theme">
                        <i class="fas fa-moon"></i>
                    </button>
                    <button class="mobile-menu-btn" aria-label="Menu">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p class="footer-text">&copy; {{ date('Y') }} Kevin Setiawan. Dibangun dengan Laravel &amp; penuh perhatian.</p>
                <div class="social-links">
                    <a href="https://github.com/kevinnsetiawan" target="_blank" class="social-link"><i class="fab fa-github"></i></a>
                    <a href="https://www.linkedin.com/in/kevin-imanuel-setiawan-5b9a46295/" target="_blank" class="social-link"><i class="fab fa-linkedin"></i></a>
                    <a href="https://instagram.com/kevinnstwn" target="_blank" class="social-link"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/vanilla-tilt.min.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
