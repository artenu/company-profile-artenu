/**
 * Products Showcase Controller (Option A: Interactive Tabbed Stage)
 *
 * Manages:
 * - 4-Product Category Tabs (ATMS, FMS, ASS, Dashboard Monitoring)
 * - Sub-view feature screenshot toggling within each product
 * - Accessible Fullscreen Lightbox Preview with keyboard support (ESC)
 */

export function initProductsShowcase() {
    const container = document.getElementById('products-showcase');
    if (!container) return;

    const tabButtons = container.querySelectorAll('.product-tab-btn');
    const panels = container.querySelectorAll('.product-panel');
    const lightbox = document.getElementById('product-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const lightboxClose = document.getElementById('lightbox-close');

    // 1. Product Tabs Switching
    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const productKey = btn.getAttribute('data-product');
            if (!productKey) return;

            // Update tab button styles
            tabButtons.forEach((b) => {
                const isActive = b === btn;
                b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                if (isActive) {
                    b.classList.remove('bg-white', 'text-slate-700', 'border-slate-200/90', 'hover:border-slate-300');
                    b.classList.add('bg-[#002B66]', 'text-white', 'border-[#002B66]', 'shadow-md');
                    // Active icon color
                    const iconBox = b.querySelector('.tab-icon-box');
                    if (iconBox) {
                        iconBox.classList.remove('bg-slate-100', 'text-[#002B66]');
                        iconBox.classList.add('bg-white/20', 'text-white');
                    }
                } else {
                    b.classList.remove('bg-[#002B66]', 'text-white', 'border-[#002B66]', 'shadow-md');
                    b.classList.add('bg-white', 'text-slate-700', 'border-slate-200/90', 'hover:border-slate-300');
                    const iconBox = b.querySelector('.tab-icon-box');
                    if (iconBox) {
                        iconBox.classList.remove('bg-white/20', 'text-white');
                        iconBox.classList.add('bg-slate-100', 'text-[#002B66]');
                    }
                }
            });

            // Show matching panel
            panels.forEach((panel) => {
                if (panel.getAttribute('data-panel') === productKey) {
                    panel.classList.remove('hidden');
                    panel.classList.add('block', 'animate-fade-in');
                } else {
                    panel.classList.add('hidden');
                    panel.classList.remove('block', 'animate-fade-in');
                }
            });
        });
    });

    // 2. Feature Sub-views (Pills inside each product panel)
    panels.forEach((panel) => {
        const subviewBtns = panel.querySelectorAll('.subview-pill');
        const previewImg = panel.querySelector('.preview-screen-img');
        const captionEl = panel.querySelector('.preview-screen-caption');
        const zoomTrigger = panel.querySelector('.preview-zoom-btn');

        subviewBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const newImgSrc = btn.getAttribute('data-img');
                const newCaption = btn.getAttribute('data-caption');
                const label = btn.getAttribute('data-label');

                // Update active pill style
                subviewBtns.forEach((b) => {
                    const isActive = b === btn;
                    if (isActive) {
                        b.classList.remove('bg-slate-100', 'text-slate-700', 'hover:bg-slate-200');
                        b.classList.add('bg-[#002B66]', 'text-white', 'shadow-xs');
                    } else {
                        b.classList.remove('bg-[#002B66]', 'text-white', 'shadow-xs');
                        b.classList.add('bg-slate-100', 'text-slate-700', 'hover:bg-slate-200');
                    }
                });

                // Swap image with smooth opacity fade
                if (previewImg && newImgSrc) {
                    previewImg.classList.add('opacity-0');
                    setTimeout(() => {
                        previewImg.src = newImgSrc;
                        previewImg.alt = label || 'Product Screenshot';
                        previewImg.classList.remove('opacity-0');
                    }, 150);
                }

                if (captionEl && newCaption) {
                    captionEl.textContent = newCaption;
                }
            });
        });

        // 3. Lightbox trigger on preview image click
        if (zoomTrigger && previewImg) {
            zoomTrigger.addEventListener('click', (e) => {
                e.preventDefault();
                openLightbox(previewImg.src, previewImg.alt);
            });
        }
    });

    // Lightbox open helper
    function openLightbox(src, caption) {
        if (!lightbox || !lightboxImg) return;
        lightboxImg.src = src;
        if (lightboxCaption) {
            lightboxCaption.textContent = caption || '';
        }
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    // Lightbox close helper
    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        if (lightboxImg) lightboxImg.src = '';
    }

    if (lightboxClose) {
        lightboxClose.addEventListener('click', closeLightbox);
    }

    if (lightbox) {
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox || e.target.classList.contains('lightbox-backdrop')) {
                closeLightbox();
            }
        });
    }

    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && lightbox && !lightbox.classList.contains('hidden')) {
            closeLightbox();
        }
    });
}

export default initProductsShowcase;

