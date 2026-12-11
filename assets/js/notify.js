import { backendFetch, toast } from '/assets/js/app.js?v=20261120-1';

const make = (tag, css, text) => { const e = document.createElement(tag); e.style.cssText = css; if (text) e.textContent = text; return e; };
const btnCss = 'border:1px solid #475569;border-radius:10px;padding:10px;background:#1e293b;color:#fff;flex:1';
const bell = make('button', 'position:relative;flex:none;width:36px;height:36px;border-radius:50%;border:1px solid rgba(168,85,247,.45);background:transparent;color:inherit;font-size:17px;padding:0');
bell.type = 'button';
const fit = make('style', '', '@media(max-width:430px){.nav-header-actions{gap:5px!important}.nav-header-actions>*{width:34px!important;height:34px!important;min-width:0!important;flex:none}}');
const badge = make('span', 'position:absolute;top:-4px;right:-4px;background:#ef4444;border-radius:99px;min-width:20px;font-size:12px;line-height:20px;display:none');
const panel = make('div', 'position:fixed;inset:0;z-index:1000;background:#0b1020;color:#fff;overflow:auto;padding:16px;display:none');
const bar = make('div', 'display:flex;gap:8px;margin-bottom:12px');
const list = make('div', '');
bell.setAttribute('aria-label', 'Notifications');
bell.append(badge); panel.append(make('h2', '', '🔔 Notifications'), bar, list);
let pushKey = '';

async function load() {
  const d = await backendFetch('/api/user/notifications');
  pushKey = d.pushKey;
  badge.textContent = d.unread; badge.style.display = d.unread ? 'block' : 'none';
  list.replaceChildren();
  const today = new Date().toDateString();
  for (const [label, items] of [['Today', d.items.filter((n) => new Date(n.at).toDateString() === today)], ['Earlier', d.items.filter((n) => new Date(n.at).toDateString() !== today)]]) {
    if (!items.length) continue;
    list.append(make('h4', 'margin:12px 0 6px;color:#94a3b8', label));
    for (const n of items) {
      const card = make('div', `border:1px solid ${n.type === 'warning' ? '#f59e0b' : '#334155'};border-radius:12px;padding:12px;margin-bottom:8px;background:#111827;overflow-wrap:anywhere`);
      card.append(make('b', '', (n.type === 'warning' ? '⚠️ ' : '📢 ') + n.title), make('p', 'margin:6px 0;white-space:pre-wrap', n.message), make('small', 'color:#94a3b8', new Date(n.at).toLocaleString()));
      list.append(card);
    }
  }
  if (!d.items.length) list.append(make('p', '', 'No notifications.'));
}

async function enablePush() {
  try {
    if (!('PushManager' in window)) throw new Error('This browser does not support push notifications.');
    if (await Notification.requestPermission() !== 'granted') throw new Error('Notifications are blocked in your browser.');
    await navigator.serviceWorker.register('/srt-push-sw.js');
    const reg = await navigator.serviceWorker.ready;
    const key = Uint8Array.from(atob(pushKey.replace(/-/g, '+').replace(/_/g, '/')), (c) => c.charCodeAt(0));
    const sub = await reg.pushManager.getSubscription() || await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: key });
    const r = await backendFetch('/api/user/notifications/subscribe', { method: 'POST', body: JSON.stringify({ endpoint: sub.endpoint }) });
    if (!r.success) throw new Error('Could not turn on notifications.');
    toast('Push notifications on', 'success');
  } catch (e) { toast(e.message, 'error'); }
}

async function open() {
  panel.style.display = 'block';
  try { await load(); await backendFetch('/api/user/notifications/read', { method: 'POST' }); badge.style.display = 'none'; }
  catch (e) { toast(e.message, 'error'); }
}
for (const [text, fn] of [
  ['Turn on push', enablePush],
  ['Delete all', async () => { if (!confirm('Delete all notifications?')) return; try { await backendFetch('/api/user/notifications/clear', { method: 'POST' }); await load(); } catch (e) { toast(e.message, 'error'); } }],
  ['Close', () => { panel.style.display = 'none'; }],
]) { const b = make('button', btnCss, text); b.onclick = fn; bar.append(b); }

bell.onclick = open;
// shown in the header on signed-in pages, even while the server is still waking up
const actions = document.querySelector('.nav-header-actions');
if (actions && document.getElementById('proCrownBtn')) {
  document.head.append(fit);
  document.body.append(panel);
  actions.prepend(bell);
  const start = (tries = 3) => load().then(() => { if (location.hash === '#notifications') open(); })
    .catch(() => tries && setTimeout(() => start(tries - 1), 5000));
  start();
}
