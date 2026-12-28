// take over immediately so an updated worker is used for the next push
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (e) => e.waitUntil(clients.claim()));

// backend address is passed by notify.js:  /srt-push-sw.js?b=https://backend...
const BASE = (new URL(self.location.href).searchParams.get('b') || '').replace(/\/+$/, '');

// A push that arrives without text (older subscription without encryption keys): ask the backend for the newest notice of this device.
async function fetchLatest() {
  try {
    const sub = await self.registration.pushManager.getSubscription();
    if (!sub || !BASE) return null;
    const r = await fetch(BASE + '/api/push/latest', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ endpoint: sub.endpoint }) });
    const d = await r.json();
    return d && d.notification ? d.notification : null;
  } catch (_) { return null; }
}

self.addEventListener('push', (e) => {
  e.waitUntil((async () => {
    let d = {};
    try { d = e.data ? e.data.json() : {}; } catch { d = { body: e.data ? e.data.text() : '' }; }
    if (!d.title && !d.body) d = (await fetchLatest()) || {};
    await self.registration.showNotification(d.title || 'SRT X CHEATS', {
      body: d.body || 'You have a new notification. Tap to read.',
      icon: '/favicon.ico', badge: '/favicon.ico', tag: 'srt-' + Date.now(), vibrate: [200, 100, 200],
      data: { url: d.url || '/dashboard.php#notifications' } });
  })());
});
self.addEventListener('notificationclick', (e) => {
  e.notification.close();
  e.waitUntil(clients.openWindow(e.notification.data?.url || '/dashboard.php#notifications'));
});

// required by some browsers before they offer a real install
self.addEventListener('fetch', () => {});
