/**
 * Tech Stack Carousel Controller
 *
 * Provides a continuous, seamless, infinite-scrolling marquee for the Services/Tech section
 * with smooth interactive controls:
 * - Two-row opposing marquee (Row 1 leftward, Row 2 rightward)
 * - Glitch-free smooth scrolling on Prev/Next navigation via pre-buffered teleportation
 * - Mouse drag-to-scroll with synchronized boundary wrapping
 * - Touch swipe and trackpad support
 * - Hover to pause and auto-resume
 */

const ITEMS_PER_SET = 8;
const DEFAULT_SCROLL_STEP = 320;
const ROW1_SPEED = 0.75;
const ROW2_SPEED = -0.75;

/**
 * Calculates the exact repeat period of one set of items in pixels.
 * Uses DOM offset difference between the first item of set 0 and set 1 for sub-pixel accuracy.
 *
 * @param {HTMLElement} track
 * @returns {number}
 */
function getPeriod(track) {
    if (!track) return 0;
    const children = track.children;
    if (children && children.length > ITEMS_PER_SET) {
        const offsetFirst = children[0].offsetLeft;
        const offsetNext = children[ITEMS_PER_SET].offsetLeft;
        const period = offsetNext - offsetFirst;
        if (period > 0) return period;
    }
    return track.scrollWidth > 0 ? track.scrollWidth / 4 : 0;
}

/**
 * Checks if the track scroll position has moved outside the safe buffer zone,
 * and seamlessly wraps it by ±period without visual disruption.
 *
 * Safe zone is [0.5 * period, 2.5 * period] within a 4-set track (~4 * period wide).
 *
 * @param {HTMLElement} track
 * @param {number} period
 * @returns {number} Shift amount (+period, -period, or 0)
 */
function wrapScrollPosition(track, period) {
    if (!period || period <= 0) return 0;
    const minBound = period * 0.5;
    const maxBound = period * 2.5;

    if (track.scrollLeft < minBound) {
        track.scrollLeft += period;
        return period;
    } else if (track.scrollLeft >= maxBound) {
        track.scrollLeft -= period;
        return -period;
    }
    return 0;
}

/**
 * Executes a glitch-free smooth scroll by amount.
 *
 * Root Cause of Previous-Button Glitch:
 * When scrolling backward near 0, the browser clamps scrollLeft to 0 and fights
 * the loop reset. To prevent this, we pre-teleport track.scrollLeft by +period
 * BEFORE calling smooth scroll if the animation would dip below minBound.
 * Since set N and set N+1 are identical, this teleport is 100% invisible,
 * and the subsequent smooth scroll has abundant runway to finish smoothly.
 *
 * @param {HTMLElement} track
 * @param {number} amount
 */
function smoothScrollBy(track, amount) {
    const period = getPeriod(track);
    if (period <= 0) {
        track.scrollBy({ left: amount, behavior: "smooth" });
        return;
    }

    const minBound = period * 0.5;
    const maxBound = period * 2.5;
    const projectedTarget = track.scrollLeft + amount;

    // Pre-teleport to preserve runway before the browser starts interpolation
    if (amount < 0 && projectedTarget < minBound) {
        track.scrollLeft += period;
    } else if (amount > 0 && projectedTarget > maxBound) {
        track.scrollLeft -= period;
    }

    track.scrollBy({ left: amount, behavior: "smooth" });
}

/**
 * Controller class for an individual scrolling track.
 */
class TrackController {
    /**
     * @param {HTMLElement} track
     * @param {number} baseSpeed
     */
    constructor(track, baseSpeed) {
        this.track = track;
        this.baseSpeed = baseSpeed;
        this.isPaused = false;
        this.isDown = false;
        this.startX = 0;
        this.scrollLeftStart = 0;
        this.resumeTimer = null;
        this.animFrameId = null;

        this.init();
    }

    init() {
        if (!this.track) return;

        this.centerInitialPosition();
        this.startAutoScroll();
        this.bindEvents();
    }

    centerInitialPosition() {
        // Allow DOM to compute bounding boxes before positioning
        requestAnimationFrame(() => {
            const period = getPeriod(this.track);
            if (period > 0) {
                // Center inside the safe middle buffer zone
                this.track.scrollLeft = period * 1.5;
            }
        });
    }

    startAutoScroll() {
        const step = () => {
            if (!this.isPaused && !this.isDown) {
                const period = getPeriod(this.track);
                this.track.scrollLeft += this.baseSpeed;
                if (period > 0) {
                    wrapScrollPosition(this.track, period);
                }
            }
            this.animFrameId = requestAnimationFrame(step);
        };
        this.animFrameId = requestAnimationFrame(step);
    }

    pause(resumeDelay = 1800) {
        this.isPaused = true;
        clearTimeout(this.resumeTimer);
        if (resumeDelay > 0) {
            this.resumeTimer = setTimeout(() => {
                this.isPaused = false;
            }, resumeDelay);
        }
    }

    resume() {
        clearTimeout(this.resumeTimer);
        this.isPaused = false;
    }

    scrollBy(amount) {
        this.pause(2800);
        smoothScrollBy(this.track, amount);
    }

    bindEvents() {
        const track = this.track;

        // Mouse Drag-To-Scroll
        track.addEventListener("mousedown", (e) => {
            this.isDown = true;
            this.pause(0);
            this.startX = e.pageX - track.offsetLeft;
            this.scrollLeftStart = track.scrollLeft;
            track.classList.add("cursor-grabbing");
            track.classList.remove("cursor-grab");
        });

        window.addEventListener("mousemove", (e) => {
            if (!this.isDown) return;
            e.preventDefault();
            const x = e.pageX - track.offsetLeft;
            const walk = (x - this.startX) * 1.5;
            track.scrollLeft = this.scrollLeftStart - walk;

            const period = getPeriod(track);
            if (period > 0) {
                const delta = wrapScrollPosition(track, period);
                if (delta !== 0) {
                    this.scrollLeftStart += delta;
                }
            }
        });

        window.addEventListener("mouseup", () => {
            if (this.isDown) {
                this.isDown = false;
                track.classList.remove("cursor-grabbing");
                track.classList.add("cursor-grab");
                this.pause(1800);
            }
        });

        // Touch swipe support (Mobile & Tablet)
        track.addEventListener(
            "touchstart",
            () => {
                this.pause(0);
            },
            { passive: true }
        );

        track.addEventListener(
            "touchend",
            () => {
                this.pause(2000);
            },
            { passive: true }
        );

        // Wheel and horizontal trackpad gestures
        track.addEventListener(
            "wheel",
            (e) => {
                if (Math.abs(e.deltaX) > 0 || e.shiftKey) {
                    this.pause(2200);
                }
            },
            { passive: true }
        );

        // Hover pause
        track.addEventListener("mouseenter", () => {
            this.pause(0);
        });

        track.addEventListener("mouseleave", () => {
            if (!this.isDown) {
                this.pause(800);
            }
        });

        // Passive scroll event to continuously maintain safe bounds
        track.addEventListener(
            "scroll",
            () => {
                const period = getPeriod(track);
                if (period > 0) {
                    wrapScrollPosition(track, period);
                }
            },
            { passive: true }
        );
    }

    destroy() {
        if (this.animFrameId) {
            cancelAnimationFrame(this.animFrameId);
        }
        clearTimeout(this.resumeTimer);
    }
}

/**
 * Initializes the Tech Carousel for the Services section on the Home page.
 */
export function initTechCarousel() {
    const track1 = document.getElementById("tech-track-1");
    const track2 = document.getElementById("tech-track-2");
    const prevBtn = document.getElementById("tech-carousel-prev");
    const nextBtn = document.getElementById("tech-carousel-next");

    // Return early if carousel elements are not on this page
    if (!track1 && !track2) return;

    const ctrl1 = track1 ? new TrackController(track1, ROW1_SPEED) : null;
    const ctrl2 = track2 ? new TrackController(track2, ROW2_SPEED) : null;

    if (prevBtn) {
        prevBtn.addEventListener("click", () => {
            if (ctrl1) ctrl1.scrollBy(-DEFAULT_SCROLL_STEP);
            if (ctrl2) ctrl2.scrollBy(DEFAULT_SCROLL_STEP);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener("click", () => {
            if (ctrl1) ctrl1.scrollBy(DEFAULT_SCROLL_STEP);
            if (ctrl2) ctrl2.scrollBy(-DEFAULT_SCROLL_STEP);
        });
    }

    // Handle window resize dynamically
    window.addEventListener("resize", () => {
        [track1, track2].forEach((track) => {
            if (!track) return;
            const period = getPeriod(track);
            if (period > 0) {
                wrapScrollPosition(track, period);
            }
        });
    });
}

export default initTechCarousel;
