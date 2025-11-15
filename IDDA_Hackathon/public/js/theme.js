// Global Theme Toggle Function
// This file should be included on all pages that need theme toggle functionality

// Theme Toggle Function
function toggleTheme() {
    const html = document.documentElement;
    const currentTheme = localStorage.getItem('theme');
    const isDark = currentTheme === 'dark' || (!currentTheme && window.matchMedia('(prefers-color-scheme: dark)').matches);
    
    if (isDark) {
        // Switch to light mode
        html.classList.remove('dark');
        html.setAttribute('data-theme', 'light');
        localStorage.setItem('theme', 'light');
        updateThemeIcons('light');
    } else {
        // Switch to dark mode
        html.classList.add('dark');
        html.setAttribute('data-theme', 'dark');
        localStorage.setItem('theme', 'dark');
        updateThemeIcons('dark');
    }
    
    // Reinitialize charts if they exist (for business dashboard)
    if (typeof initializeCharts === 'function') {
        setTimeout(() => {
            initializeCharts();
        }, 100);
    }
    if (typeof initializeSalesCharts === 'function') {
        setTimeout(() => {
            initializeSalesCharts();
        }, 100);
    }
}

// Update theme toggle icons based on current theme
function updateThemeIcons(theme) {
    const sunIcons = document.querySelectorAll('.theme-toggle-sun');
    const moonIcons = document.querySelectorAll('.theme-toggle-moon');
    
    if (theme === 'dark') {
        // Show moon icon (dark mode active)
        sunIcons.forEach(icon => {
            if (icon) {
                icon.classList.add('hidden');
            }
        });
        moonIcons.forEach(icon => {
            if (icon) {
                icon.classList.remove('hidden');
            }
        });
    } else {
        // Show sun icon (light mode active)
        sunIcons.forEach(icon => {
            if (icon) {
                icon.classList.remove('hidden');
            }
        });
        moonIcons.forEach(icon => {
            if (icon) {
                icon.classList.add('hidden');
            }
        });
    }
}

// Initialize theme icons on page load
document.addEventListener('DOMContentLoaded', function() {
    const currentTheme = localStorage.getItem('theme') || 
        (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    updateThemeIcons(currentTheme);
});

