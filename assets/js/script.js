document.addEventListener('DOMContentLoaded', function () {

    // ── Scroll Progress Bar ──
    const progressBar = document.getElementById('scroll-progress');
    if (progressBar) {
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;
            progressBar.style.width = scrollPercent + '%';
        });
    }

    // ── Navbar Scroll Effect ──
    const navbar = document.querySelector('.navbar');
    const navBrand = document.querySelector('.navbar .nav-brand');
    const navLinks = document.querySelectorAll('.navbar .nav-link-item');
    const navToggle = document.querySelector('.navbar .nav-toggle');

    function updateNavbar() {
        if (!navbar) return;

        if (window.scrollY > 50) {
            // Scrolled: Navy Blue with Gold accents
            navbar.classList.add('bg-navy/95', 'backdrop-blur-xl', 'shadow-2xl', 'border-b', 'border-gold/20');
            navbar.classList.remove('bg-white/95', 'backdrop-blur-md', 'shadow-md', 'py-5');
            navbar.classList.add('py-3');

            if (navBrand) {
                navBrand.classList.remove('text-navy');
                navBrand.classList.add('text-white');
            }
            navLinks.forEach(el => {
                el.classList.remove('text-slate-700', 'text-white/90');
                el.classList.add('text-gold');
            });
            if (navToggle) {
                navToggle.classList.remove('text-navy');
                navToggle.classList.add('text-white');
            }
        } else {
            // Top: transparent
            navbar.classList.remove('bg-navy/95', 'backdrop-blur-xl', 'shadow-2xl', 'border-b', 'border-gold/20', 'py-3');
            navbar.classList.add('py-5');

            if (navBrand) {
                navBrand.classList.remove('text-navy');
                navBrand.classList.add('text-white');
            }
            navLinks.forEach(el => {
                el.classList.remove('text-gold', 'text-slate-700');
                el.classList.add('text-white/90');
            });
            if (navToggle) {
                navToggle.classList.remove('text-navy');
                navToggle.classList.add('text-white');
            }
        }
    }

    if (navbar) {
        window.addEventListener('scroll', updateNavbar);
        window.addEventListener('resize', updateNavbar);
        updateNavbar();
    }

    // ── Counter Animation ──
    const counters = document.querySelectorAll('.counter-value');
    if (counters.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const target = parseInt(el.getAttribute('data-target'));
                    const duration = 2000;
                    const step = target / (duration / 16);
                    let current = 0;

                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            el.textContent = target + (el.getAttribute('data-suffix') || '');
                            clearInterval(timer);
                        } else {
                            el.textContent = Math.floor(current) + (el.getAttribute('data-suffix') || '');
                        }
                    }, 16);

                    observer.unobserve(el);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(c => observer.observe(c));
    }

    // ── Card Glow Effect ──
    document.querySelectorAll('.card-glow').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', ((e.clientX - rect.left) / rect.width * 100) + '%');
            card.style.setProperty('--mouse-y', ((e.clientY - rect.top) / rect.height * 100) + '%');
        });
    });

    // ── AOS Init (if exists) ──
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 800, once: true, offset: 80 });
    }
});
