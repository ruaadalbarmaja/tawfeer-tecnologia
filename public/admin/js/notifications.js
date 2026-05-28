/**
 * Real-time Notifications Handler
 * Polls for new notifications every 30 seconds
 */

class NotificationManager {
    constructor() {
        this.pollInterval = 30000; // 30 seconds
        this.intervalId = null;
        this.notificationBadge = document.querySelector('#notification-badge');
        this.notificationDropdown = document.querySelector('#notifications-dropdown');
        this.notificationButton = document.querySelector('[onclick*="notifications-dropdown"]');
        this.previousCount = 0;
        this.audioEnabled = true;

        // Initialize
        this.init();
    }

    init() {
        // Start polling
        this.startPolling();

        // Check immediately on load
        this.checkNotifications();

        // Handle visibility change (pause when tab is hidden)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.stopPolling();
            } else {
                this.startPolling();
                this.checkNotifications();
            }
        });
    }

    startPolling() {
        if (this.intervalId) return;

        this.intervalId = setInterval(() => {
            this.checkNotifications();
        }, this.pollInterval);
    }

    stopPolling() {
        if (this.intervalId) {
            clearInterval(this.intervalId);
            this.intervalId = null;
        }
    }

    async checkNotifications() {
        try {
            const response = await fetch('/admin/notifications/unread', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) throw new Error('Failed to fetch notifications');

            const data = await response.json();
            this.updateUI(data);

            // Play sound if new notifications
            if (data.count > this.previousCount && this.previousCount > 0) {
                this.playNotificationSound();
                this.showDesktopNotification(data.count - this.previousCount);
            }

            this.previousCount = data.count;
        } catch (error) {
            console.error('Error fetching notifications:', error);
        }
    }

    updateUI(data) {
        const { count, messages } = data;

        // Update badge
        if (count > 0) {
            if (!this.notificationBadge) {
                this.createBadge(count);
            } else {
                this.notificationBadge.textContent = count > 9 ? '9+' : count;
            }
        } else {
            if (this.notificationBadge) {
                this.notificationBadge.remove();
                this.notificationBadge = null;
            }
        }

        // Update dropdown content
        this.updateDropdown(count, messages);
    }

    createBadge(count) {
        const badge = document.createElement('span');
        badge.id = 'notification-badge';
        badge.className = 'absolute top-1 right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center text-white text-xs font-bold';
        badge.textContent = count > 9 ? '9+' : count;

        const button = this.notificationButton?.querySelector('button') || this.notificationButton;
        if (button) {
            button.style.position = 'relative';
            button.appendChild(badge);
            this.notificationBadge = badge;
        }
    }

    updateDropdown(count, messages) {
        if (!this.notificationDropdown) return;

        const header = this.notificationDropdown.querySelector('.p-4.border-b');
        if (header) {
            const countText = header.querySelector('p');
            if (count > 0) {
                if (!countText) {
                    const p = document.createElement('p');
                    p.className = 'text-xs text-secondary-500 mt-1';
                    p.textContent = `لديك ${count} رسالة غير مقروءة`;
                    header.appendChild(p);
                } else {
                    countText.textContent = `لديك ${count} رسالة غير مقروءة`;
                }
            } else if (countText) {
                countText.remove();
            }
        }

        const messagesList = this.notificationDropdown.querySelector('.max-h-96');
        if (messagesList) {
            if (messages.length > 0) {
                messagesList.innerHTML = messages.map(msg => `
                    <a href="${msg.url}" class="block p-4 hover:bg-secondary-50 border-b border-secondary-100">
                        <div class="flex gap-3">
                            <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-primary-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-secondary-900">رسالة جديدة من ${this.escapeHtml(msg.name)}</p>
                                <p class="text-xs text-secondary-500 mt-1 truncate">${this.escapeHtml(this.limitText(msg.subject, 40))}</p>
                                <p class="text-xs text-secondary-400 mt-1">${msg.created_at}</p>
                            </div>
                        </div>
                    </a>
                `).join('');
            } else {
                messagesList.innerHTML = `
                    <div class="p-8 text-center">
                        <i class="fas fa-bell-slash text-4xl text-secondary-300 mb-3"></i>
                        <p class="text-sm text-secondary-500">لا توجد إشعارات جديدة</p>
                    </div>
                `;
            }
        }

        // Update footer
        const footer = this.notificationDropdown.querySelector('.p-3.text-center');
        if (footer) {
            footer.style.display = count > 0 ? 'block' : 'none';
        }
    }

    playNotificationSound() {
        if (!this.audioEnabled) return;

        // Create a simple beep sound using Web Audio API
        try {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();

            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);

            oscillator.frequency.value = 800;
            oscillator.type = 'sine';

            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);

            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 0.5);
        } catch (error) {
            console.warn('Could not play notification sound:', error);
        }
    }

    showDesktopNotification(newCount) {
        if (!('Notification' in window)) return;

        if (Notification.permission === 'granted') {
            new Notification('رسائل جديدة', {
                body: `لديك ${newCount} رسالة جديدة`,
                icon: '/favicon.ico',
                tag: 'new-messages'
            });
        } else if (Notification.permission !== 'denied') {
            Notification.requestPermission().then(permission => {
                if (permission === 'granted') {
                    this.showDesktopNotification(newCount);
                }
            });
        }
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    limitText(text, limit) {
        if (text.length <= limit) return text;
        return text.substring(0, limit) + '...';
    }

    toggleSound() {
        this.audioEnabled = !this.audioEnabled;
        return this.audioEnabled;
    }
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.notificationManager = new NotificationManager();
    });
} else {
    window.notificationManager = new NotificationManager();
}
