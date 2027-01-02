import { backendFetch, toast } from '/assets/js/app.js?v=20261216-1';

const make = (tag, css, text) => { const e = document.createElement(tag); e.style.cssText = css; if (text) e.textContent = text; return e; };
const btnCss = 'border:1px solid #475569;border-radius:10px;padding:10px;background:#1e293b;color:#fff;flex:1';
const bell = make('button', 'position:relative;flex:none;width:36px;height:36px;border-radius:50%;border:1px solid rgba(168,85,247,.55);background:transparent;color:#c4b5fd;font-size:17px;padding:0');
bell.innerHTML = '<i class="far fa-bell"></i>';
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

async function enablePush(silent = false) {
  try {
    if (!('PushManager' in window) || !('serviceWorker' in navigator)) throw new Error('This browser does not support push notifications.');
    if (Notification.permission !== 'granted' && (silent || await Notification.requestPermission() !== 'granted')) throw new Error('Notifications are blocked in your browser.');
    await navigator.serviceWorker.register('/srt-push-sw.js?b=' + encodeURIComponent(String(window.BACKEND_URL || '').trim()));
    const reg = await navigator.serviceWorker.ready;
    const key = Uint8Array.from(atob(pushKey.replace(/-/g, '+').replace(/_/g, '/')), (c) => c.charCodeAt(0));
    const sub = await reg.pushManager.getSubscription() || await reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: key });
    const { endpoint, keys } = sub.toJSON();
    const r = await backendFetch('/api/user/notifications/subscribe', { method: 'POST', body: JSON.stringify({ endpoint, keys }) });
    if (!r.success) throw new Error('Could not turn on notifications.');
    if (!silent) toast('Push notifications on', 'success');
    return true;
  } catch (e) { if (!silent) toast(e.message, 'error'); return false; }
}

// Ask for permission on screen (a browser prompt needs a tap), and re-link the device when already allowed.
function permissionPrompt() {
  if (!('Notification' in window)) return;
  if (Notification.permission === 'granted') return void enablePush(true);
  const key = 'srtPushAsk' + Notification.permission;
  if (Date.now() - Number(localStorage.getItem(key) || 0) < (Notification.permission === 'denied' ? 3 : 0.5) * 86400000) return;
  const box = make('div', 'position:fixed;left:12px;right:12px;bottom:90px;z-index:1100;background:#1e1b3a;border:1px solid #a855f7;border-radius:14px;padding:14px;color:#fff;box-shadow:0 8px 30px #000a');
  const denied = Notification.permission === 'denied';
  box.append(make('b', '', '🔔 Turn on notifications'), make('p', 'margin:6px 0 10px;font-size:14px', denied
    ? 'Notifications are blocked. Tap the 🔒 icon next to the address bar → Permissions → Notifications → Allow, then reload.'
    : 'Get payment approvals, warnings and announcements even when the website is closed.'));
  const row = make('div', 'display:flex;gap:8px');
  const later = make('button', btnCss, 'Later');
  later.onclick = () => { localStorage.setItem(key, Date.now()); box.remove(); };
  row.append(later);
  if (!denied) { const allow = make('button', btnCss + ';background:#a855f7;border-color:#a855f7', 'Allow'); allow.onclick = async () => { if (await enablePush()) box.remove(); else later.click(); }; row.prepend(allow); }
  box.append(row); document.body.append(box);
}

async function open() {
  panel.style.display = 'block';
  try { await load(); await backendFetch('/api/user/notifications/read', { method: 'POST' }); badge.style.display = 'none'; }
  catch (e) { toast(e.message, 'error'); }
}
for (const [text, fn] of [
  ['Turn on push', () => enablePush()],
  ['Delete all', async () => { if (!confirm('Delete all notifications?')) return; try { await backendFetch('/api/user/notifications/clear', { method: 'POST' }); await load(); } catch (e) { toast(e.message, 'error'); } }],
  ['Close', () => { panel.style.display = 'none'; }],
]) { const b = make('button', btnCss, text); b.onclick = fn; bar.append(b); }

bell.onclick = open;
// shown in the header on signed-in pages, even while the server is still waking up
const actions = document.getElementById('moreActions') || document.querySelector('.nav-header-actions');
if (actions) {   // bell is added to the header on every page that has it (no longer depends on the crown button)
  document.head.append(fit);
  document.body.append(panel);
  actions.prepend(bell);
  // load, then re-link this phone (saves its push keys so the real title + message can be sent); retries while the server wakes up
  const start = (tries = 1) => load().then(() => { if (location.hash === '#notifications') open(); setTimeout(permissionPrompt, 1500); })
    .catch(() => tries && setTimeout(() => start(tries - 1), 6000));
  start();
}
