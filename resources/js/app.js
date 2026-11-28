document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.getElementById('main-navbar');
    const mobileToggle = document.getElementById('mobile-nav-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const hamburgerIcon = document.getElementById('hamburger-icon');
    const closeIcon = document.getElementById('close-icon');

    // Sticky navbar shadow and transition on scroll
    if (navbar) {
        const updateNavbar = () => {
            if (window.scrollY > 20) {
                navbar.classList.add('shadow-xl', 'bg-dark-navy/95', 'border-white/15');
                navbar.classList.remove('bg-dark-navy/90', 'border-white/10');
            } else {
                navbar.classList.remove('shadow-xl', 'bg-dark-navy/95', 'border-white/15');
                navbar.classList.add('bg-dark-navy/90', 'border-white/10');
            }
        };
        updateNavbar();
        window.addEventListener('scroll', updateNavbar, { passive: true });
    }

    // Mobile nav toggle
    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', function () {
            const isHidden = mobileMenu.classList.contains('hidden');
            if (isHidden) {
                mobileMenu.classList.remove('hidden');
                if (hamburgerIcon) hamburgerIcon.classList.add('hidden');
                if (closeIcon) closeIcon.classList.remove('hidden');
            } else {
                mobileMenu.classList.add('hidden');
                if (hamburgerIcon) hamburgerIcon.classList.remove('hidden');
                if (closeIcon) closeIcon.classList.add('hidden');
            }
        });

        // Close menu on clicking mobile links
        document.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                if (hamburgerIcon) hamburgerIcon.classList.remove('hidden');
                if (closeIcon) closeIcon.classList.add('hidden');
            });
        });
    }
});
