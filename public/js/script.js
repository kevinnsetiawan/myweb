document.addEventListener('DOMContentLoaded', () => {

    /* ===== PRELOADER ===== */
    const preloader = document.getElementById('preloader');
    if (preloader) {
        window.addEventListener('load', () => preloader.classList.add('hidden'));
        setTimeout(() => preloader.classList.add('hidden'), 2000);
    }

    /* ===== CUSTOM CURSOR ===== */
    const dot = document.querySelector('.cursor-dot');
    const ring = document.querySelector('.cursor-ring');
    let mouseX = 0, mouseY = 0;
    let ringX = 0, ringY = 0;

    if (dot && ring && window.innerWidth > 768) {
        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
            dot.style.left = mouseX + 'px';
            dot.style.top = mouseY + 'px';
        });

        const animateRing = () => {
            ringX += (mouseX - ringX) * 0.1;
            ringY += (mouseY - ringY) * 0.1;
            ring.style.left = ringX + 'px';
            ring.style.top = ringY + 'px';
            requestAnimationFrame(animateRing);
        };
        animateRing();

        document.querySelectorAll('a, button, .card, .glass-card, .project-card, .contact-card, .stat-card, .skill-item').forEach(el => {
            el.addEventListener('mouseenter', () => { dot.classList.add('hover'); ring.classList.add('hover'); });
            el.addEventListener('mouseleave', () => { dot.classList.remove('hover'); ring.classList.remove('hover'); });
        });
    }

    /* ===== MOBILE MENU ===== */
    const menuBtn = document.querySelector('.mobile-menu-btn');
    const navList = document.querySelector('.nav-list');
    if (menuBtn && navList) {
        menuBtn.addEventListener('click', () => {
            navList.classList.toggle('active');
            menuBtn.classList.toggle('active');
            menuBtn.innerHTML = navList.classList.contains('active')
                ? '<i class="fas fa-times"></i>'
                : '<i class="fas fa-bars"></i>';
        });
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navList.classList.remove('active');
                menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });
    }

    /* ===== HEADER SCROLL ===== */
    const header = document.querySelector('.header');
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const y = window.scrollY;
        header.classList.toggle('scrolled', y > 50);
        lastScroll = y;
    });

    /* ===== SCROLL SPY ===== */
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    const spyScroll = () => {
        let current = '';
        sections.forEach(s => {
            const top = s.offsetTop - 150;
            if (window.scrollY >= top) current = s.getAttribute('id');
        });
        navLinks.forEach(l => {
            l.classList.toggle('active', l.getAttribute('href') === '#' + current);
        });
    };
    if (sections.length && navLinks.length) window.addEventListener('scroll', spyScroll);

    /* ===== TYPING EFFECT ===== */
    const el = document.querySelector('.typing-text');
    if (el) {
        const words = JSON.parse(el.dataset.words || '["Kevin Setiawan"]');
        let wi = 0, ci = 0, del = false;
        const type = () => {
            el.textContent = words[wi].substring(0, ci);
            if (!del && ci < words[wi].length) { ci++; setTimeout(type, 80); }
            else if (del && ci > 0) { ci--; setTimeout(type, 40); }
            else {
                del = !del;
                if (!del) wi = (wi + 1) % words.length;
                setTimeout(type, del ? 200 : 1200);
            }
        };
        type();
    }

    /* ===== COUNTER ANIMATION ===== */
    const counters = document.querySelectorAll('.stat-number');
    const animateCounter = (el) => {
        if (el.dataset.animated) return;
        el.dataset.animated = 'true';
        const target = parseInt(el.dataset.target) || 0;
        const suffix = el.querySelector('.suffix');
        const dur = 2000;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min((now - start) / dur, 1);
            const eased = 1 - Math.pow(1 - p, 3);
            const val = Math.floor(eased * target);
            if (suffix) {
                el.childNodes[0].textContent = val;
            } else {
                el.textContent = val;
            }
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { animateCounter(e.target); counterObserver.unobserve(e.target); } });
    }, { threshold: 0.5 });
    counters.forEach(c => counterObserver.observe(c));

    /* ===== SCROLL REVEAL ===== */
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('active'); revealObserver.unobserve(e.target); } });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale').forEach(el => revealObserver.observe(el));

    /* ===== SKILL BARS ===== */
    const skillObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                const bar = e.target;
                if (!bar.dataset.animated) {
                    bar.dataset.animated = 'true';
                    bar.style.width = bar.dataset.width || '0%';
                }
                skillObserver.unobserve(bar);
            }
        });
    }, { threshold: 0.3 });
    document.querySelectorAll('.skill-fill').forEach(el => skillObserver.observe(el));

    /* ===== PROJECT FILTER ===== */
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');
    if (filterBtns.length && projectCards.length) {
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const f = btn.dataset.filter || 'all';
                projectCards.forEach(card => {
                    if (f === 'all' || card.dataset.category === f) {
                        card.style.display = '';
                        card.style.animation = 'none';
                        requestAnimationFrame(() => { card.style.animation = 'fadeIn 0.4s ease forwards'; });
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }

    /* ===== SCROLL PROGRESS ===== */
    const pb = document.getElementById('scroll-progress');
    if (pb) {
        window.addEventListener('scroll', () => {
            const s = window.scrollY;
            const d = document.documentElement.scrollHeight - window.innerHeight;
            pb.style.width = (s / d) * 100 + '%';
        });
    }

    /* ===== BACK TO TOP ===== */
    const btt = document.getElementById('back-to-top');
    if (btt) {
        window.addEventListener('scroll', () => btt.classList.toggle('show', window.scrollY > 500));
        btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    /* ===== THEME TOGGLE ===== */
    const tt = document.getElementById('theme-toggle');
    const tIcon = tt?.querySelector('i');
    if (tt) {
        const dark = localStorage.getItem('theme') !== 'light';
        if (!dark) {
            document.documentElement.classList.add('light-theme');
            if (tIcon) tIcon.className = 'fas fa-sun';
        }
        tt.addEventListener('click', () => {
            const light = document.documentElement.classList.toggle('light-theme');
            if (tIcon) tIcon.className = light ? 'fas fa-sun' : 'fas fa-moon';
            localStorage.setItem('theme', light ? 'light' : 'dark');
        });
    }

    /* ===== PARALLAX TILT ON GLASS CARDS ===== */
    if (window.innerWidth > 768 && typeof VanillaTilt !== 'undefined') {
        VanillaTilt.init(document.querySelectorAll('.glass-card, .project-card, .stat-card'), {
            max: 8,
            speed: 400,
            glare: true,
            'max-glare': 0.1,
            scale: 1.02,
        });
    }

    /* ===== MAGNETIC BUTTONS ===== */
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('mousemove', (e) => {
            if (window.innerWidth <= 768) return;
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            btn.style.transform = `translate(${x * 0.3}px, ${y * 0.3}px)`;
        });
        btn.addEventListener('mouseleave', () => {
            btn.style.transform = '';
        });
    });

    /* ===== HERO GEOMETRIC SHAPES PARALLAX ===== */
    const heroShapes = document.querySelector('.hero-bg-shapes');
    if (heroShapes) {
        document.addEventListener('mousemove', (e) => {
            const x = (e.clientX / window.innerWidth - 0.5) * 20;
            const y = (e.clientY / window.innerHeight - 0.5) * 20;
            heroShapes.style.transform = `translate(${x}px, ${y}px)`;
        });
    }

    /* ===== TIMELINE STAGGER ===== */
    const timelineObserver = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.style.opacity = '1';
                e.target.style.transform = 'translateX(0)';
                timelineObserver.unobserve(e.target);
            }
        });
    }, { threshold: 0.15 });
    document.querySelectorAll('.timeline-item').forEach((item, i) => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-20px)';
        item.style.transition = `all 0.6s cubic-bezier(0.22, 1, 0.36, 1) ${i * 0.15}s`;
        timelineObserver.observe(item);
    });

    /* ===== CANVAS PARTICLES (3D-ish) ===== */
    const canvas = document.getElementById('particle-canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let particles = [], w, h;
        const resize = () => { w = canvas.width = window.innerWidth; h = canvas.height = window.innerHeight; };
        window.addEventListener('resize', resize);
        resize();

        const count = Math.min(60, Math.floor((w * h) / 20000));
        const isLight = () => document.documentElement.classList.contains('light-theme');

        class Particle {
            constructor() { this.reset(); }
            reset() {
                this.x = Math.random() * w;
                this.y = Math.random() * h;
                this.z = Math.random() * 300;
                this.vx = (Math.random() - 0.5) * 0.6;
                this.vy = (Math.random() - 0.5) * 0.6;
                this.vz = (Math.random() - 0.5) * 0.3;
                this.r = Math.random() * 2.5 + 1;
                this.alpha = Math.random() * 0.4 + 0.1;
                this.shape = Math.random() > 0.7 ? 'triangle' : 'circle';
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;
                this.z += this.vz;
                if (this.x < 0 || this.x > w) this.vx *= -1;
                if (this.y < 0 || this.y > h) this.vy *= -1;
                if (this.z < 0 || this.z > 300) this.vz *= -1;
            }
            draw() {
                const scale = 1 + this.z / 600;
                const alpha = this.alpha * (1 - this.z / 400);
                const color = isLight() ? `rgba(2, 132, 199, ${alpha})` : `rgba(56, 189, 248, ${alpha})`;

                ctx.save();
                ctx.translate(this.x, this.y);
                ctx.scale(scale, scale);

                if (this.shape === 'triangle') {
                    ctx.beginPath();
                    const s = this.r * 3;
                    ctx.moveTo(0, -s);
                    ctx.lineTo(-s * 0.866, s * 0.5);
                    ctx.lineTo(s * 0.866, s * 0.5);
                    ctx.closePath();
                    ctx.fillStyle = color;
                    ctx.fill();
                } else {
                    ctx.beginPath();
                    ctx.arc(0, 0, this.r, 0, Math.PI * 2);
                    ctx.fillStyle = color;
                    ctx.fill();
                }
                ctx.restore();
            }
        }

        for (let i = 0; i < count; i++) particles.push(new Particle());

        let mouse = { x: null, y: null };
        document.addEventListener('mousemove', (e) => { mouse.x = e.clientX; mouse.y = e.clientY; });

        const animate = () => {
            ctx.clearRect(0, 0, w, h);
            for (let p of particles) { p.update(); p.draw(); }

            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 150) {
                        const a = (1 - dist / 150) * 0.25;
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = isLight() ? `rgba(2, 132, 199, ${a})` : `rgba(56, 189, 248, ${a})`;
                        ctx.lineWidth = 0.8;
                        ctx.stroke();
                    }
                }
            }

            if (mouse.x !== null) {
                for (let p of particles) {
                    const dx = p.x - mouse.x;
                    const dy = p.y - mouse.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 180) {
                        const a = (1 - dist / 180) * 0.35;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(mouse.x, mouse.y);
                        ctx.strokeStyle = isLight() ? `rgba(2, 132, 199, ${a})` : `rgba(129, 140, 248, ${a})`;
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animate);
        };
        animate();
    }

});
