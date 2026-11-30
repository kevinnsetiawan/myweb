@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container hero-container">
            <div class="hero-content">
                <div class="hero-badge reveal">
                    <span class="status-dot"></span>
                    <span>Terbuka untuk Peluang &amp; Kolaborasi</span>
                </div>

                <h1 class="hero-title reveal" style="transition-delay: 0.08s;">
                    Halo, Saya <span class="text-gradient">Kevin Setiawan</span>.<br>
                    Membangun Produk Digital yang Berdampak.
                </h1>

                <div class="hero-role reveal" style="transition-delay: 0.14s;">
                    <span class="role-prefix">&gt;_</span>
                    <span class="typing-text" data-words='["Software &amp; Full-Stack Developer", "Front-End &amp; Mobile Engineer", "Cybersecurity &amp; AI Enthusiast", "IT Project Manager"]'>Software &amp; Full-Stack Developer</span>
                    <span class="typing-cursor" aria-hidden="true">|</span>
                </div>

                <p class="hero-desc reveal" style="transition-delay: 0.2s;">
                    Mahasiswa Teknologi Informasi di <strong>Telkom University Surabaya</strong> dengan fokus pada <strong>Software Engineering</strong> dan <strong>Cybersecurity</strong>. Berpengalaman membangun aplikasi web, mobile, serta solusi berbasis data di lingkungan industri maupun akademik.
                </p>

                <div class="hero-actions reveal" style="transition-delay: 0.26s;">
                    <a href="{{ route('projects.index') }}" class="btn btn-primary">
                        <span>Lihat Semua Proyek</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#contact" class="btn btn-outline">
                        <i class="fas fa-paper-plane"></i>
                        <span>Hubungi Saya</span>
                    </a>
                </div>

                <div class="hero-socials reveal" style="transition-delay: 0.32s;">
                    <span class="hero-socials-label">Temukan saya di</span>
                    <div class="hero-social-icons">
                        <a href="https://github.com/kevinnsetiawan" target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub"><i class="fab fa-github"></i></a>
                        <a href="https://www.linkedin.com/in/kevin-imanuel-setiawan-5b9a46295/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://instagram.com/kevinnstwn" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="mailto:setiawankevin530@gmail.com" aria-label="Email" title="Email"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>

            <div class="hero-visual reveal" style="transition-delay: 0.18s;">
                <div class="profile-card spotlight-card" data-tilt data-tilt-max="6" data-tilt-speed="400">
                    <div class="profile-img-wrap">
                        <img src="{{ asset('images/profile.jpg') }}" alt="Kevin Setiawan">
                        <div class="profile-location-pill">
                            <i class="fas fa-location-dot"></i>
                            <span>Surabaya, ID</span>
                        </div>
                    </div>

                    <div class="profile-meta">
                        <div class="profile-meta-header">
                            <div>
                                <div class="profile-name">Kevin Imanuel Setiawan</div>
                                <div class="profile-sub">S1 Teknologi Informasi &bull; Telkom University</div>
                            </div>
                            <span class="profile-stack-badge">Laravel &bull; React &bull; Python</span>
                        </div>

                        <div class="profile-stats-row">
                            <div class="profile-stat">
                                <div class="profile-stat-val"><span class="stat-number" data-target="6">0</span><span>+</span></div>
                                <div class="profile-stat-lbl">Proyek</div>
                            </div>
                            <div class="profile-stat">
                                <div class="profile-stat-val"><span class="stat-number" data-target="3">0</span><span>+</span></div>
                                <div class="profile-stat-lbl">Organisasi</div>
                            </div>
                            <div class="profile-stat">
                                <div class="profile-stat-val"><span class="stat-number" data-target="10">0</span><span>+</span></div>
                                <div class="profile-stat-lbl">Teknologi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Bento Section -->
    <section id="about" class="section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-eyebrow">01 / Tentang Saya</span>
                <h2 class="section-title">Mengenal Lebih Dekat</h2>
                <p class="section-sub">Latar belakang, fokus teknologi, dan perjalanan saya di dunia rekayasa perangkat lunak.</p>
            </div>

            <div class="bento-grid">
                <div class="bento-card bento-bio spotlight-card reveal">
                    <div class="bento-icon"><i class="fas fa-terminal"></i></div>
                    <h3>Perjalanan &amp; Filosofi Kerja</h3>
                    <p>
                        Ketertarikan saya pada pengembangan web dimulai ketika saya bereksperimen mengedit tema kustom dengan HTML &amp; CSS &mdash; dari sana saya jatuh cinta pada bagaimana baris kode bisa berubah menjadi antarmuka yang hidup.
                    </p>
                    <p>
                        Hingga saat ini, saya telah mengerjakan berbagai proyek mulai dari sistem absensi sekolah, aplikasi pemesanan restoran berbasis mobile, analisis sentimen NLP pada ekosistem GoTo, hingga platform e-commerce modern. Fokus utama saya adalah membangun produk digital yang cepat, inklusif, dan menyelesaikan masalah nyata.
                    </p>
                </div>

                <div class="bento-card bento-info spotlight-card reveal" style="transition-delay: 0.08s;">
                    <div class="bento-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h3>Pendidikan &amp; Fokus</h3>
                    <p class="bento-highlight">Telkom University Surabaya</p>
                    <p class="bento-muted">S1 Teknologi Informasi &mdash; Fokus pada Software Engineering &amp; Cybersecurity.</p>
                </div>

                <div class="bento-card bento-info spotlight-card reveal" style="transition-delay: 0.14s;">
                    <div class="bento-icon"><i class="fas fa-trophy"></i></div>
                    <h3>Prestasi &amp; Kepemimpinan</h3>
                    <p class="bento-highlight">3rd Outstanding Paper &bull; ICoCSETI</p>
                    <p class="bento-muted">Aktif sebagai Ketua Umum UKK serta berpengalaman di industri bersama PT PLN &amp; PT Raja Teknologi Digital.</p>
                </div>

                <div class="bento-card bento-metrics spotlight-card reveal" style="transition-delay: 0.2s;">
                    <div class="metric-item">
                        <div class="metric-value"><span class="stat-number" data-target="10">0</span><span>+</span></div>
                        <div class="metric-label">Proyek &amp; Eksperimen</div>
                    </div>
                    <div class="metric-divider"></div>
                    <div class="metric-item">
                        <div class="metric-value"><span class="stat-number" data-target="5">0</span><span>+</span></div>
                        <div class="metric-label">Stack Utama</div>
                    </div>
                    <div class="metric-divider"></div>
                    <div class="metric-item">
                        <div class="metric-value"><span class="stat-number" data-target="3">0</span><span>+</span></div>
                        <div class="metric-label">Tahun Belajar</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Experience & Education Section -->
    <section id="experience" class="section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-eyebrow">02 / Rekam Jejak</span>
                <h2 class="section-title">Pengalaman, Pendidikan &amp; Prestasi</h2>
                <p class="section-sub">Pengalaman industri, kepemimpinan organisasi, perjalanan akademik, dan pencapaian riset.</p>
            </div>

            <div class="dual-timeline-grid">
                <!-- Column 1: Work Experience + Organization -->
                <div class="timeline-column reveal">
                    <div class="timeline-col-header">
                        <span class="timeline-col-icon"><i class="fas fa-briefcase"></i></span>
                        <h3>Pengalaman Kerja &amp; Industri</h3>
                    </div>

                    <div class="timeline" style="margin-bottom: 2.5rem;">
                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Pengalaman Industri</span>
                            <h4 class="timeline-title">Information Technology Developer</h4>
                            <div class="timeline-org">PT PLN (Persero) UPT Surabaya</div>
                            <p class="timeline-desc">Berperan dalam pengembangan solusi dan sistem teknologi informasi untuk mendukung operasional di lingkungan PT PLN UPT Surabaya.</p>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Pengalaman Industri</span>
                            <h4 class="timeline-title">Front-End Developer</h4>
                            <div class="timeline-org">PT Raja Teknologi Digital</div>
                            <p class="timeline-desc">Mengembangkan antarmuka web yang responsif, modern, dan interaktif sesuai kebutuhan produk digital klien.</p>
                        </div>
                    </div>

                    <div class="timeline-col-header">
                        <span class="timeline-col-icon"><i class="fas fa-users"></i></span>
                        <h3>Organisasi &amp; Kepemimpinan</h3>
                    </div>

                    <div class="timeline">
                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Sekarang</span>
                            <h4 class="timeline-title">Ketua Umum</h4>
                            <div class="timeline-org">Unit Kerohanian Kristen &bull; Telkom University Surabaya</div>
                            <p class="timeline-desc">Memimpin organisasi kerohanian, mengkoordinir pengurus, dan bertanggung jawab atas seluruh kegiatan serta visi misi unit.</p>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">2025 &mdash; 2026</span>
                            <h4 class="timeline-title">Staff Kementerian Agama</h4>
                            <div class="timeline-org">BEM Telkom University Surabaya</div>
                            <p class="timeline-desc">Memfasilitasi kegiatan keagamaan mahasiswa dan menjaga kerukunan antar umat beragama di lingkungan kampus.</p>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">2024 &mdash; 2025</span>
                            <h4 class="timeline-title">Staff Kementerian Luar Negeri</h4>
                            <div class="timeline-org">BEM Telkom University Surabaya</div>
                            <p class="timeline-desc">Menjalin hubungan eksternal BEM dengan institusi lain serta mengelola program kerja kolaborasi dan diplomasi mahasiswa.</p>
                        </div>
                    </div>
                </div>

                <!-- Column 2: Education + Honors & Programs -->
                <div class="timeline-column reveal" style="transition-delay: 0.1s;">
                    <div class="timeline-col-header">
                        <span class="timeline-col-icon"><i class="fas fa-award"></i></span>
                        <h3>Penghargaan &amp; Program</h3>
                    </div>

                    <div class="timeline" style="margin-bottom: 2.5rem;">
                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Konferensi Internasional</span>
                            <h4 class="timeline-title">3rd Outstanding Paper Award</h4>
                            <div class="timeline-org">2nd ICoCSETI (International Conference on Computer Sciences, Engineering, and Technology Innovation)</div>
                            <p class="timeline-desc">Meraih penghargaan 3rd Outstanding Paper bersama Muhammad Adib Kamali dan Philip T. Daely.</p>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Program Talenta Digital</span>
                            <h4 class="timeline-title">IDCamp Participant</h4>
                            <div class="timeline-org">Indosat Ooredoo Hutchison Digital Camp</div>
                            <p class="timeline-desc">Mengikuti program pengembangan talenta digital untuk memperdalam kompetensi pemrograman dan rekayasa perangkat lunak.</p>
                        </div>
                    </div>

                    <div class="timeline-col-header">
                        <span class="timeline-col-icon"><i class="fas fa-user-graduate"></i></span>
                        <h3>Perjalanan Akademik</h3>
                    </div>

                    <div class="timeline">
                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Sekarang</span>
                            <h4 class="timeline-title">Telkom University Surabaya</h4>
                            <div class="timeline-org">Sarjana (S1) &mdash; Teknologi Informasi</div>
                            <p class="timeline-desc">Menempuh pendidikan sarjana di bidang Teknologi Informasi dengan fokus pada rekayasa perangkat lunak, keamanan siber, dan pengembangan web.</p>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Lulus</span>
                            <h4 class="timeline-title">SMAK Setia Bakti Ruteng</h4>
                            <div class="timeline-org">Sekolah Menengah Atas</div>
                            <p class="timeline-desc">Menyelesaikan pendidikan menengah atas dengan fokus pada sains dan matematika.</p>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Lulus</span>
                            <h4 class="timeline-title">SMPK Immaculata Ruteng</h4>
                            <div class="timeline-org">Sekolah Menengah Pertama</div>
                            <p class="timeline-desc">Menyelesaikan pendidikan sekolah menengah pertama.</p>
                        </div>

                        <div class="timeline-item">
                            <span class="timeline-dot"></span>
                            <span class="timeline-date">Lulus</span>
                            <h4 class="timeline-title">SDK Ruteng 5</h4>
                            <div class="timeline-org">Sekolah Dasar</div>
                            <p class="timeline-desc">Menyelesaikan pendidikan sekolah dasar.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-eyebrow">03 / Keahlian</span>
                <h2 class="section-title">Tech Stack &amp; Kompetensi</h2>
                <p class="section-sub">Bahasa pemrograman, framework, dan alat yang saya gunakan untuk membangun produk.</p>
            </div>

            <div class="skills-bento">
                <div class="skill-category-card spotlight-card reveal">
                    <div class="skill-cat-header">
                        <span class="skill-cat-icon"><i class="fas fa-layer-group"></i></span>
                        <div>
                            <h3>Frontend &amp; UI</h3>
                            <p>Antarmuka responsif &amp; interaktif</p>
                        </div>
                    </div>
                    <div class="skill-chips">
                        <span class="skill-chip"><i class="fab fa-html5" style="color: #e34c26;"></i> HTML5</span>
                        <span class="skill-chip"><i class="fab fa-css3-alt" style="color: #264de4;"></i> CSS3</span>
                        <span class="skill-chip"><i class="fab fa-js" style="color: #f0db4f;"></i> JavaScript</span>
                        <span class="skill-chip"><i class="fab fa-react" style="color: #61dafb;"></i> React</span>
                        <span class="skill-chip"><i class="fas fa-wind" style="color: #38bdf8;"></i> Tailwind CSS</span>
                        <span class="skill-chip"><i class="fas fa-code" style="color: #ff2d20;"></i> Blade</span>
                    </div>
                </div>

                <div class="skill-category-card spotlight-card reveal" style="transition-delay: 0.06s;">
                    <div class="skill-cat-header">
                        <span class="skill-cat-icon"><i class="fas fa-server"></i></span>
                        <div>
                            <h3>Backend &amp; Database</h3>
                            <p>Arsitektur server &amp; manajemen data</p>
                        </div>
                    </div>
                    <div class="skill-chips">
                        <span class="skill-chip"><i class="fab fa-laravel" style="color: #ff2d20;"></i> Laravel</span>
                        <span class="skill-chip"><i class="fab fa-php" style="color: #8993be;"></i> PHP</span>
                        <span class="skill-chip"><i class="fab fa-node-js" style="color: #68a063;"></i> Node.js</span>
                        <span class="skill-chip"><i class="fab fa-golang" style="color: #00add8;"></i> Golang</span>
                        <span class="skill-chip"><i class="fas fa-database" style="color: #38bdf8;"></i> MySQL / SQL</span>
                        <span class="skill-chip"><i class="fas fa-hard-drive" style="color: #60a5fa;"></i> SQLite</span>
                    </div>
                </div>

                <div class="skill-category-card spotlight-card reveal" style="transition-delay: 0.12s;">
                    <div class="skill-cat-header">
                        <span class="skill-cat-icon"><i class="fas fa-brain"></i></span>
                        <div>
                            <h3>Data, AI &amp; Mobile</h3>
                            <p>Analisis data, NLP &amp; aplikasi mobile</p>
                        </div>
                    </div>
                    <div class="skill-chips">
                        <span class="skill-chip"><i class="fab fa-python" style="color: #3776ab;"></i> Python</span>
                        <span class="skill-chip"><i class="fas fa-robot" style="color: #a78bfa;"></i> NLP / ML</span>
                        <span class="skill-chip"><i class="fas fa-chart-line" style="color: #34d399;"></i> Data Analysis</span>
                        <span class="skill-chip"><i class="fab fa-android" style="color: #3ddc84;"></i> Android / Mobile</span>
                    </div>
                </div>

                <div class="skill-category-card spotlight-card reveal" style="transition-delay: 0.18s;">
                    <div class="skill-cat-header">
                        <span class="skill-cat-icon"><i class="fas fa-shield-halved"></i></span>
                        <div>
                            <h3>Systems, Security &amp; Tools</h3>
                            <p>Fondasi sistem, keamanan &amp; kolaborasi</p>
                        </div>
                    </div>
                    <div class="skill-chips">
                        <span class="skill-chip"><i class="fas fa-microchip" style="color: #60a5fa;"></i> C / C++</span>
                        <span class="skill-chip"><i class="fas fa-shield-alt" style="color: #22d3ee;"></i> Cybersecurity</span>
                        <span class="skill-chip"><i class="fab fa-git-alt" style="color: #f05032;"></i> Git &amp; GitHub</span>
                        <span class="skill-chip"><i class="fas fa-list-check" style="color: #f472b6;"></i> Project Management</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Projects Section -->
    <section id="projects" class="section">
        <div class="container">
            <div class="section-header-row reveal">
                <div>
                    <span class="section-eyebrow">04 / Karya Pilihan</span>
                    <h2 class="section-title">Proyek Terbaru</h2>
                    <p class="section-sub">Beberapa proyek unggulan yang baru-baru ini saya bangun dan kelola.</p>
                </div>
                <a href="{{ route('projects.index') }}" class="btn btn-outline">
                    <span>Semua Proyek</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            @php
                $getProjectMeta = function($tech) {
                    $lower = strtolower($tech ?? '');
                    if (str_contains($lower, 'mobile') || str_contains($lower, 'android')) {
                        return ['cat' => 'Mobile App', 'icon' => 'fa-mobile-screen-button'];
                    }
                    if (str_contains($lower, 'python') || str_contains($lower, 'nlp') || str_contains($lower, 'data') || str_contains($lower, 'machine learning')) {
                        return ['cat' => 'Data & AI', 'icon' => 'fa-chart-network'];
                    }
                    return ['cat' => 'Web App', 'icon' => 'fa-globe'];
                };
            @endphp

            <div class="project-grid">
                @forelse($projects as $project)
                    @php $meta = $getProjectMeta($project->tech_stack); @endphp
                    <article class="project-card spotlight-card reveal" data-tilt data-tilt-max="4" data-tilt-speed="400" style="transition-delay: {{ $loop->index * 0.08 }}s;">
                        <div class="project-card-top">
                            <span class="project-category">
                                <i class="fas {{ $meta['icon'] === 'fa-chart-network' ? 'fa-brain' : $meta['icon'] }}"></i>
                                {{ $meta['cat'] }}
                            </span>
                            <span class="project-index">0{{ $loop->iteration }}</span>
                        </div>

                        <h3 class="project-title">{{ ucfirst($project->title) }}</h3>
                        <p class="project-desc">{{ Str::limit($project->description, 125) }}</p>

                        <div class="project-tech">
                            @foreach(explode(',', $project->tech_stack ?? '') as $tech)
                                @if(trim($tech) !== '')
                                    <span class="tech-tag">{{ trim($tech) }}</span>
                                @endif
                            @endforeach
                        </div>

                        <div class="project-actions">
                            <button
                                type="button"
                                class="btn btn-ghost btn-sm open-project-modal"
                                data-title="{{ ucfirst($project->title) }}"
                                data-desc="{{ $project->description }}"
                                data-tech="{{ $project->tech_stack }}"
                                data-category="{{ $meta['cat'] }}"
                                data-url="{{ $project->url ?? '#' }}"
                            >
                                <i class="fas fa-expand"></i>
                                <span>Detail</span>
                            </button>

                            @if($project->url && $project->url !== '#')
                                <a href="{{ $project->url }}" class="btn btn-outline btn-sm" target="_blank" rel="noopener noreferrer">
                                    <span>Kunjungi</span>
                                    <i class="fas fa-arrow-up-right-from-square"></i>
                                </a>
                            @else
                                <span class="project-local-badge">Proyek Ini</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="project-card empty-state">
                        <p>Belum ada proyek yang ditampilkan. Jalankan seeder database terlebih dahulu.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
        <div class="container">
            <div class="contact-banner spotlight-card reveal">
                <div class="contact-banner-text">
                    <span class="section-eyebrow">05 / Kontak</span>
                    <h2 class="section-title">Mari Berkolaborasi</h2>
                    <p class="section-sub">
                        Punya ide proyek, peluang magang, atau sekadar ingin berdiskusi tentang teknologi? Saya selalu terbuka untuk terhubung.
                    </p>
                </div>

                <div class="contact-banner-cta">
                    <button type="button" class="btn btn-primary copy-email-btn" data-email="setiawankevin530@gmail.com">
                        <i class="fas fa-copy"></i>
                        <span>Salin Email Saya</span>
                    </button>
                    <a href="mailto:setiawankevin530@gmail.com" class="btn btn-outline">
                        <i class="fas fa-envelope"></i>
                        <span>Kirim Email</span>
                    </a>
                </div>
            </div>

            <div class="contact-grid reveal" style="transition-delay: 0.1s;">
                <a href="mailto:setiawankevin530@gmail.com" class="contact-card spotlight-card">
                    <div class="contact-card-icon" style="--icon-color: #6366f1;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-card-body">
                        <span class="contact-label">Email</span>
                        <span class="contact-value">setiawankevin530@gmail.com</span>
                    </div>
                    <i class="fas fa-arrow-up-right-from-square contact-arrow"></i>
                </a>

                <a href="https://wa.me/6282236039191" target="_blank" rel="noopener noreferrer" class="contact-card spotlight-card">
                    <div class="contact-card-icon" style="--icon-color: #25d366;">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="contact-card-body">
                        <span class="contact-label">WhatsApp</span>
                        <span class="contact-value">+62 822-3603-9191</span>
                    </div>
                    <i class="fas fa-arrow-up-right-from-square contact-arrow"></i>
                </a>

                <a href="https://www.linkedin.com/in/kevin-imanuel-setiawan-5b9a46295/" target="_blank" rel="noopener noreferrer" class="contact-card spotlight-card">
                    <div class="contact-card-icon" style="--icon-color: #0a66c2;">
                        <i class="fab fa-linkedin-in"></i>
                    </div>
                    <div class="contact-card-body">
                        <span class="contact-label">LinkedIn</span>
                        <span class="contact-value">Kevin Imanuel Setiawan</span>
                    </div>
                    <i class="fas fa-arrow-up-right-from-square contact-arrow"></i>
                </a>

                <a href="https://instagram.com/kevinnstwn" target="_blank" rel="noopener noreferrer" class="contact-card spotlight-card">
                    <div class="contact-card-icon" style="--icon-color: #e1306c;">
                        <i class="fab fa-instagram"></i>
                    </div>
                    <div class="contact-card-body">
                        <span class="contact-label">Instagram</span>
                        <span class="contact-value">@kevinnstwn</span>
                    </div>
                    <i class="fas fa-arrow-up-right-from-square contact-arrow"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
