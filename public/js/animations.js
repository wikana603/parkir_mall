/**
 * Modern Parking Mall Dashboard - Interactive Animations
 * Premium UI Enhancements - OPTIMIZED VERSION
 */

// Performance optimization: Reduce motion if user prefers
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Animated Counter for Statistics (Optimized)
function animateCounter(element, target, duration = 1000) {
    if (prefersReducedMotion) {
        element.textContent = Math.ceil(target);
        return;
    }

    const start = 0;
    const increment = target / (duration / 16);
    let current = start;

    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = Math.ceil(target);
            clearInterval(timer);
        } else {
            element.textContent = Math.ceil(current);
        }
    }, 16);
}

// Initialize counter animations on page load (Optimized - only once per element)
document.addEventListener('DOMContentLoaded', () => {
    const statValues = document.querySelectorAll('.stat-value');
    const observedElements = new Set();

    statValues.forEach(stat => {
        const value = stat.textContent.trim();
        // Check if it's a number (not currency)
        if (!value.includes('Rp') && !isNaN(value.replace(/,/g, ''))) {
            const numberValue = parseInt(value.replace(/,/g, ''));
            stat.textContent = '0';

            // Only observe if not already observed
            if (!observedElements.has(stat)) {
                observedElements.add(stat);

                // Animate when in viewport
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            setTimeout(() => {
                                animateCounter(stat, numberValue, 1200);
                            }, 100);
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.3, rootMargin: '50px' });

                observer.observe(stat);
            }
        }
    });
});

// Fade in animation for cards (Optimized - stagger reduced)
document.addEventListener('DOMContentLoaded', () => {
    if (prefersReducedMotion) return;

    const cards = document.querySelectorAll('.card, .stat-card');

    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(15px)';

        // Reduced delay for faster page load feel
        setTimeout(() => {
            card.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            card.style.opacity = '1';
            card.style.transform = 'translate Y(0)';
        }, index * 50); // Reduced from 100ms to 50ms
    });
});

// Ripple effect for buttons (Optimized - cleanup improved)
document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.btn');

    buttons.forEach(button => {
        button.addEventListener('click', function (e) {
            // Limit ripples
            const existingRipples = this.querySelectorAll('.ripple');
            if (existingRipples.length > 2) return;

            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;

            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');

            this.appendChild(ripple);

            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
    });
});

// Smooth scroll behavior
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Mobile menu toggle (for future implementation)
const toggleMobileMenu = () => {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.classList.toggle('mobile-active');
    }
};

// Add loading state to buttons
const addButtonLoading = (button, text = 'Loading...') => {
    button.disabled = true;
    button.dataset.originalText = button.innerHTML;
    button.innerHTML = `<span class="loading"></span> ${text}`;
};

const removeButtonLoading = (button) => {
    button.disabled = false;
    if (button.dataset.originalText) {
        button.innerHTML = button.dataset.originalText;
    }
};

// Toast notification system (Optimized)
let toastTimeout;
const showToast = (message, type = 'info', duration = 3000) => {
    // Clear existing toast
    const existingToast = document.querySelector('.toast');
    if (existingToast) {
        existingToast.remove();
        clearTimeout(toastTimeout);
    }

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        z-index: 10000;
        animation: slideInRight 0.3s ease;
        max-width: 300px;
    `;

    // Add type-specific styling
    if (type === 'success') {
        toast.style.borderLeft = '4px solid #10b981';
        toast.style.color = '#065f46';
    } else if (type === 'error') {
        toast.style.borderLeft = '4px solid #ef4444';
        toast.style.color = '#991b1b';
    } else if (type === 'warning') {
        toast.style.borderLeft = '4px solid #f59e0b';
        toast.style.color = '#92400e';
    }

    document.body.appendChild(toast);

    toastTimeout = setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => {
            toast.remove();
        }, 300);
    }, duration);
};

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    .sidebar.mobile-active {
        transform: translateX(0) !important;
    }
`;
document.head.appendChild(style);

// Real-time clock (optional enhancement) - Optimized with debounce
let clockUpdateInterval;
const updateClock = () => {
    const clockElement = document.getElementById('live-clock');
    if (clockElement) {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        clockElement.textContent = now.toLocaleDateString('id-ID', options);
    }
};

// Update clock every minute instead of every second
if (document.getElementById('live-clock')) {
    updateClock();
    clockUpdateInterval = setInterval(updateClock, 60000); // 60 seconds
}

// Progress bar animation (Optimized)
document.addEventListener('DOMContentLoaded', () => {
    const progressBars = document.querySelectorAll('.progress-fill');

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const bar = entry.target;
                const targetWidth = bar.style.width;
                bar.style.width = '0%';

                setTimeout(() => {
                    bar.style.width = targetWidth;
                }, 100);

                observer.unobserve(bar);
            }
        });
    }, { threshold: 0.1 });

    progressBars.forEach(bar => observer.observe(bar));
});

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    if (clockUpdateInterval) {
        clearInterval(clockUpdateInterval);
    }
});

console.log('🎨 Modern Dashboard Animations Loaded (Optimized)');
