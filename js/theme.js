/**
 * loo2 Theme JavaScript
 *
 * Main JavaScript file for theme functionality
 *
 * @package loo2
 */

(function () {
    'use strict';

    /**
     * ==========================================================================
     * DARK MODE
     * ==========================================================================
     */
    const DarkMode = {
        STORAGE_KEY: 'loo2-theme',
        html: document.documentElement,

        init() {
            this.setTheme(this.getTheme());
            this.bindEvents();
        },

        getTheme() {
            const saved = localStorage.getItem(this.STORAGE_KEY);
            if (saved) return saved;
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        },

        setTheme(theme) {
            this.html.classList.remove('dark', 'light');
            this.html.classList.add(theme);
            localStorage.setItem(this.STORAGE_KEY, theme);

            // Update toggle button icon
            // Update toggle button icon
            const sunIcons = document.querySelectorAll('.theme-toggle-sun');
            const moonIcons = document.querySelectorAll('.theme-toggle-moon');

            // If Dark Mode -> Show Sun (to switch to light)
            // If Light Mode -> Show Moon (to switch to dark)
            if (theme === 'dark') {
                sunIcons.forEach(icon => icon.classList.remove('hidden'));
                moonIcons.forEach(icon => icon.classList.add('hidden'));
            } else {
                sunIcons.forEach(icon => icon.classList.add('hidden'));
                moonIcons.forEach(icon => icon.classList.remove('hidden'));
            }
        },

        toggle() {
            const current = this.html.classList.contains('dark') ? 'dark' : 'light';
            this.setTheme(current === 'dark' ? 'light' : 'dark');
        },

        bindEvents() {
            document.addEventListener('click', (e) => {
                if (e.target.closest('.theme-toggle')) {
                    this.toggle();
                }
            });

            // Listen for system changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (!localStorage.getItem(this.STORAGE_KEY)) {
                    this.setTheme(e.matches ? 'dark' : 'light');
                }
            });
        }
    };

    /**
     * ==========================================================================
     * SLIDERS (Splide.js)
     * ==========================================================================
     */
    const Sliders = {
        init() {
            if (typeof Splide === 'undefined') return;

            this.initHeroSlider();
            this.initProductSliders();
            this.initPlatformSlider();
            this.initCategorySlider();
        },

        initHeroSlider() {
            const heroSlider = document.querySelector('.hero-slider');
            if (!heroSlider) return;

            console.log('Initializing Hero Slider...');
            const splide = new Splide(heroSlider, {
                type: 'fade',
                rewind: true,
                autoplay: true,
                interval: 5000,
                pauseOnHover: true,
                pauseOnFocus: true,
                arrows: true,
                pagination: true,
                direction: 'rtl',
                speed: 800,
                easing: 'cubic-bezier(0.25, 1, 0.5, 1)',
                height: '450px',
                cover: true,
                i18n: {
                    prev: 'السابق',
                    next: 'التالي',
                },
                classes: {
                    arrow: 'splide__arrow nav-arrow',
                    prev: 'splide__arrow--prev',
                    next: 'splide__arrow--next',
                },
            });

            splide.on('mounted', function () {
                console.log('Hero Slider Mounted');
                console.log('Slides:', splide.length);
            });

            splide.on('move', function (newIndex, prevIndex) {
                console.log('Hero Slider moving: ' + prevIndex + ' -> ' + newIndex);
            });

            splide.mount();

            // Fix RTL arrows after mount
            setTimeout(() => {
                const prevArrow = heroSlider.querySelector('.splide__arrow--prev');
                const nextArrow = heroSlider.querySelector('.splide__arrow--next');

                if (prevArrow) {
                    prevArrow.innerHTML = '<span class="material-symbols-outlined">chevron_right</span>';
                }
                if (nextArrow) {
                    nextArrow.innerHTML = '<span class="material-symbols-outlined">chevron_left</span>';
                }
            }, 100);
        },

        initProductSliders() {
            const productSliders = document.querySelectorAll('.product-slider');
            productSliders.forEach(slider => {
                const splide = new Splide(slider, {
                    type: 'loop',  // Infinite carousel
                    perPage: 6,
                    perMove: 1,
                    gap: '1rem',
                    pagination: false,
                    arrows: false, // Disable internal arrows
                    direction: 'rtl',
                    breakpoints: {
                        1280: { perPage: 5 },
                        1024: { perPage: 4 },
                        768: { perPage: 3 },
                        640: { perPage: 2 },
                    },
                }).mount();

                // Connect external navigation buttons
                const section = slider.closest('section');
                if (section) {
                    const prevBtn = section.querySelector('.splide-prev');
                    const nextBtn = section.querySelector('.splide-next');

                    if (prevBtn) {
                        prevBtn.addEventListener('click', () => splide.go('<'));
                    }
                    if (nextBtn) {
                        nextBtn.addEventListener('click', () => splide.go('>'));
                    }
                }
            });
        },

        initPlatformSlider() {
            const platformSlider = document.querySelector('.platform-slider');
            if (!platformSlider) return;

            new Splide(platformSlider, {
                type: 'loop',
                drag: 'free',
                perPage: 6,
                gap: '1rem',
                titulo: false, // Ensure no title/pagination
                pagination: false,
                arrows: false,
                direction: 'ltr', // Better for marquee usually, but keep user preference if critical. Assuming RTL for Arabic site, but autoScroll works either way. Let's keep RTL if site is RTL. 
                // However, continuous scroll usually flows better LTR or just depends on speed. Using 'rtl' as existing code.
                direction: 'rtl',
                autoScroll: {
                    speed: 1,
                    pauseOnHover: false,
                    pauseOnFocus: false,
                },
                breakpoints: {
                    1280: { perPage: 5 },
                    1024: { perPage: 4 },
                    768: { perPage: 3 },
                    480: { perPage: 2 },
                },
            }).mount(window.splide.Extensions);
        },

        initCategorySlider() {
            const categorySlider = document.querySelector('.category-slider');
            if (!categorySlider) return;

            new Splide(categorySlider, {
                type: 'slide',
                perPage: 8,
                perMove: 2,
                gap: '1rem',
                pagination: false,
                arrows: true,
                direction: 'rtl',
                breakpoints: {
                    1280: { perPage: 6 },
                    1024: { perPage: 5 },
                    768: { perPage: 4 },
                    480: { perPage: 3 },
                },
            }).mount();
        }
    };

    /**
     * ==========================================================================
     * MOBILE MENU
     * ==========================================================================
     */
    const MobileMenu = {
        init() {
            this.menuButton = document.querySelector('.mobile-menu-toggle');
            this.menu = document.querySelector('.mobile-menu');
            this.overlay = document.querySelector('.mobile-menu-overlay');
            this.closeButton = document.querySelector('.mobile-menu-close');

            if (!this.menuButton || !this.menu) return;

            this.bindEvents();
        },

        open() {
            this.menu.classList.add('is-open');
            this.overlay?.classList.add('is-visible');
            document.body.classList.add('overflow-hidden');
        },

        close() {
            this.menu.classList.remove('is-open');
            this.overlay?.classList.remove('is-visible');
            document.body.classList.remove('overflow-hidden');
        },

        toggle() {
            this.menu.classList.contains('is-open') ? this.close() : this.open();
        },

        bindEvents() {
            this.menuButton.addEventListener('click', () => this.toggle());
            this.overlay?.addEventListener('click', () => this.close());
            this.closeButton?.addEventListener('click', () => this.close());

            // Close on escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') this.close();
            });
        }
    };

    /**
     * ==========================================================================
     * MINI CART
     * ==========================================================================
     */
    const MiniCart = {
        init() {
            this.bindEvents();
        },

        bindEvents() {
            // AJAX add to cart
            document.addEventListener('click', (e) => {
                const addToCartBtn = e.target.closest('.ajax-add-to-cart');
                if (!addToCartBtn) return;

                // Skip if this is on a single product page (has its own handler)
                if (document.body.classList.contains('single-product')) {
                    return;
                }

                e.preventDefault();
                this.addToCart(addToCartBtn);
            });

            // Listen for WooCommerce cart fragment updates
            // WooCommerce uses jQuery to trigger this event
            if (typeof jQuery !== 'undefined') {
                jQuery(document.body).on('updated_wc_div updated_cart_totals added_to_cart removed_from_cart', function () {
                    // WooCommerce automatically updates fragments
                    // This event fires after fragments are updated
                    console.log('Cart updated via WooCommerce');
                });
            }
        },

        addToCart(button) {
            const productId = button.dataset.productId;
            if (!productId) return;

            button.classList.add('loading');

            fetch(loo2Ajax.ajaxUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'woocommerce_ajax_add_to_cart',
                    product_id: productId,
                    quantity: 1,
                }),
            })
                .then(response => response.json())
                .then(data => {
                    if (data.fragments) {
                        // Update cart fragments
                        Object.keys(data.fragments).forEach(key => {
                            const elements = document.querySelectorAll(key);
                            elements.forEach(el => {
                                el.outerHTML = data.fragments[key];
                            });
                        });
                    }
                    button.classList.remove('loading');
                    button.classList.add('added');

                    setTimeout(() => {
                        button.classList.remove('added');
                    }, 2000);
                })
                .catch(error => {
                    console.error('Add to cart error:', error);
                    button.classList.remove('loading');
                });
        }
    };

    /**
     * ==========================================================================
     * SEARCH
     * ==========================================================================
     */
    const Search = {
        init() {
            this.searchToggle = document.querySelector('.search-toggle');
            this.searchOverlay = document.querySelector('.search-overlay');
            this.searchClose = document.querySelector('.search-close');
            this.searchInput = document.querySelector('.search-input');

            if (!this.searchToggle || !this.searchOverlay) return;

            this.bindEvents();
        },

        open() {
            this.searchOverlay.classList.add('is-open');
            this.searchInput?.focus();
            document.body.classList.add('overflow-hidden');
        },

        close() {
            this.searchOverlay.classList.remove('is-open');
            document.body.classList.remove('overflow-hidden');
        },

        bindEvents() {
            this.searchToggle.addEventListener('click', () => this.open());
            this.searchClose?.addEventListener('click', () => this.close());

            // Close on escape
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') this.close();
            });

            // Close on overlay click
            this.searchOverlay.addEventListener('click', (e) => {
                if (e.target === this.searchOverlay) this.close();
            });
        }
    };

    /**
     * ==========================================================================
     * LAZY LOAD IMAGES
     * ==========================================================================
     */
    const LazyLoad = {
        init() {
            if ('loading' in HTMLImageElement.prototype) {
                // Native lazy loading supported
                const images = document.querySelectorAll('img[loading="lazy"]');
                images.forEach(img => {
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                    }
                });
            } else {
                // Fallback to IntersectionObserver
                this.initObserver();
            }
        },

        initObserver() {
            const images = document.querySelectorAll('img[data-src]');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                        observer.unobserve(img);
                    }
                });
            });

            images.forEach(img => observer.observe(img));
        }
    };

    /**
     * ==========================================================================
     * PRODUCT GALLERY MODAL
     * ==========================================================================
     */
    const ProductGallery = {
        init() {
            this.triggers = document.querySelectorAll('.open-gallery-modal');
            this.modal = document.querySelector('.gallery-modal');
            this.closeTriggers = document.querySelectorAll('.gallery-modal-close');
            this.sliderEl = document.querySelector('.gallery-splide');

            if (!this.triggers.length || !this.modal) return;

            this.bindEvents();
        },

        open(index) {
            this.modal.classList.remove('hidden');
            // Small delay to allow display:block to apply before adding opacity
            setTimeout(() => {
                this.modal.classList.remove('opacity-0');
            }, 10);

            document.body.classList.add('overflow-hidden');

            if (this.sliderEl && !this.splide) {
                this.initSlider();
            }

            if (typeof index !== 'undefined' && this.splide) {
                // Wait for Splide to be ready if it was just initialized
                if (this.splide.state.is(Splide.STATES.IDLE)) {
                    this.splide.go(index);
                } else {
                    this.splide.on('mounted', () => {
                        this.splide.go(index);
                    });
                }
            } else if (typeof index !== 'undefined' && this.splide) {
                this.splide.go(index);
            }
        },

        close() {
            this.modal.classList.add('opacity-0');
            setTimeout(() => {
                this.modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }, 300); // 300ms matches duration-300
        },

        initSlider() {
            console.log('Initializing Gallery Slider (Modal)...');
            this.splide = new Splide(this.sliderEl, {
                type: 'fade',
                rewind: true,
                pagination: true,
                arrow: true,
                speed: 600,
                direction: 'rtl',
            });

            this.splide.on('mounted', () => {
                console.log('Gallery Slider Mounted');
                console.log('Gallery Slides:', this.splide.length);
            });

            this.splide.on('move', (newIndex, oldIndex) => {
                console.log('Gallery Slider moving:', oldIndex, '->', newIndex);
            });

            this.splide.mount();
        },

        bindEvents() {
            this.triggers.forEach(trigger => {
                trigger.addEventListener('click', (e) => {
                    e.preventDefault();
                    const index = trigger.dataset.slideIndex ? parseInt(trigger.dataset.slideIndex) : 0;
                    this.open(index);
                });
            });

            this.closeTriggers.forEach(trigger => {
                trigger.addEventListener('click', () => this.close());
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') this.close();
            });
        }
    };

    /**
     * ==========================================================================
     * FILTER TRANSLATIONS (Shop Page Only)
     * ==========================================================================
     */
    const FilterTranslate = {
        // فقط في صفحات الفلتر
        isFilterPage() {
            return !!document.querySelector('.custom-filter-container');
        },

        translate() {
            // استبدال نص "In stock" بالعربي
            document.querySelectorAll('.wpc-filter-link, .wpc-term-name').forEach(el => {
                if (el.textContent.trim() === 'In stock') {
                    el.textContent = 'المنتجات المتاحة فقط';
                }
            });
        },

        init() {
            if (!this.isFilterPage()) return;

            // تطبيق فوري
            this.translate();

            // مراقبة التغييرات من الإضافة (AJAX reload)
            const container = document.querySelector('.custom-filter-container');
            if (!container) return;

            const observer = new MutationObserver(() => this.translate());
            observer.observe(container, { childList: true, subtree: true });
        }
    };

    /**
     * ==========================================================================
     * INITIALIZE
     * ==========================================================================
     */

    document.addEventListener('DOMContentLoaded', () => {
        DarkMode.init();
        Sliders.init();
        MobileMenu.init();
        MiniCart.init();
        Search.init();
        LazyLoad.init();
        ProductGallery.init();
        FilterTranslate.init();
    });
})();
