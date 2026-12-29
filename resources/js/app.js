document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('site-header');
    const menuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    if (header) {
        const updateHeaderShadow = () => {
            header.classList.toggle('shadow-lg', window.scrollY > 12);
            header.classList.toggle('shadow-brand-900/5', window.scrollY > 12);
        };

        updateHeaderShadow();
        window.addEventListener('scroll', updateHeaderShadow, { passive: true });
    }

    if (menuButton && mobileMenu) {
        const iconOpen = menuButton.querySelector('[data-icon="open"]');
        const iconClose = menuButton.querySelector('[data-icon="close"]');

        const setMenuOpen = (isOpen) => {
            mobileMenu.classList.toggle('hidden', !isOpen);
            menuButton.setAttribute('aria-expanded', String(isOpen));
            iconOpen?.classList.toggle('hidden', isOpen);
            iconClose?.classList.toggle('hidden', !isOpen);
        };

        menuButton.addEventListener('click', () => {
            setMenuOpen(mobileMenu.classList.contains('hidden'));
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenuOpen(false));
        });
    }

    const heroSection = document.getElementById('home');
    const slides = heroSection ? Array.from(heroSection.querySelectorAll('.hero-slide')) : [];
    const dots = heroSection ? Array.from(heroSection.querySelectorAll('.hero-dot')) : [];
    const prevButton = document.getElementById('hero-prev');
    const nextButton = document.getElementById('hero-next');

    if (slides.length > 1) {
        let currentSlide = 0;
        let autoPlayTimer = null;

        const setActiveSlide = (index) => {
            currentSlide = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                slide.classList.toggle('opacity-100', slideIndex === currentSlide);
                slide.classList.toggle('is-active', slideIndex === currentSlide);
                slide.classList.toggle('opacity-0', slideIndex !== currentSlide);
            });

            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === currentSlide;

                dot.classList.toggle('border-lime-400/60', isActive);
                dot.classList.toggle('bg-lime-400/15', isActive);
                dot.classList.toggle('text-lime-200', isActive);
                dot.classList.toggle('border-white/20', !isActive);
                dot.classList.toggle('bg-white/5', !isActive);
                dot.classList.toggle('text-white/70', !isActive);
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            });
        };

        const stopAutoPlay = () => {
            if (autoPlayTimer) {
                window.clearInterval(autoPlayTimer);
                autoPlayTimer = null;
            }
        };

        const startAutoPlay = () => {
            stopAutoPlay();
            autoPlayTimer = window.setInterval(() => setActiveSlide(currentSlide + 1), 5000);
        };

        setActiveSlide(0);
        startAutoPlay();

        prevButton?.addEventListener('click', () => {
            setActiveSlide(currentSlide - 1);
            startAutoPlay();
        });

        nextButton?.addEventListener('click', () => {
            setActiveSlide(currentSlide + 1);
            startAutoPlay();
        });

        dots.forEach((dot, dotIndex) => {
            dot.addEventListener('click', () => {
                setActiveSlide(dotIndex);
                startAutoPlay();
            });
        });

        heroSection.addEventListener('mouseenter', stopAutoPlay);
        heroSection.addEventListener('mouseleave', startAutoPlay);
    }

    const productFilters = Array.from(document.querySelectorAll('[data-category-filter]'));
    const productCards = Array.from(document.querySelectorAll('.product-card'));
    const productCount = document.getElementById('product-count');

    if (productFilters.length > 0 && productCards.length > 0) {
        const activeClasses = ['border-brand-700', 'bg-brand-700', 'text-white', 'shadow-lg', 'shadow-brand-700/20'];
        const inactiveClasses = ['border-brand-200', 'bg-white', 'text-brand-800', 'hover:border-brand-400', 'hover:bg-brand-50'];

        const filterProducts = (category) => {
            let visibleCount = 0;

            productCards.forEach((card) => {
                const isVisible = category === 'Semua' || card.dataset.category === category;

                card.classList.toggle('hidden', !isVisible);
                visibleCount += isVisible ? 1 : 0;
            });

            productFilters.forEach((button) => {
                const isActive = button.dataset.categoryFilter === category;

                button.classList.remove(...activeClasses, ...inactiveClasses);
                button.classList.add(...(isActive ? activeClasses : inactiveClasses));
                button.setAttribute('aria-pressed', String(isActive));
            });

            if (productCount) {
                productCount.textContent = `Menampilkan ${visibleCount} produk`;
            }
        };

        productFilters.forEach((button) => {
            button.addEventListener('click', () => filterProducts(button.dataset.categoryFilter));
        });
    }

});
