// Download App (menu item + floating button). Android installs directly; otherwise shows the steps.
(function () {
  if (window.srtxInstall) return;
  if (!document.querySelector('link[rel="manifest"]')) { var l = document.createElement('link'); l.rel = 'manifest'; l.href = '/manifest.webmanifest'; document.head.appendChild(l); }
  var ios = /iphone|ipad|ipod/i.test(navigator.userAgent), ask = window.srtxPrompt || null;
  var installed = matchMedia('(display-mode: standalone)').matches || navigator.standalone;
  if ('serviceWorker' in navigator) navigator.serviceWorker.register('/srt-push-sw.js').catch(function () {});
  // Real install only: wait for the browser's prompt, and say what is wrong if there is none.
  if (!document.querySelector('link[rel="manifest"]')) { var l = document.createElement('link'); l.rel = 'manifest'; l.href = '/manifest.webmanifest'; document.head.appendChild(l); }
  window.srtxInstall = async function () {
    for (var i = 0; i < 15 && !(ask || window.srtxPrompt) && !installed && !ios; i++) await new Promise(function (r) { setTimeout(r, 200); });
    var p = ask || window.srtxPrompt;
    if (p) { ask = window.srtxPrompt = null; p.prompt(); return; }
    if (ios) return alert('Apple does not allow one-tap install. In Safari: Share \u2192 Add to Home Screen.');
    if (installed) return alert('The app is already installed.');
    // Android app file, if you uploaded one, downloads directly
    try { var a = await fetch('/srtx.apk', { method: 'HEAD', cache: 'no-store' }); if (a.ok && !/text\/html/.test(a.headers.get('content-type') || '')) { location.href = '/srtx.apk'; return; } } catch (e) {}
    try { if (navigator.getInstalledRelatedApps && (await navigator.getInstalledRelatedApps()).length) return alert('SRT X CHEATS is already installed. Open it from your home screen or app list.'); } catch (e) {}
    var bad = [];
    for (var u of ['/manifest.webmanifest', '/assets/img/app-192.png', '/assets/img/app-512.png', '/srt-push-sw.js']) {
      try { var r = await fetch(u, { cache: 'no-store' }); if (!r.ok || /text\/html/.test(r.headers.get('content-type') || '')) bad.push(u); } catch (e) { bad.push(u); }
    }
    var why = bad.length ? 'Missing on server: ' + bad.join(', ') : '';
    if (!why) { try { await (await fetch('/manifest.webmanifest', { cache: 'no-store' })).json(); } catch (e) { why = 'manifest.webmanifest is not valid JSON.'; } }
    if (!why) { var reg = navigator.serviceWorker && await navigator.serviceWorker.getRegistration(); if (!reg || !reg.active) why = 'Service worker is not active. Reload the page and tap again.'; }
    alert(why || 'Chrome did not offer install. Check your home screen and app list: remove the old SRT app or shortcut, reload, and tap again.');
  };
  addEventListener('beforeinstallprompt', function (e) { e.preventDefault(); ask = e; });
  function mk(tag, css, text) { var e = document.createElement(tag); e.style.cssText = css; if (text) e.textContent = text; return e; }
  var gold = 'border:0;font-weight:700;background:#ffb020;color:#111;cursor:pointer;';
  function installedBox() {   // "App installed" popup
    var o = mk('div', 'position:fixed;inset:0;z-index:100000;background:rgba(0,0,0,.6);display:flex;align-items:center;justify-content:center;padding:24px');
    var c = mk('div', 'background:#1a214a;color:#fff;border-radius:16px;padding:22px;width:100%;max-width:340px');
    var x = mk('button', 'width:100%;margin-top:18px;padding:13px;border-radius:10px;border:1px solid #34407f;background:transparent;color:#fff;font-weight:700', 'Close');
    x.onclick = function () { o.remove(); };
    c.append(mk('h3', 'margin:0 0 10px', 'App installed'), mk('p', 'margin:0', 'Find it on your home screen.'), x);
    o.appendChild(c); document.body.appendChild(o);
  }
  addEventListener('appinstalled', function () { installed = true; document.querySelectorAll('.srtx-dl').forEach(function (e) { e.remove(); }); installedBox(); });
  function button(css, text) { var b = mk('button', gold + css, text); b.type = 'button'; b.className = 'srtx-dl'; b.onclick = window.srtxInstall; return b; }
  function show() {
    return; // Download app option removed
    if (installed || document.querySelector('.srtx-dl')) return;
    var top = document.getElementById('themeToggleBtn'), card = document.querySelector('.drawer-balance-card');
    if (top) top.parentNode.insertBefore(button('flex:0 0 40px;width:40px;height:40px;border-radius:50%;padding:0;font-size:18px;margin-right:4px', '\u2B07'), top);
    if (card) card.parentNode.insertBefore(button('display:block;margin:12px 16px;padding:13px 20px;border-radius:12px', '\u2B07 Download app'), card.nextSibling);
  }
  if (document.readyState === 'loading') addEventListener('DOMContentLoaded', show); else show();
})();
