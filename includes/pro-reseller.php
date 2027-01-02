<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
$proCard = !empty($proCard);
?>
<style>
.pro-card{position:relative;margin-bottom:16px;border:1px solid rgba(212,175,55,.45);background:linear-gradient(135deg,rgba(212,175,55,.12),rgba(var(--acc-rgb,59,130,246),.14));overflow:hidden}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.pro-card .pro-title{display:flex;align-items:center;gap:8px;font-weight:800;letter-spacing:.5px;font-size:14px}
.pro-card .pro-sub{font-size:12px;color:var(--text-secondary);line-height:1.6;margin:8px 0 12px}
.pro-card .pro-pill{display:inline-block;font-size:10px;font-weight:800;padding:3px 9px;border-radius:20px;letter-spacing:.6px;margin-left:auto}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.pro-pill.active{background:linear-gradient(135deg,#d4af37,var(--acc,#3b82f6));color:#fff}
.pro-bar{height:8px;border-radius:8px;background:rgba(255,255,255,.08);overflow:hidden;margin:6px 0 4px}
.pro-bar>i{display:block;height:100%;width:0;background:linear-gradient(90deg,var(--neon-amber),var(--neon-purple));transition:width .5s}
.pro-modal-icon{font-size:38px;text-align:center;margin-bottom:6px}
.pro-note{background:rgba(212,175,55,.1);border:1px solid rgba(212,175,55,.35);border-radius:12px;padding:12px;font-size:12.5px;line-height:1.7;margin-top:10px}
</style>

<script src="/assets/js/seen.js?v=20261120-2"></script>
<div id="proInfoModal" class="modal-overlay hidden" style="z-index:1250">
  <div class="panel" style="max-width:400px;width:100%;text-align:center">
    <div class="pro-modal-icon" id="proInfoIcon">💎</div>
    <div class="prompt-header" style="justify-content:center" id="proInfoTitle"></div>
    <div id="proInfoBody" style="font-size:13px;line-height:1.7"></div>
    <div id="proInfoBtns" style="display:flex;gap:10px;margin-top:14px"></div>
  </div>
</div>

<script type="module">
// src by SRT X CHEATS. Copy right SRT X CHEATS
// Crown icon + one-time "unlocked" popup for PRO RESELLER accounts. (The "how to unlock PRO" hint was removed.)
import { cachePeek } from '/assets/js/app.js?v=20261216-1';

const $ = (id) => document.getElementById(id);
const nrp = (n) => 'Rs ' + Number(n || 0).toLocaleString('en-US');   // deposit thresholds are money paid (Rs), not diamonds
const recent = (stamp, days) => { const t = Date.parse(stamp); return !t || (Date.now() - t) < days * 864e5; };
const onStorePage = () => /^\/store(\.php)?\/?$/.test(location.pathname);
let shownThisPage = false;
const seenKey = (p) => {
    let uid = (p && (p.uid || p.id || p.email)) || '';
    if (!uid) { try { uid = localStorage.getItem('srtx_data_uid') || ''; } catch (_) {} }
    return 'pro-active:' + uid;
};

function proOf(p) {
    const x = (p && p.proReseller) || {};
    return {
        role: (p && p.role) || 'user', status: x.status || 'none',
        required: Number(x.required) || 3500, minKeys: Number(x.minKeys) || 10,
        keys: Number((p && p.totalKeysBought) ?? x.keys) || 0, stamp: String(x.stamp || ''), referred: !!(p && p.referred),
    };
}

function showInfo({ icon, title, body, buttons, never }) {
    $('proInfoIcon').textContent = icon;
    $('proInfoTitle').textContent = title;
    $('proInfoBody').innerHTML = body + (never ? '<label style="display:flex;align-items:center;justify-content:center;gap:8px;margin-top:12px;font-size:12.5px;cursor:pointer"><input type="checkbox" id="proNever"> Do not show again</label>' : '');
    const box = $('proInfoBtns'); box.innerHTML = '';
    for (const b of buttons) {
        const el = document.createElement(b.href ? 'a' : 'button');
        el.className = 'btn' + (b.solid ? ' btn-solid' : ''); el.style.cssText = 'flex:1;text-align:center;text-decoration:none';
        el.innerHTML = b.label;
        if (b.href) el.href = b.href; else el.type = 'button';
        el.addEventListener('click', (ev) => {
            const nv = $('proNever');
            if (never && nv && nv.checked && window.srtxNever) window.srtxNever.set(never);
            $('proInfoModal').classList.add('hidden');
            if (b.href && new URL(b.href, location.href).pathname === location.pathname) ev.preventDefault();
        });
        box.appendChild(el);
    }
    $('proInfoModal').classList.remove('hidden');
}
const showActive = () => showInfo({
    icon: '💎', title: 'PRO RESELLER UNLOCKED',
    body: 'Your deposit is received 🎉<br>Store prices are now <b>PRO RESELLER</b> prices. Buy low, sell high and earn! 🤑',
    buttons: [{ label: '<i class="fas fa-store"></i> Open Store', solid: true, href: '/store.php' }],
    never: 'popup:pro-unlocked',
});
const showActiveInfo = () => showInfo({
    icon: '👑', title: 'PRO RESELLER',
    body: 'You are a <b>PRO RESELLER</b> — you buy keys at the lowest price. Sell them and earn 🤑',
    buttons: [{ label: '<i class="fas fa-store"></i> Open Store', solid: true, href: '/store.php' }],
});
function renderCard(s) {
    const btn = $('proCrownBtn'); if (!btn) return;
    btn.classList.remove('hidden', 'active', 'idle');
    btn.onclick = null;
    if (s.status === 'active' || ['pro_reseller','pro_admin'].includes(s.role)) {
        btn.classList.add('active'); btn.title = 'PRO RESELLER — Active';
        btn.onclick = showActiveInfo;
    } else {
        btn.classList.add('hidden');   // everyone else: nothing in the top bar (the PRO unlock hint was removed)
    }
}

function onProfile(p) {
    if (!p) return;
    const s = proOf(p);
    renderCard(s);
    const key = seenKey(p), isActive = s.status === 'active' || ['pro_reseller','pro_admin'].includes(s.role);
    if (isActive) {
        // show the "unlocked" popup ONCE per account (not once per stamp: a stamp that changes would loop it)
        if (shownThisPage || !recent(s.stamp, 2)) return;
        if (window.srtxNever && window.srtxNever.is('popup:pro-unlocked')) return;   // user chose "Do not show again"
        if (window.srtxSeen && window.srtxSeen.has(key)) return;
        if (window.srtxSeen) window.srtxSeen.add(key);          // mark BEFORE showing
        shownThisPage = true;
        if (!onStorePage()) showActive();                       // already in the store: nothing to open
    } else if (p.role && p.proReseller && window.srtxSeen) {
        window.srtxSeen.remove(key);                            // full profile says not PRO any more -> a future unlock shows again
    }
}
window.addEventListener('srtx:balance', (e) => onProfile(e.detail));
window.addEventListener('srtx:data', (e) => { const { key, value } = e.detail || {}; if (key === 'profile') onProfile(value); });
onProfile((cachePeek('profile') || {}).value);
</script>
