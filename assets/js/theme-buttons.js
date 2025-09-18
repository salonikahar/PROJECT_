// Theme Button Utilities
class ThemeButtons {
    constructor() {
        this.init();
    }

    init() {
        this.addButtonEffects();
        this.addLoadingStates();
        this.addRippleEffect();
    }

    // Add hover and click effects to theme buttons
    addButtonEffects() {
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('.btn-theme, .btn-admin-theme');
            
            buttons.forEach(button => {
                // Add click animation
                button.addEventListener('click', (e) => {
                    this.addClickAnimation(button, e);
                });

                // Add hover sound effect (optional)
                button.addEventListener('mouseenter', () => {
                    this.addHoverEffect(button);
                });
            });
        });
    }

    // Add click animation
    addClickAnimation(button, event) {
        // Create ripple effect
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;

        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        `;

        button.appendChild(ripple);

        // Remove ripple after animation
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    // Add hover effect
    addHoverEffect(button) {
        button.style.transform = 'translateY(-2px) scale(1.02)';
        setTimeout(() => {
            button.style.transform = '';
        }, 150);
    }

    // Add ripple effect CSS
    addRippleEffect() {
        if (!document.querySelector('#ripple-styles')) {
            const style = document.createElement('style');
            style.id = 'ripple-styles';
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                
                .btn-theme, .btn-admin-theme {
                    position: relative;
                    overflow: hidden;
                }
            `;
            document.head.appendChild(style);
        }
    }

    // Add loading states to buttons
    addLoadingStates() {
        document.addEventListener('DOMContentLoaded', () => {
            const loadingButtons = document.querySelectorAll('.btn-theme-loading, .btn-admin-theme-loading');
            
            loadingButtons.forEach(button => {
                // Simulate loading state
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.simulateLoading(button);
                });
            });
        });
    }

    // Simulate loading state
    simulateLoading(button) {
        const originalText = button.innerHTML;
        const originalClasses = button.className;
        
        // Add loading class
        button.classList.add('btn-theme-loading');
        button.innerHTML = 'Loading...';
        button.disabled = true;

        // Simulate API call
        setTimeout(() => {
            button.classList.remove('btn-theme-loading');
            button.innerHTML = originalText;
            button.disabled = false;
            
            // Show success message
            this.showSuccessMessage(button);
        }, 2000);
    }

    // Show success message
    showSuccessMessage(button) {
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i> Success!';
        button.style.background = 'var(--success-color)';
        button.style.borderColor = 'var(--success-color)';
        
        setTimeout(() => {
            button.innerHTML = originalText;
            button.style.background = '';
            button.style.borderColor = '';
        }, 1500);
    }

    // Create button programmatically
    static createButton(options = {}) {
        const {
            text = 'Button',
            type = 'primary',
            size = 'default',
            icon = null,
            onClick = null,
            className = '',
            disabled = false
        } = options;

        const button = document.createElement('button');
        button.className = `btn-theme btn-theme-${type}`;
        
        if (size !== 'default') {
            button.classList.add(`btn-theme-${size}`);
        }
        
        if (icon) {
            button.classList.add('btn-theme-icon');
            button.innerHTML = `<i class="fas fa-${icon}"></i> ${text}`;
        } else {
            button.textContent = text;
        }
        
        if (className) {
            button.classList.add(className);
        }
        
        if (disabled) {
            button.disabled = true;
        }
        
        if (onClick) {
            button.addEventListener('click', onClick);
        }
        
        return button;
    }

    // Create button group
    static createButtonGroup(buttons = []) {
        const group = document.createElement('div');
        group.className = 'btn-theme-group';
        
        buttons.forEach(buttonConfig => {
            const button = this.createButton(buttonConfig);
            group.appendChild(button);
        });
        
        return group;
    }

    // Add button to container
    static addButtonToContainer(container, buttonOptions) {
        const button = this.createButton(buttonOptions);
        container.appendChild(button);
        return button;
    }

    // Toggle button state
    static toggleButton(button, activeText = 'Active', inactiveText = 'Inactive') {
        const isActive = button.classList.contains('active');
        
        if (isActive) {
            button.classList.remove('active');
            button.textContent = inactiveText;
            button.style.background = 'var(--bg-tertiary)';
        } else {
            button.classList.add('active');
            button.textContent = activeText;
            button.style.background = 'var(--accent-color)';
        }
    }

    // Disable all buttons in container
    static disableAllButtons(container) {
        const buttons = container.querySelectorAll('.btn-theme, .btn-admin-theme');
        buttons.forEach(button => {
            button.disabled = true;
        });
    }

    // Enable all buttons in container
    static enableAllButtons(container) {
        const buttons = container.querySelectorAll('.btn-theme, .btn-admin-theme');
        buttons.forEach(button => {
            button.disabled = false;
        });
    }
}

// Initialize theme buttons
document.addEventListener('DOMContentLoaded', () => {
    new ThemeButtons();
});

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ThemeButtons;
}

