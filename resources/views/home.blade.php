@extends('layouts.app')

@section('content')
    <section class="hero" id="home">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
            <div class="shape shape-5"></div>
        </div>
        <div class="container hero-container">
            <div class="hero-content">
                <div class="hero-badge reveal">
                    <span class="dot"></span>
                    Terbuka untuk Kesempatan
                </div>
                <h1 class="hero-title reveal" style="transition-delay: 0.1s;">
                    Membangun Pengalaman<br>Digital
                </h1>
                <p class="hero-desc reveal" style="transition-delay: 0.2s;">
                    Saya seorang mahasiswa IT di Telkom University Surabaya.
                    Saya bersemangat dalam membangun pengalaman digital yang luar biasa dan produk yang bermanfaat.
                </p>
                <div class="hero-btns reveal" style="transition-delay: 0.3s;">
                    <a href="{{ route('projects.index') }}" class="btn btn-primary">Lihat Karyaku</a>
                    <a href="#contact" class="btn btn-outline">Hubungi Saya</a>
                </div>
                <div class="hero-stats reveal" style="transition-delay: 0.4s;">
                    <div>
                        <div class="hero-stat-value"><span class="stat-number" data-target="6">0</span><span class="suffix">+</span></div>
                        <div class="hero-stat-label">Proyek</div>
                    </div>
                    <div>
                        <div class="hero-stat-value"><span class="stat-number" data-target="3">0</span><span class="suffix">+</span></div>
                        <div class="hero-stat-label">Organisasi</div>
                    </div>
                    <div>
                        <div class="hero-stat-value"><span class="stat-number" data-target="10">0</span><span class="suffix">+</span></div>
                        <div class="hero-stat-label">Teknologi</div>
                    </div>
                </div>
            </div>
            <div class="hero-visual reveal" style="transition-delay: 0.2s;">
                <div class="hero-img-wrap" data-tilt>
                    <img src="{{ asset('images/profile.jpg') }}" alt="Kevin Setiawan">
                </div>
                <div class="hero-tech-icons">
                    <div class="hero-tech-icon"><i class="fab fa-laravel"></i></div>
                    <div class="hero-tech-icon"><i class="fab fa-js"></i></div>
                    <div class="hero-tech-icon"><i class="fab fa-python"></i></div>
                    <div class="hero-tech-icon"><i class="fab fa-php"></i></div>
                </div>
            </div>
        </div>
    </section>

    <section id="about">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Tentang</span>
                <h2 class="section-title">Siapa Saya</h2>
                <p class="section-sub">Perkenalan singkat tentang saya dan perjalanan saya</p>
            </div>
            <div class="about-grid">
                <div class="about-text-content reveal-left">
                    <p>
                        Halo! Saya Kevin, seorang mahasiswa Teknologi Informasi di Telkom University Surabaya.
                        Ketertarikan saya pada pengembangan web dimulai ketika saya mencoba mengedit tema Tumblr kustom &mdash;
                        ternyata bermain-main dengan HTML &amp; CSS itu sangat menyenangkan!
                    </p>
                    <p>
                        Hingga saat ini, saya telah mengerjakan berbagai proyek, mulai dari aplikasi mobile, analisis sentimen,
                        hingga platform e-commerce. Fokus utama saya adalah membangun produk digital yang aksesibel, inklusif,
                        dan memberikan pengalaman terbaik bagi pengguna.
                    </p>
                </div>
                <div class="about-stats reveal-right">
                    <div class="stat-card">
                        <div class="stat-number" data-target="10">0</div>
                        <div class="stat-label">Proyek Selesai</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" data-target="5">0</div>
                        <div class="stat-label">Stack Teknologi</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" data-target="3">0</div>
                        <div class="stat-label">Tahun Belajar</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="experience">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Pengalaman</span>
                <h2 class="section-title">Riwayat Organisasi</h2>
                <p class="section-sub">Perjalanan kepemimpinan dan organisasi saya</p>
            </div>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">Sekarang</div>
                    <h3 class="timeline-title">Ketua Umum</h3>
                    <div class="timeline-org">Unit Kerohanian Kristen Telkom University Surabaya</div>
                    <p class="timeline-desc">Memimpin organisasi kerohanian, mengkoordinir pengurus, dan bertanggung jawab atas seluruh kegiatan dan visi misi unit.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">2025 &mdash; 2026</div>
                    <h3 class="timeline-title">Staff Kementrian Agama</h3>
                    <div class="timeline-org">BEM Telkom University Surabaya</div>
                    <p class="timeline-desc">Bertanggung jawab dalam memfasilitasi kegiatan keagamaan mahasiswa dan menjaga kerukunan antar umat beragama di lingkungan kampus.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">2024 &mdash; 2025</div>
                    <h3 class="timeline-title">Staff Kementrian Luar Negri</h3>
                    <div class="timeline-org">BEM Telkom University Surabaya</div>
                    <p class="timeline-desc">Menjalin hubungan eksternal BEM dengan institusi lain, serta mengelola program kerja yang berkaitan dengan kolaborasi dan diplomasi mahasiswa.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="education">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Pendidikan</span>
                <h2 class="section-title">Perjalanan Akademik</h2>
                <p class="section-sub">Dari SD hingga universitas</p>
            </div>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">Sekarang</div>
                    <h3 class="timeline-title">Telkom University Surabaya</h3>
                    <div class="timeline-org">Sarjana (S1) &mdash; Teknologi Informasi</div>
                    <p class="timeline-desc">Sedang menempuh pendidikan sarjana di bidang Teknologi Informasi, dengan fokus pada rekayasa perangkat lunak dan pengembangan web.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">Lulus</div>
                    <h3 class="timeline-title">SMAK Setia Bakti Ruteng</h3>
                    <div class="timeline-org">Sekolah Menengah Atas</div>
                    <p class="timeline-desc">Menyelesaikan pendidikan menengah dengan fokus pada sains dan matematika.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">Lulus</div>
                    <h3 class="timeline-title">SMPK Immaculata Ruteng</h3>
                    <div class="timeline-org">Sekolah Menengah Pertama</div>
                    <p class="timeline-desc">Menyelesaikan pendidikan sekolah menengah pertama.</p>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date">Lulus</div>
                    <h3 class="timeline-title">SDK Ruteng 5</h3>
                    <div class="timeline-org">Sekolah Dasar</div>
                    <p class="timeline-desc">Menyelesaikan pendidikan sekolah dasar.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="skills">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Keahlian</span>
                <h2 class="section-title">Keahlian Teknologi</h2>
                <p class="section-sub">Teknologi dan alat yang saya gunakan</p>
            </div>
            <div class="skills-grid reveal">
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fab fa-html5" style="color:#e34c26;"></i> HTML5 &amp; CSS3</span><span class="skill-percent">90%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="90%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fab fa-js" style="color:#f0db4f;"></i> JavaScript</span><span class="skill-percent">85%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="85%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fab fa-php" style="color:#8993be;"></i> PHP &amp; Laravel</span><span class="skill-percent">88%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="88%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fas fa-database" style="color:#00758f;"></i> MySQL / SQL</span><span class="skill-percent">85%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="85%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fab fa-python" style="color:#3776ab;"></i> Python</span><span class="skill-percent">87%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="87%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fas fa-mobile-alt" style="color:#42a5f5;"></i> Mobile Dev</span><span class="skill-percent">85%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="85%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fas fa-chart-line" style="color:#2ecc71;"></i> Data Analysis</span><span class="skill-percent">85%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="85%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fas fa-code" style="color:#00599C;"></i> C / C++</span><span class="skill-percent">85%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="85%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fab fa-golang" style="color:#00ADD8;"></i> Golang</span><span class="skill-percent">85%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="85%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fas fa-shield-alt" style="color:#00E5FF;"></i> Cybersecurity</span><span class="skill-percent">85%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="85%"></div></div>
                </div>
                <div class="skill-item">
                    <div class="skill-header"><span class="skill-name"><i class="fas fa-laptop-code" style="color:#818cf8;"></i> Web Development</span><span class="skill-percent">85%</span></div>
                    <div class="skill-bar"><div class="skill-fill" data-width="85%"></div></div>
                </div>
            </div>
        </div>
    </section>

    <section id="projects">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Proyek</span>
                <h2 class="section-title">Beberapa Hal yang Telah Saya Buat</h2>
                <p class="section-sub">Proyek unggulan yang baru-baru ini saya kerjakan</p>
            </div>
            <div class="project-grid">
                @forelse($projects as $project)
                <div class="project-card glass-card reveal" style="transition-delay: {{ $loop->index * 0.1 }}s;">
                    <h3 class="project-title">{{ $project->title }}</h3>
                    <p class="project-desc">{{ Str::limit($project->description, 120) }}</p>
                    <div class="project-tech">
                        @foreach(explode(',', $project->tech_stack ?? '') as $tech)
                        <span class="tech-tag">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                    <a href="{{ $project->url ?? '#' }}" class="btn btn-outline btn-sm" target="_blank">Kunjungi Proyek <i class="fas fa-arrow-right"></i></a>
                </div>
                @empty
                <div class="project-card glass-card" style="grid-column: 1 / -1; text-align: center;">
                    <p style="color: var(--text-muted);">No projects found yet. Seed the database!</p>
                </div>
                @endforelse
            </div>
            <div style="text-align: center; margin-top: 3rem;" class="reveal">
                <a href="{{ route('projects.index') }}" class="btn btn-primary">Lihat Semua Proyek <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Kontak</span>
                <h2 class="section-title">Hubungi Saya</h2>
                <p class="section-sub">Jangan ragu untuk menghubungi saya untuk peluang atau sekadar mengobrol</p>
            </div>
            <div class="contact-grid reveal">
                <a href="mailto:setiawankevin530@gmail.com" class="contact-card">
                    <span class="contact-icon" style="color: var(--primary);"><i class="fas fa-envelope"></i></span>
                    <h3 class="contact-label">Email</h3>
                    <p class="contact-value">setiawankevin530@gmail.com</p>
                </a>
                <a href="https://wa.me/6282236039191" target="_blank" class="contact-card">
                    <span class="contact-icon" style="color: #25D366;"><i class="fab fa-whatsapp"></i></span>
                    <h3 class="contact-label">WhatsApp</h3>
                    <p class="contact-value">+62 822-3603-9191</p>
                </a>
                <a href="https://instagram.com/kevinnstwn" target="_blank" class="contact-card">
                    <span class="contact-icon" style="color: #E1306C;"><i class="fab fa-instagram"></i></span>
                    <h3 class="contact-label">Instagram</h3>
                    <p class="contact-value">@kevinnstwn</p>
                </a>
                <a href="https://www.linkedin.com/in/kevin-imanuel-setiawan-5b9a46295/" target="_blank" class="contact-card">
                    <span class="contact-icon" style="color: #0077B5;"><i class="fab fa-linkedin"></i></span>
                    <h3 class="contact-label">LinkedIn</h3>
                    <p class="contact-value">Kevin Imanuel Setiawan</p>
                </a>
            </div>
        </div>
    </section>
@endsection
