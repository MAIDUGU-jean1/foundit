import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;

// Global Toast Store for clear, non-intrusive feedback
Alpine.store('toast', {
    items: [],
    show(message, type = 'success', title = '') {
        const id = Date.now() + Math.random();
        this.items.push({ id, message, type, title });
        setTimeout(() => this.dismiss(id), 4500);
    },
    dismiss(id) {
        this.items = this.items.filter((t) => t.id !== id);
    },
});

// Global Confirmation Dialog Store for destructive/important actions
Alpine.store('confirm', {
    open: false,
    title: 'Confirm Action',
    message: 'Are you sure you want to proceed?',
    confirmLabel: 'Confirm',
    variant: 'danger',
    onConfirm: null,
    ask({ title, message, confirmLabel = 'Confirm', variant = 'danger', onConfirm = null }) {
        this.title = title;
        this.message = message;
        this.confirmLabel = confirmLabel;
        this.variant = variant;
        this.onConfirm = onConfirm;
        this.open = true;
    },
    proceed() {
        const cb = this.onConfirm;
        this.open = false;
        this.onConfirm = null;
        if (typeof cb === 'function') {
            cb();
        }
    },
    cancel() {
        this.open = false;
        this.onConfirm = null;
    },
});

// Helper to toggle fullscreen in admin topbar
window.toggleFoundItFullscreen = () => {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen?.().catch(() => {});
    } else {
        document.exitFullscreen?.().catch(() => {});
    }
};

// Re-render Lucide icons safely
window.refreshLucideIcons = () => {
    createIcons({ icons });
};

document.addEventListener('DOMContentLoaded', () => {
    window.refreshLucideIcons();
});

document.addEventListener('alpine:initialized', () => {
    window.refreshLucideIcons();
});

Alpine.start();
