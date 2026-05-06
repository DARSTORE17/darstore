document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.site-nav');

    if (toggle && nav) {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        nav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                nav.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    const themeMenu = document.querySelector('.theme-menu');
    const themeToggle = document.querySelector('[data-theme-toggle]');
    const themeIcon = document.querySelector('[data-theme-current-icon]');
    const themeOptions = document.querySelectorAll('[data-theme-option]');
    const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
    const themeIcons = {
        light: '☀',
        dark: '☾',
        system: '◐',
    };

    const storedTheme = () => {
        try {
            return localStorage.getItem('mzizima-theme') || 'system';
        } catch (error) {
            return 'system';
        }
    };

    const saveTheme = (theme) => {
        try {
            localStorage.setItem('mzizima-theme', theme);
        } catch (error) {
            return false;
        }

        return true;
    };

    const setTheme = (theme) => {
        if (theme === 'light' || theme === 'dark') {
            document.documentElement.dataset.theme = theme;
            saveTheme(theme);
        } else {
            document.documentElement.removeAttribute('data-theme');
            saveTheme('system');
        }

        if (themeIcon) {
            themeIcon.textContent = themeIcons[theme] || (systemTheme.matches ? themeIcons.dark : themeIcons.light);
        }

        themeOptions.forEach((option) => {
            option.classList.toggle('active', option.dataset.themeOption === theme);
        });
    };

    if (themeMenu && themeToggle && themeOptions.length) {
        setTheme(storedTheme());

        themeToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = themeMenu.classList.toggle('open');
            themeToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        themeOptions.forEach((option) => {
            option.addEventListener('click', () => {
                setTheme(option.dataset.themeOption);
                themeMenu.classList.remove('open');
                themeToggle.setAttribute('aria-expanded', 'false');
            });
        });

        document.addEventListener('click', (event) => {
            if (!themeMenu.contains(event.target)) {
                themeMenu.classList.remove('open');
                themeToggle.setAttribute('aria-expanded', 'false');
            }
        });

        systemTheme.addEventListener('change', () => {
            if (storedTheme() === 'system') {
                setTheme('system');
            }
        });
    }

    let activeOverlay = null;

    const closeOverlay = () => {
        if (!activeOverlay) {
            return;
        }

        activeOverlay.remove();
        activeOverlay = null;
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-lightbox]').forEach((item) => {
        item.addEventListener('click', (event) => {
            event.preventDefault();
            closeOverlay();

            const overlay = document.createElement('div');
            overlay.style.cssText = 'position:fixed;inset:0;background:rgba(20,32,32,.74);display:grid;place-items:center;padding:2rem;z-index:1000;';
            const mediaType = item.dataset.type;
            const panel = document.createElement('div');
            panel.style.cssText = 'position:relative;max-width:min(1080px,100%);width:100%;display:grid;gap:1rem;justify-items:center;';
            const close = document.createElement('button');
            close.type = 'button';
            close.textContent = 'Close';
            close.setAttribute('aria-label', 'Close media viewer');
            close.style.cssText = 'justify-self:end;background:#fff;color:#1a2a2a;padding:.8rem 1rem;border-radius:999px;border:0;font:inherit;font-weight:600;';

            panel.appendChild(close);

            if (mediaType === 'video') {
                const video = document.createElement('video');
                video.src = item.href;
                video.controls = true;
                video.autoplay = true;
                video.style.maxWidth = 'min(960px, 100%)';
                video.style.maxHeight = '85vh';
                video.style.borderRadius = '20px';
                panel.appendChild(video);
            } else {
                const image = document.createElement('img');
                image.src = item.href;
                image.alt = item.dataset.title || 'Gallery item';
                image.style.maxWidth = 'min(960px, 100%)';
                image.style.maxHeight = '85vh';
                image.style.borderRadius = '20px';
                panel.appendChild(image);
            }

            close.addEventListener('click', closeOverlay);
            overlay.addEventListener('click', (overlayEvent) => {
                if (overlayEvent.target === overlay) {
                    closeOverlay();
                }
            });

            document.body.appendChild(overlay);
            overlay.appendChild(panel);
            document.body.style.overflow = 'hidden';
            activeOverlay = overlay;
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeOverlay();
        }
    });

    const filterButtons = document.querySelectorAll('[data-gallery-filter]');
    const galleryCards = document.querySelectorAll('[data-gallery-grid] [data-category]');

    if (filterButtons.length && galleryCards.length) {
        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const filter = button.dataset.galleryFilter;
                filterButtons.forEach((item) => item.classList.remove('active'));
                button.classList.add('active');

                galleryCards.forEach((card) => {
                    const matches = filter === 'all' || card.dataset.category === filter;
                    card.style.display = matches ? '' : 'none';
                });
            });
        });
    }

    const revealItems = document.querySelectorAll('[data-reveal]');

    if (revealItems.length) {
        revealItems.forEach((item, index) => {
            item.style.transitionDelay = `${Math.min(index % 4, 3) * 90}ms`;
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.18,
            rootMargin: '0px 0px -40px 0px',
        });

        revealItems.forEach((item) => observer.observe(item));
    }

    const scrollTopButton = document.querySelector('[data-scroll-top]');

    if (scrollTopButton) {
        const toggleScrollTop = () => {
            scrollTopButton.classList.toggle('is-visible', window.scrollY > 420);
        };

        toggleScrollTop();
        window.addEventListener('scroll', toggleScrollTop, { passive: true });
        scrollTopButton.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});
