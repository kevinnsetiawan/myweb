<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kevin Setiawan — Full-Stack Developer & IT Student')</title>
    <meta name="description" content="Portofolio Kevin Setiawan, mahasiswa Teknologi Informasi di Telkom University Surabaya. Berpengalaman dalam Web Development, Mobile App, dan Data/NLP.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        (function() {
            const saved = localStorage.getItem('theme');
            if (saved === 'light') {
                document.documentElement.classList.add('light-theme');
            }
        })();
    </script>
</head>
<body>
    <div id="scroll-progress" aria-hidden="true"></div>

    <!-- Subtle Architectural Background -->
    <div class="bg-grid" aria-hidden="true"></div>
    <div class="bg-glow bg-glow-1" aria-hidden="true"></div>
    <div class="bg-glow bg-glow-2" aria-hidden="true"></div>

    <!-- Navigation -->
    <header class="header" id="site-header">
        <div class="container nav-container">
            <a href="{{ route('home') }}" class="logo" aria-label="Kevin Setiawan Home">
                <span class="logo-mark">K</span>
                <span class="logo-text">Kevin<span class="logo-accent">.dev</span></span>
            </a>

            <nav class="nav" aria-label="Primary Navigation">
                <ul class="nav-list" id="nav-list">
                    <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                    <li><a href="{{ request()->routeIs('home') ? '#about' : route('home') . '#about' }}" class="nav-link">Tentang</a></li>
                    <li><a href="{{ request()->routeIs('home') ? '#experience' : route('home') . '#experience' }}" class="nav-link">Pengalaman</a></li>
                    <li><a href="{{ request()->routeIs('home') ? '#skills' : route('home') . '#skills' }}" class="nav-link">Keahlian</a></li>
                    <li><a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">Proyek</a></li>
                    <li class="nav-cta-mobile">
                        <a href="{{ request()->routeIs('home') ? '#contact' : route('home') . '#contact' }}" class="btn btn-primary btn-sm">Hubungi Saya</a>
                    </li>
                </ul>

                <div class="nav-actions">
                    <button class="icon-btn" id="theme-toggle" aria-label="Ubah tema" title="Ubah tema">
                        <i class="fas fa-moon"></i>
                    </button>
                    <a href="{{ request()->routeIs('home') ? '#contact' : route('home') . '#contact' }}" class="btn btn-primary btn-sm nav-cta-desktop">
                        <span>Kontak</span>
                        <i class="fas fa-arrow-up-right-from-square"></i>
                    </a>
                    <button class="icon-btn mobile-menu-btn" id="mobile-menu-btn" aria-label="Menu" aria-expanded="false">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-brand">
                    <a href="{{ route('home') }}" class="logo">
                        <span class="logo-mark">K</span>
                        <span class="logo-text">Kevin<span class="logo-accent">.dev</span></span>
                    </a>
                    <p class="footer-tagline">
                        Mahasiswa Teknologi Informasi di Telkom University Surabaya. Membangun produk web, mobile, dan solusi berbasis data yang berdampak.
                    </p>
                </div>

                <div class="footer-links-group">
                    <div class="footer-col">
                        <h4 class="footer-heading">Navigasi</h4>
                        <ul>
                            <li><a href="{{ route('home') }}">Beranda</a></li>
                            <li><a href="{{ route('home') }}#about">Tentang</a></li>
                            <li><a href="{{ route('home') }}#experience">Pengalaman</a></li>
                            <li><a href="{{ route('projects.index') }}">Semua Proyek</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h4 class="footer-heading">Terhubung</h4>
                        <ul>
                            <li><a href="https://github.com/kevinnsetiawan" target="_blank" rel="noopener noreferrer">GitHub</a></li>
                            <li><a href="https://www.linkedin.com/in/kevin-imanuel-setiawan-5b9a46295/" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
                            <li><a href="https://instagram.com/kevinnstwn" target="_blank" rel="noopener noreferrer">Instagram</a></li>
                            <li><a href="mailto:setiawankevin530@gmail.com">Email</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p class="footer-copy">&copy; {{ date('Y') }} Kevin Setiawan. Dibangun dengan Laravel.</p>
                <div class="social-links">
                    <a href="https://github.com/kevinnsetiawan" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="GitHub"><i class="fab fa-github"></i></a>
                    <a href="https://www.linkedin.com/in/kevin-imanuel-setiawan-5b9a46295/" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://instagram.com/kevinnstwn" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="mailto:setiawankevin530@gmail.com" class="social-link" aria-label="Email"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <button id="back-to-top" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Toast Notification -->
    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <!-- Project Quick-View Modal -->
    <div id="project-modal" class="modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modal-title">
        <div class="modal-card">
            <button class="modal-close" id="modal-close" aria-label="Tutup modal">
                <i class="fas fa-times"></i>
            </button>
            <div class="modal-badge" id="modal-category">Web Development</div>
            <h3 class="modal-title" id="modal-title">Project Title</h3>
            <p class="modal-desc" id="modal-desc"></p>
            <div class="modal-tech" id="modal-tech"></div>
            <div class="modal-actions">
                <a href="#" id="modal-url" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                    <span>Kunjungi Proyek</span>
                    <i class="fas fa-arrow-up-right-from-square"></i>
                </a>
                <button type="button" class="btn btn-outline" id="modal-close-btn">Tutup</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/vanilla-tilt.min.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
