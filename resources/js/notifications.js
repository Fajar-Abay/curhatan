// Notification Manager for Chat App
class ChatNotificationManager {
    constructor() {
        this.permission = 'default';
        this.init();
    }

    async init() {
        if ('Notification' in window) {
            this.permission = Notification.permission;
            
            // Auto-request permission on load (optional)
            if (this.permission === 'default') {
                await this.requestPermission();
            }
        }
    }

    async requestPermission() {
        if ('Notification' in window) {
            const permission = await Notification.requestPermission();
            this.permission = permission;
            return permission === 'granted';
        }
        return false;
    }

    showNotification(title, options = {}) {
        if (this.permission !== 'granted') {
            return null;
        }

        // Default options
        const defaultOptions = {
            icon: '/favicon.ico',
            badge: '/favicon.ico',
            vibrate: [200, 100, 200],
            tag: 'chat-message',
            requireInteraction: false,
            ...options
        };

        // Check if document is hidden (user not on page)
        if (document.hidden) {
            const notification = new Notification(title, defaultOptions);
            
            notification.onclick = function(event) {
                event.preventDefault();
                window.focus();
                notification.close();
            };

            // Auto close after 5 seconds
            setTimeout(() => notification.close(), 5000);
            
            return notification;
        }

        return null;
    }

    showMessageNotification(senderName, message) {
        return this.showNotification(`Pesan baru dari ${senderName}`, {
            body: message,
            icon: '/favicon.ico',
            tag: `chat-${senderName}`,
        });
    }

    playSound() {
        // Optional: play notification sound
        const audio = new Audio('/sounds/notification.mp3');
        audio.volume = 0.5;
        audio.play().catch(e => console.log('Could not play sound:', e));
    }
}

// Initialize globally
window.chatNotifications = new ChatNotificationManager();

export default ChatNotificationManager;
