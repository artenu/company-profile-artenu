/**
 * Main Application JavaScript Entry Point
 */
import { initHomePage } from "./pages/home";
import { initCareersPage } from "./pages/careers";

document.addEventListener("DOMContentLoaded", () => {
    initHomePage();
    initCareersPage();
});
