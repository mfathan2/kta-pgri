// Tunggu hingga seluruh DOM dimuat
document.addEventListener('DOMContentLoaded', function() {

    // --- Dark Mode Toggle ---
    // Temukan semua tombol toggle (desktop dan mobile)
    const darkModeToggles = document.querySelectorAll('[id^="darkModeToggle"]');

    // Fungsi untuk toggle kelas 'dark' dan simpan ke localStorage
function toggleDarkMode() {
    const html = document.documentElement;
    const isDark = html.classList.toggle('dark');

    // Simpan sebagai string
    localStorage.setItem('darkMode', isDark ? 'true' : 'false');
    // Also keep Filament-compatible 'theme' key in sync so Filament panel JS picks it up
    try {
        // Filament stores theme as 'dark'|'light'|'system'
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        // Dispatch a global event Filament listens for
        window.dispatchEvent(new CustomEvent('theme-changed', { detail: isDark ? 'dark' : 'light' }));
    } catch (e) {
        // ignore storage errors (e.g., disabled)
        console.warn('[app.js] failed to sync Filament theme key', e);
    }

    // Update icons (use sync helper to set both class and inline style)
    syncDarkToggleIcons();
}

// Ensure icons are always in the correct state (both class and inline style)
function syncDarkToggleIcons() {
    const isDark = document.documentElement.classList.contains('dark');
    document.querySelectorAll('[id^="darkModeToggle"]').forEach(btn => {
        const moon = btn.querySelector('.fa-moon');
        const sun = btn.querySelector('.fa-sun');

        if (moon) {
            // Tailwind class
            moon.classList.toggle('hidden', isDark);
            // Inline style to be extra-robust
            moon.style.display = isDark ? 'none' : '';
        }
        if (sun) {
            sun.classList.toggle('hidden', !isDark);
            sun.style.display = isDark ? '' : 'none';
        }
    });
}

    // Pasang event listener yang sama ke semua tombol toggle yang ditemukan
    darkModeToggles.forEach(toggle => {
        toggle.addEventListener('click', toggleDarkMode);
    });

    // Ensure icons reflect the initial mode immediately
    syncDarkToggleIcons();

    // --- Mobile Menu Toggle ---
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // --- Smooth Scrolling untuk Navigasi ---
    const navLinks = document.querySelectorAll('a[href^="#"]');
    navLinks.forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href && href !== '#') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    if (mobileMenu) {
                        mobileMenu.classList.add('hidden');
                    }
                }
            }
        });
    });

    // --- Sorot Navigasi Aktif ---
    const sections = document.querySelectorAll('section[id]');
    const navLinksForHighlighting = document.querySelectorAll('.nav-link');

    function updateActiveNavLink() {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (window.scrollY >= (sectionTop - 200)) {
                current = section.getAttribute('id');
            }
        });

        navLinksForHighlighting.forEach(link => {
            link.classList.remove('text-primary-600', 'dark:text-primary-400', 'bg-primary-50', 'dark:bg-primary-900/20');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('text-primary-600', 'dark:text-primary-400', 'bg-primary-50', 'dark:bg-primary-900/20');
            }
        });
    }

    if (sections.length > 0 && navLinksForHighlighting.length > 0) {
        window.addEventListener('scroll', updateActiveNavLink);
        updateActiveNavLink();
    }

    // --- Tombol Kembali ke Atas ---
    const backToTopButton = document.getElementById('backToTop');

    if (backToTopButton) {
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('hidden');
            } else {
                backToTopButton.classList.add('hidden');
            }
        });

        backToTopButton.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // --- Animasi Counter (khusus halaman home) ---
    const counters = document.querySelectorAll('.counter');

    if (counters.length > 0) {
        const speed = 200;
        const countUp = (counter) => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const increment = target / speed;
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(() => countUp(counter), 10);
            } else {
                counter.innerText = target.toLocaleString('id-ID');
            }
        };
        const observerOptions = { threshold: 0.5, rootMargin: '0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    countUp(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        counters.forEach(counter => observer.observe(counter));
    }

    // --- Tambahkan animasi loading untuk gambar ---
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('load', function() {
            this.classList.add('animate-fade-in');
        });
    });
    // --- User Menu Dropdown ---
    function initUserMenuDropdown() {
        const userMenuButton = document.getElementById('userMenuButton');
        const userMenu = document.getElementById('userMenu');
        if (userMenuButton && userMenu && !userMenuButton.hasAttribute('data-menu-initialized')) {
            userMenuButton.setAttribute('data-menu-initialized', 'true');
            userMenuButton.addEventListener('click', function(e) {
                e.stopPropagation();
                userMenu.classList.toggle('hidden');
            });
            // Close menu when clicking outside
            document.addEventListener('click', function(event) {
                if (!userMenuButton.contains(event.target) && !userMenu.contains(event.target)) {
                    userMenu.classList.add('hidden');
                }
            });
            // Prevent menu from closing when clicking inside it
            userMenu.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }
    }
    initUserMenuDropdown();
    // Untuk Livewire navigasi (jika pakai Livewire)
    document.addEventListener('livewire:navigated', initUserMenuDropdown);
});
