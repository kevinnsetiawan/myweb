document.addEventListener('DOMContentLoaded', () => {
    /* ===== MOBILE MENU ===== */
    const menuBtn = document.getElementById('mobile-menu-btn');
    const navList = document.getElementById('nav-list');
    if (menuBtn && navList) {
        menuBtn.addEventListener('click', () => {
            const isOpen = navList.classList.toggle('active');
            menuBtn.setAttribute('aria-expanded', String(isOpen));
            menuBtn.innerHTML = isOpen ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });

        navList.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navList.classList.remove('active');
                menuBtn.setAttribute('aria-expanded', 'false');
                menuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });
    }

    /* ===== HEADER SCROLL & PROGRESS ===== */
    const header = document.getElementById('site-header');
    const progressBar = document.getElementById('scroll-progress');
    const backToTop = document.getElementById('back-to-top');

    const onScroll = () => {
        const y = window.scrollY;
        if (header) header.classList.toggle('scrolled', y > 24);
        if (backToTop) backToTop.classList.toggle('show', y > 480);

        if (progressBar) {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const pct = docHeight > 0 ? (y / docHeight) * 100 : 0;
            progressBar.style.width = `${pct}%`;
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ===== SCROLL SPY (HOME PAGE) ===== */
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    if (sections.length && navLinks.length) {
        const spyObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const id = entry.target.getAttribute('id');
                navLinks.forEach(link => {
                    const href = link.getAttribute('href') || '';
                    if (href === `#${id}` || (id === 'home' && href.endsWith('/'))) {
                        navLinks.forEach(l => l.classList.remove('active'));
                        link.classList.add('active');
                    }
                });
            });
        }, { threshold: 0.35 });

        sections.forEach(sec => spyObserver.observe(sec));
    }

    /* ===== THEME TOGGLE ===== */
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = themeToggle?.querySelector('i');

    const syncThemeIcon = () => {
        if (!themeIcon) return;
        const isLight = document.documentElement.classList.contains('light-theme');
        themeIcon.className = isLight ? 'fas fa-sun' : 'fas fa-moon';
    };

    syncThemeIcon();

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const isLight = document.documentElement.classList.toggle('light-theme');
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            syncThemeIcon();
        });
    }

    /* ===== SPOTLIGHT HOVER EFFECT ===== */
    document.querySelectorAll('.spotlight-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);
        });
    });

    /* ===== TYPING EFFECT ===== */
    const typingEl = document.querySelector('.typing-text');
    if (typingEl) {
        let words = ['Full-Stack Web Developer'];
        try {
            words = JSON.parse(typingEl.dataset.words || '["Full-Stack Web Developer"]');
        } catch (_) {}

        let wordIndex = 0;
        let charIndex = words[0].length;
        let deleting = true;

        const tick = () => {
            const current = words[wordIndex];
            typingEl.textContent = current.substring(0, charIndex);

            if (!deleting && charIndex < current.length) {
                charIndex++;
                setTimeout(tick, 65);
            } else if (deleting && charIndex > 0) {
                charIndex--;
                setTimeout(tick, 35);
            } else {
                deleting = !deleting;
                if (!deleting) {
                    wordIndex = (wordIndex + 1) % words.length;
                    setTimeout(tick, 260);
                } else {
                    setTimeout(tick, 1800);
                }
            }
        };

        setTimeout(tick, 1800);
    }

    /* ===== COUNTER ANIMATION ===== */
    const counters = document.querySelectorAll('.stat-number');
    if (counters.length) {
        const animateCounter = (el) => {
            if (el.dataset.animated) return;
            el.dataset.animated = 'true';
            const target = parseInt(el.dataset.target, 10) || 0;
            const duration = 1400;
            const start = performance.now();

            const step = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(eased * target);
                if (progress < 1) requestAnimationFrame(step);
                else el.textContent = target;
            };

            requestAnimationFrame(step);
        };

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });

        counters.forEach(c => counterObserver.observe(c));
    }

    /* ===== SCROLL REVEAL ===== */
    const reveals = document.querySelectorAll('.reveal');
    if (reveals.length) {
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

        reveals.forEach(el => revealObserver.observe(el));
    }

    /* ===== PARALLAX TILT ===== */
    if (window.innerWidth > 768 && typeof VanillaTilt !== 'undefined') {
        VanillaTilt.init(document.querySelectorAll('[data-tilt]'), {
            max: 5,
            speed: 400,
            glare: true,
            'max-glare': 0.08,
        });
    }

    /* ===== PROJECTS FILTER & SEARCH ===== */
    const filterBtns = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('project-search');
    const projectCards = document.querySelectorAll('#projects-grid .project-card[data-category]');
    const emptyFilter = document.getElementById('projects-empty-filter');

    if (projectCards.length && (filterBtns.length || searchInput)) {
        let activeFilter = 'all';
        let query = '';

        const applyProjectFilters = () => {
            let visibleCount = 0;
            projectCards.forEach(card => {
                const matchCategory = activeFilter === 'all' || card.dataset.category === activeFilter;
                const matchSearch = !query || (card.dataset.search || '').includes(query);
                const show = matchCategory && matchSearch;
                card.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            if (emptyFilter) {
                emptyFilter.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        };

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeFilter = btn.dataset.filter || 'all';
                applyProjectFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                query = e.target.value.trim().toLowerCase();
                applyProjectFilters();
            });
        }
    }

    /* ===== TOAST HELPER ===== */
    const toast = document.getElementById('toast');
    let toastTimer = null;
    const showToast = (message) => {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('show'), 2600);
    };

    /* ===== COPY EMAIL BUTTON ===== */
    document.querySelectorAll('.copy-email-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            const email = btn.dataset.email || 'setiawankevin530@gmail.com';
            try {
                await navigator.clipboard.writeText(email);
                showToast(`Email disalin: ${email}`);
            } catch (_) {
                showToast(email);
            }
        });
    });

    /* ===== PROJECT QUICK-VIEW MODAL ===== */
    const modal = document.getElementById('project-modal');
    const modalTitle = document.getElementById('modal-title');
    const modalDesc = document.getElementById('modal-desc');
    const modalCat = document.getElementById('modal-category');
    const modalTech = document.getElementById('modal-tech');
    const modalUrl = document.getElementById('modal-url');

    const closeModal = () => {
        if (!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    if (modal) {
        document.querySelectorAll('.open-project-modal').forEach(btn => {
            btn.addEventListener('click', () => {
                modalTitle.textContent = btn.dataset.title || '';
                modalDesc.textContent = btn.dataset.desc || '';
                modalCat.textContent = btn.dataset.category || 'Proyek';

                const techList = (btn.dataset.tech || '')
                    .split(',')
                    .map(t => t.trim())
                    .filter(Boolean);

                modalTech.innerHTML = techList
                    .map(t => `<span class="tech-tag">${t}</span>`)
                    .join('');

                const url = btn.dataset.url || '#';
                if (url === '#' || !url) {
                    modalUrl.style.display = 'none';
                } else {
                    modalUrl.style.display = 'inline-flex';
                    modalUrl.href = url;
                }

                modal.classList.add('open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            });
        });

        document.getElementById('modal-close')?.addEventListener('click', closeModal);
        document.getElementById('modal-close-btn')?.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
        });
    }
});
