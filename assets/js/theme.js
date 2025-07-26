document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        lucide.createIcons();
    }

    const themeToggle = document.getElementById('theme-toggle');
    const root = document.documentElement;
    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
    }
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(current);
        });
        const saved = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        applyTheme(saved);
    }

    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenuCloseBtn = document.getElementById('mobile-menu-close-btn');
    const mobileNavDrawer = document.getElementById('mobile-nav-drawer');
    if (mobileMenuBtn && mobileNavDrawer) {
        mobileMenuBtn.addEventListener('click', () => mobileNavDrawer.classList.add('is-open'));
        if (mobileMenuCloseBtn) {
            mobileMenuCloseBtn.addEventListener('click', () => mobileNavDrawer.classList.remove('is-open'));
        }
    }

    const backToTopBtn = document.getElementById('back-to-top');
    if (backToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 600) {
                backToTopBtn.classList.add('visible');
            } else {
                backToTopBtn.classList.remove('visible');
            }
        });
        backToTopBtn.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    const searchContainer = document.getElementById('search-container');
    const searchToggleBtn = document.getElementById('search-toggle-btn');
    const searchInput = document.getElementById('search-input');
    const desktopNav = document.querySelector('.desktop-nav');
    if (searchToggleBtn && searchContainer) {
        const searchIcon = searchToggleBtn.querySelector('.search-icon');
        const closeIcon = searchToggleBtn.querySelector('.close-icon');
        function toggleSearch(active) {
            if (active) {
                searchContainer.classList.add('active');
                searchInput.focus();
                searchIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
                if (desktopNav) desktopNav.style.transform = 'translateX(calc(-50% - 110px))';
            } else {
                searchContainer.classList.remove('active');
                searchIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
                if (desktopNav) desktopNav.style.transform = 'translateX(-50%)';
            }
        }
        searchToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const active = searchContainer.classList.contains('active');
            if (active && searchInput.value === '') {
                toggleSearch(false);
            } else if (!active) {
                toggleSearch(true);
            }
        });
        document.addEventListener('click', (e) => {
            if (!searchContainer.contains(e.target)) {
                toggleSearch(false);
            }
        });
    }

    const counters = document.querySelectorAll('.stat-counter');
    if (counters.length) {
        const speed = 200;
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const update = () => {
                        const target = +counter.getAttribute('data-target');
                        const count = +counter.innerText.replace(/,/g, '');
                        const inc = target / speed;
                        if (count < target) {
                            counter.innerText = Math.ceil(count + inc);
                            setTimeout(update, 10);
                        } else {
                            counter.innerText = target.toLocaleString();
                        }
                    };
                    update();
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach(counter => observer.observe(counter));
    }
});
