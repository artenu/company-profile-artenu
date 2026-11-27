/**
 * Home Page Scripts Aggregator
 *
 * Imports and initializes page-specific scripts for the Home page.
 */
import { initTechCarousel } from './tech-carousel';
import { initProductsShowcase } from './products-showcase';

export function initHomePage() {
    initTechCarousel();
    initProductsShowcase();
}

export default initHomePage;

