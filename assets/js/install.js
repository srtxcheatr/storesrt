// Download App (menu item + floating button). Android installs directly; otherwise shows the steps.
(function () {
  if (window.srtxInstall) return;
  var ios = /iphone|ipad|ipod/i.test(navigator.userAgent), ask = null, b = null;
  var installed = matchMedia('(display-mode: standalone)').matches || navigator.standalone;
  if ('serviceWorker' in navigator) navigator.serviceWorker.register('/srt-push-sw.js').catch(function () {});
  window.srtxInstall = function () {
    if (ask) { ask.prompt(); ask = null; return; }
    alert(installed ? 'The app is already installed.' : ios
      ? 'iPhone / iPad: open this site in Safari, tap Share, then "Add to Home Screen".'
      : 'Android: open this site in Chrome, tap the \u22EE menu, then "Install app" or "Add to Home screen".');
  };
  addEventListener('beforeinstallprompt', function (e) { e.preventDefault(); ask = e; });
  addEventListener('appinstalled', function () { installed = true; if (b) b.remove(); });
  function show() {
    if (installed || b) return;
    b = document.createElement('button'); b.type = 'button'; b.textContent = '\u2B07 Download App';
    b.style.cssText = 'position:fixed;right:14px;bottom:92px;z-index:900;padding:11px 16px;border:0;border-radius:30px;font-weight:700;background:#f5b301;color:#111';
    b.onclick = window.srtxInstall;
    document.body.appendChild(b);
  }
  if (document.readyState === 'loading') addEventListener('DOMContentLoaded', show); else show();
})();
