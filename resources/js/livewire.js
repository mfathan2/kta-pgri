document.addEventListener('livewire:navigating', () => {
    // Hitung waktu mulai
    window.ktaNavigateStart = performance.now();
    console.log('Navigation started');
});

document.addEventListener('livewire:navigated', () => {
    // Setup menu mobile
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            const expanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
            mobileMenuButton.setAttribute('aria-expanded', !expanded);
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Dark Mode Toggle
    const darkModeToggles = document.querySelectorAll('[id^="darkModeToggle"]');
    darkModeToggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            const html = document.documentElement;
            const isDark = html.classList.toggle('dark');
            localStorage.setItem('darkMode', isDark);

            // Update icons
            document.querySelectorAll('.fa-moon').forEach(icon => {
                icon.classList.toggle('hidden', isDark);
            });
            document.querySelectorAll('.fa-sun').forEach(icon => {
                icon.classList.toggle('hidden', !isDark);
            });
        });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth'
                });

                // Update nav links active state
                document.querySelectorAll('.nav-link').forEach(link => {
                    link.classList.remove('text-primary-600', 'bg-primary-50', 'dark:text-primary-400', 'dark:bg-primary-900/20');
                    link.classList.add('text-gray-700', 'dark:text-gray-300');
                });
                this.classList.remove('text-gray-700', 'dark:text-gray-300');
                this.classList.add('text-primary-600', 'bg-primary-50', 'dark:text-primary-400', 'dark:bg-primary-900/20');
            }
        });
    });

    // Counter animation
    const counters = document.querySelectorAll('.counter');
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

    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                countUp(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    counters.forEach(counter => {
        observer.observe(counter);
    });

    // Hitung waktu selesai navigasi
    const navigationTime = performance.now() - window.ktaNavigateStart;
    console.log(`Navigation completed in ${navigationTime}ms`);
});
