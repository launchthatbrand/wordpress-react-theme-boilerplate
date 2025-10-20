/**
 * Public site entry point
 *
 * Handles traditional WordPress pages with React enhancements
 */
import "../styles/index.css";

// Example: Mobile menu toggle
document.addEventListener("DOMContentLoaded", () => {
  const mobileMenuButton = document.getElementById("mobile-menu-button");
  const mobileMenu = document.getElementById("mobile-menu");

  if (mobileMenuButton && mobileMenu) {
    mobileMenuButton.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });
  }
});

// Add any React widgets or features for public pages here
console.log("Theme Boilerplate Public Assets Loaded");
console.log("WordPress Data:", window.themeBoilerplateData);

