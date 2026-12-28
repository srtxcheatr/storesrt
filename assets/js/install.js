// Download App (menu item + floating button). Android installs directly; otherwise shows the steps.
(function () {
  if (window.srtxInstall) return;
  var ios = /iphone|ipad|ipod/i.test(navigator.userAgent), ask = window.srtxPrompt || null;
  var installed = matchMedia('(display-mode: standalone)').matches || navigator.standalone;
  if ('serviceWorker' in navigator) navigator.serviceWorker.register('/srt-push-sw.js').catch(function () {});
  window.srtxInstall = function () {
    ask = ask || window.srtxPrompt;
    if (ask) { ask.prompt(); ask = window.srtxPrompt = null; return; }
    alert(installed ? 'The app is already installed.' : ios
      ? 'iPhone / iPad: open this site in Safari, tap Share, then "Add to Home Screen".'
      : 'Android: open this site in Chrome, tap the \u22EE menu, then "Install app" or "Add to Home screen".');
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
    if (installed || document.querySelector('.srtx-dl')) return;
    var top = document.getElementById('themeToggleBtn'), card = document.querySelector('.drawer-balance-card');
    if (top) top.parentNode.insertBefore(button('border-radius:30px;padding:9px 14px;font-size:13px;margin-right:6px;white-space:nowrap', '\u2B07 Download'), top);
    if (card) card.parentNode.insertBefore(button('display:block;margin:12px 16px;padding:13px 20px;border-radius:12px', '\u2B07 Download app'), card.nextSibling);
  }
  if (document.readyState === 'loading') addEventListener('DOMContentLoaded', show); else show();
})();
