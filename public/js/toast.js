/**
 * Modern Toast Notification System
 * Premium toast notifications with animations and progress bar
 */

class ModernToast {
    static show(message, type = 'info', duration = 3000) {
        const toast = document.createElement('div');
        toast.className = `modern-toast toast-${type}`;

        const icons = {
            success: '<i class="fas fa-check-circle"></i>',
            error: '<i class="fas fa-times-circle"></i>',
            warning: '<i class="fas fa-exclamation-triangle"></i>',
            info: '<i class="fas fa-info-circle"></i>'
        };

        toast.innerHTML = `
            <div class="toast-icon">${icons[type]}</div>
            <div class="toast-content">
                <div class="toast-message">${message}</div>
                <div class="toast-progress"></div>
            </div>
            <button class="toast-close" onclick="ModernToast.remove(this.parentElement)">×</button>
        `;

        document.body.appendChild(toast);

        // Trigger animation
        setTimeout(() => toast.classList.add('show'), 10);

        // Progress bar animation
        const progress = toast.querySelector('.toast-progress');
        progress.style.animation = `toast-progress ${duration}ms linear`;

        // Auto remove
        setTimeout(() => ModernToast.remove(toast), duration);
    }

    static remove(toast) {
        if (!toast) return;
        toast.classList.remove('show');
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 300);
    }

    static success(message, duration = 3000) {
        this.show(message, 'success', duration);
    }

    static error(message, duration = 3000) {
        this.show(message, 'error', duration);
    }

    static warning(message, duration = 3000) {
        this.show(message, 'warning', duration);
    }

    static info(message, duration = 3000) {
        this.show(message, 'info', duration);
    }
}

// Alias for backward compatibility
window.showToast = (message, type, duration) => ModernToast.show(message, type, duration);

console.log('🍞 Modern Toast System Loaded');
