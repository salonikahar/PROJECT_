// Dark Mode Toggle Functionality
class DarkModeToggle {
    constructor() {
        this.theme = localStorage.getItem('theme') || 'light';
        this.init();
    }

    init() {
        // Set initial theme
        this.setTheme(this.theme);
        
        // Create toggle button
        this.createToggleButton();
        
        // Add event listeners
        this.addEventListeners();
    }

    createToggleButton() {
        // Remove existing toggle button if any
        const existingToggle = document.querySelector('.theme-toggle');
        if (existingToggle) {
            existingToggle.remove();
        }

        // Create toggle button
        const toggleButton = document.createElement('button');
        toggleButton.className = 'theme-toggle';
        toggleButton.setAttribute('aria-label', 'Toggle dark mode');
        toggleButton.innerHTML = this.getToggleIcon();
        
        // Add to body
        document.body.appendChild(toggleButton);
    }

    getToggleIcon() {
        return this.theme === 'dark' 
            ? '<i class="fas fa-sun"></i>' 
            : '<i class="fas fa-moon"></i>';
    }

    setTheme(theme) {
        this.theme = theme;
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        
        // Update toggle button icon
        const toggleButton = document.querySelector('.theme-toggle');
        if (toggleButton) {
            toggleButton.innerHTML = this.getToggleIcon();
        }

        // Update logo/images for theme
        this.updateLogo(theme);
    }

    updateLogo(theme) {
        // Generic theme-aware image swapping using data attributes
        const themeImages = document.querySelectorAll('[data-theme-src-light][data-theme-src-dark]');
        themeImages.forEach(img => {
            const lightSrc = img.getAttribute('data-theme-src-light');
            const darkSrc = img.getAttribute('data-theme-src-dark');
            const desired = theme === 'dark' ? darkSrc : lightSrc;
            if (desired && img.getAttribute('src') !== desired) {
                img.setAttribute('src', desired);
            }
        });

        // Backward-compat: swap between logo files if used (supports both SVG and PNG)
        const logo = document.querySelector('img[src*="logo.svg"], img[src*="logo-light.svg"], img[src*="logo.png"], img[src*="logo_light.png"], img[src*="logo_dark.png"]');
        if (logo && !logo.hasAttribute('data-theme-src-light')) {
            if (theme === 'dark') {
                if (logo.src.includes('logo.svg') && !logo.src.includes('logo-light.svg')) {
                    logo.src = logo.src.replace('logo.svg', 'logo-light.svg');
                } else if (logo.src.includes('logo_light.png') && !logo.src.includes('logo_dark.png')) {
                    logo.src = logo.src.replace('logo_light.png', 'logo_dark.png');
                }
            } else {
                if (logo.src.includes('logo-light.svg')) {
                    logo.src = logo.src.replace('logo-light.svg', 'logo.svg');
                } else if (logo.src.includes('logo_dark.png')) {
                    logo.src = logo.src.replace('logo_dark.png', 'logo_light.png');
                }
            }
        }
    }

    toggleTheme() {
        const newTheme = this.theme === 'dark' ? 'light' : 'dark';
        this.setTheme(newTheme);
        
        // Add animation effect
        this.addToggleAnimation();
    }

    addToggleAnimation() {
        const toggleButton = document.querySelector('.theme-toggle');
        if (toggleButton) {
            toggleButton.style.transform = 'rotate(360deg) scale(1.2)';
            setTimeout(() => {
                toggleButton.style.transform = 'rotate(0deg) scale(1)';
            }, 300);
        }
    }

    addEventListeners() {
        // Toggle button click
        document.addEventListener('click', (e) => {
            if (e.target.closest('.theme-toggle')) {
                this.toggleTheme();
            }
        });

        // Keyboard shortcut (Ctrl/Cmd + J)
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key === 'j') {
                e.preventDefault();
                this.toggleTheme();
            }
        });
    }
}

// Initialize dark mode toggle when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new DarkModeToggle();
});

// Add smooth transitions for theme changes
document.addEventListener('DOMContentLoaded', () => {
    // Add transition class after a small delay to prevent flash
    setTimeout(() => {
        document.body.classList.add('theme-transition');
    }, 100);
});

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = DarkModeToggle;
}

