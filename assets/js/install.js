// "Download App" button: Android installs directly, iPhone shows the Add to Home Screen steps.
(function () {
  if (matchMedia('(display-mode: standalone)').matches || navigator.standalone) return;
  var ios = /iphone|ipad|ipod/i.test(navigator.userAgent), ask = null, b;
  if ('serviceWorker' in navigator) navigator.serviceWorker.register('/srt-push-sw.js').catch(function () {});
  function button() {
    if (b) return;
    b = document.createElement('button'); b.type = 'button'; b.textContent = '\u2B07 Download App';
    b.style.cssText = 'position:fixed;right:14px;bottom:88px;z-index:9999;padding:11px 16px;border:0;border-radius:30px;font-weight:700;background:#f5b301;color:#111';
    b.onclick = function () {
      if (ask) { ask.prompt(); ask = null; b.remove(); b = null; return; }
      alert('To install on iPhone/iPad: open this site in Safari, tap the Share button, then "Add to Home Screen".');
    };
    document.body.appendChild(b);
  }
  addEventListener('beforeinstallprompt', function (e) { e.preventDefault(); ask = e; button(); });
  addEventListener('appinstalled', function () { if (b) b.remove(); b = null; });
  if (ios) button();
})();
