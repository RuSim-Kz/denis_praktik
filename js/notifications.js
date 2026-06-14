// Файл: js/notifications.js
// Назначение: Система всплывающих уведомлений

class NotificationSystem {
    constructor() {
        this.container = null;
        this.init();
    }

    init() {
        this.container = document.createElement('div');
        this.container.id = 'notification-container';
        this.container.className = 'notification-container';
        document.body.appendChild(this.container);
        this.checkForMessages();
    }

    show(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.style.cssText = `
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        `;

        let icon = '<i class="bi bi-info-circle-fill"></i>';
        switch (type) {
            case 'success':
                icon = '<i class="bi bi-check-circle-fill"></i>';
                break;
            case 'error':
                icon = '<i class="bi bi-exclamation-circle-fill"></i>';
                break;
        }

        notification.innerHTML = `${icon} ${message}`;
        this.container.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'fadeOut 0.5s ease forwards';
            setTimeout(() => notification.remove(), 500);
        }, duration);
    }

    success(message, duration = 5000) {
        this.show(message, 'success', duration);
    }

    error(message, duration = 5000) {
        this.show(message, 'error', duration);
    }

    info(message, duration = 5000) {
        this.show(message, 'info', duration);
    }

    checkForMessages() {
        const successMsg = document.querySelector('[data-success-message]');
        const errorMsg = document.querySelector('[data-error-message]');

        if (successMsg) {
            this.success(successMsg.dataset.successMessage);
        }

        if (errorMsg) {
            this.error(errorMsg.dataset.errorMessage);
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.notifications = new NotificationSystem();
});

function filterByStatus(status) {
    const url = new URL(window.location.href);
    if (status && status !== 'all') {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

function searchApplications() {
    const searchText = document.getElementById('search-input')?.value.trim();
    const url = new URL(window.location.href);
    if (searchText) {
        url.searchParams.set('search', searchText);
    } else {
        url.searchParams.delete('search');
    }
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

function goToPage(page) {
    const url = new URL(window.location.href);
    url.searchParams.set('page', page);
    window.location.href = url.toString();
}

function resetFilters() {
    window.location.href = 'dashboard.php';
}

// Совместимость со старым вызовом
function showNotification(message, type) {
    if (window.notifications) {
        window.notifications.show(message, type || 'info');
    }
}
