self.addEventListener('push', (e) => {
  let d = {};
  try { d = e.data ? e.data.json() : {}; } catch { /* generic fallback */ }
  e.waitUntil(self.registration.showNotification(d.title || 'SRT X CHEATS', {
    body: d.body || 'You have a new notification. Tap to read.', icon: '/favicon.ico', tag: 'srt-' + Date.now(), data: { url: d.url || '/dashboard.php#notifications' } }));
});
self.addEventListener('notificationclick', (e) => { e.notification.close(); e.waitUntil(clients.openWindow(e.notification.data?.url || '/dashboard.php#notifications')); });
