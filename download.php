<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
$pageTitle = 'Download — SRT X CHEATS';
$currentPage = 'store';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/nav.php';
?>
<style>
.dl-top{display:flex;gap:14px;align-items:center;margin-bottom:16px}
.dl-top img{width:64px;height:64px;border-radius:14px;object-fit:cover;border:1px solid var(--glass-border);background:var(--glass-panel)}
.dl-top h1{font-size:17px;line-height:1.3;margin:0;word-break:break-word}
.dl-card{margin-bottom:14px}
.dl-ver{display:inline-block;font-family:var(--font-mono);font-size:11px;font-weight:800;letter-spacing:1px;padding:3px 9px;border-radius:999px;border:1px solid var(--neon-purple);color:var(--neon-amber);margin-bottom:8px}
.dl-card h3{font-size:16px;margin:0 0 6px;word-break:break-word}
.dl-desc{font-size:13px;line-height:1.7;color:var(--text-secondary);margin:0 0 12px;white-space:pre-line;word-break:break-word}
.dl-desc a{color:#3b9dff!important;text-decoration:underline!important}
.dl-btn{display:flex;align-items:center;justify-content:center;gap:8px;width:100%;text-decoration:none;text-align:center}
/* video frame: --r = width / height of the real video. Wide video = full width like the YouTube player; vertical (Shorts) = a centred 9:16-style player that never gets taller than the screen */
.dl-video{--r:1.7778;position:relative;width:100%;aspect-ratio:var(--r);margin:14px auto 0;border-radius:14px;overflow:hidden;border:1px solid var(--glass-border);background:#000;box-shadow:0 10px 30px rgba(0,0,0,.35)}
.dl-video.vert{width:min(100%,calc(78vh * var(--r)));width:min(100%,calc(78svh * var(--r)))}
.dl-video iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
.dl-empty{font-size:13px;text-align:center;padding:18px;color:var(--text-secondary)}
</style>

<div class="term-window">
    <div class="term-content">
        <div class="prompt-header"><i class="fas fa-download"></i> DOWNLOAD</div>
        <div class="dl-top" id="dlTop" style="display:none"><img id="dlImg" alt=""><h1 id="dlName"></h1></div>
        <div id="dlList"><div class="dl-empty">Loading…</div></div>
        <a href="/store.php" class="btn btn-ghost" style="width:100%;text-align:center;display:block;margin-top:6px"><i class="fas fa-arrow-left"></i> Back to store</a>
    </div>
</div>

<script type="module">
// src by SRT X CHEATS. Copy right SRT X CHEATS
import { requireAuth, backendFetch } from '/assets/js/app.js?v=20261216-1';
const $ = (id) => document.getElementById(id);
const okUrl = (u) => /^https?:\/\/[^\s<>"']+$/i.test(String(u || ''));

function mk(tag, cls, text) { const e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; return e; }
function button(href, label, icon) {
    const a = mk('a', 'btn btn-solid dl-btn'); a.href = href; a.target = '_blank'; a.rel = 'noopener noreferrer';
    const i = mk('i', 'fas ' + icon); a.append(i, document.createTextNode(' ' + label)); return a;
}
function linked(text) {                             // links become blue, underlined, clickable (no innerHTML)
    const p = mk('p', 'dl-desc');
    String(text).split(/((?:https?:\/\/|www\.)[^\s<>"'()\[\]]+|\b(?:[a-z0-9-]+\.)+(?:com|net|org|in|np|io|app|me|ct\.ws)\b(?:\/[^\s<>"'()\[\]]*)?)/gi).forEach((part, i) => {
        if (!(i % 2)) { p.append(part); return; }
        const url = part.replace(/[.,!?;:]+$/, '');
        const a = mk('a', '', url); a.href = /^https?:/i.test(url) ? url : 'https://' + url;
        a.target = '_blank'; a.rel = 'noopener noreferrer';
        p.append(a, part.slice(url.length));
    });
    return p;
}
let playerApi = null;                                // Vimeo's player script, only loaded when a video's size is unknown
const loadPlayerApi = () => playerApi || (playerApi = new Promise((ok, no) => { if (window.Vimeo) return ok(); const t = document.createElement('script'); t.src = 'https://player.vimeo.com/api/player.js'; t.onload = ok; t.onerror = no; document.head.append(t); }));
function video(v) {                                  // our own iframe, built from the Vimeo id (and privacy hash) only
    const box = mk('div', 'dl-video'); const f = document.createElement('iframe');
    const fit = (w, h) => { if (!(w > 0 && h > 0)) return; box.style.setProperty('--r', (w / h).toFixed(4)); box.classList.toggle('vert', h > w); };
    fit(v.width, v.height);
    f.src = 'https://player.vimeo.com/video/' + encodeURIComponent(v.id) + '?dnt=1&playsinline=1' + (v.h ? '&h=' + encodeURIComponent(v.h) : '');
    f.allow = 'autoplay; fullscreen; picture-in-picture'; f.allowFullscreen = true; f.loading = 'lazy'; f.title = 'Video';
    f.referrerPolicy = 'strict-origin-when-cross-origin'; box.append(f);
    if (!(v.width > 0 && v.height > 0)) f.addEventListener('load', () => loadPlayerApi().then(() => { const p = new window.Vimeo.Player(f); return Promise.all([p.getVideoWidth(), p.getVideoHeight()]).then(([w, h]) => fit(w, h)); }).catch(() => {}), { once: true });
    return box;
}

async function load() {
    const p = new URLSearchParams(location.search).get('p') || '';
    const list = $('dlList');
    if (!p) { list.replaceChildren(mk('div', 'dl-empty', 'Open a product from the store and press Download.')); return; }
    let d;
    try { d = await backendFetch('/api/downloads/page?p=' + encodeURIComponent(p)); }
    catch (e) { list.replaceChildren(mk('div', 'dl-empty', 'This product was not found.')); return; }

    $('dlName').textContent = d.row; document.title = d.row + ' — Download';
    if (d.image && okUrl(d.image)) $('dlImg').src = d.image; else $('dlImg').style.display = 'none';
    $('dlTop').style.display = '';

    const cards = [];
    if (d.versions && d.versions.length) {
        d.versions.forEach((v, i) => {
            const c = mk('div', 'panel dl-card');
            c.append(mk('div', 'dl-ver', 'V' + (i + 1)));
            if (v.title) c.append(mk('h3', '', v.title));
            if (v.description) c.append(linked(v.description));
            if (v.url && okUrl(v.url)) c.append(button(v.url, 'DOWNLOAD', 'fa-download'));
            if (v.video && v.video.id) c.append(video(v.video));
            cards.push(c);
        });
    } else {
        // nothing set in the admin panel: only the provider / Telegram link
        const c = mk('div', 'panel dl-card');
        if (d.telegramLink && okUrl(d.telegramLink)) c.append(button(d.telegramLink, 'Telegram download', 'fa-paper-plane'));
        else c.append(mk('div', 'dl-empty', 'The download link is not available yet. Please contact support.'));
        cards.push(c);
    }
    list.replaceChildren(...cards);
}
requireAuth(load);
</script>

<?php require __DIR__ . '/includes/copyright.php'; ?>
</body>
</html>
