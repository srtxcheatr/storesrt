self.addEventListener('push', (e) => e.waitUntil(self.registration.showNotification('SRT X CHEATS', {
  body: 'You have a new notification. Tap to read.', icon: '/favicon.ico', tag: 'srt-notify', renotify: true })));
self.addEventListener('notificationclick', (e) => { e.notification.close(); e.waitUntil(clients.openWindow('/dashboard.php#notifications')); });
