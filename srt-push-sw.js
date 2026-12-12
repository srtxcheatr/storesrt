// take over immediately so an updated worker is used for the next push
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(clients.claim()));

self.addEventListener('push', (e) => {
  let d = {};
  try { d = e.data ? e.data.json() : {}; } catch { d = { body: e.data ? e.data.text() : '' }; }
  e.waitUntil(self.registration.showNotification(d.title || 'SRT X CHEATS', {
    body: d.body || 'You have a new notification. Tap to read.',
    icon: '/favicon.ico', tag: 'srt-' + Date.now(), data: { url: d.url || '/dashboard.php#notifications' } }));
});
self.addEventListener('notificationclick', (e) => {
  e.notification.close();
  e.waitUntil(clients.openWindow(e.notification.data?.url || '/dashboard.php#notifications'));
});
