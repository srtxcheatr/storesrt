(function () {
  var root = document.documentElement;
  var get = function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } };
  function accent(n) {
    root.setAttribute('data-accent', n);
    try { localStorage.setItem('srtx_accent', n); } catch (e) {}
    document.querySelectorAll('#accentPick button').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.accent === n); });
  }
  accent(get('srtx_accent') || 'blue');
  document.querySelectorAll('#accentPick button').forEach(function (b) { b.onclick = function () { accent(b.dataset.accent); }; });
  var more = document.getElementById('moreActions');
  if (more) more.addEventListener('click', function (e) {
    if (!e.target.closest('#themeToggleBtn') && window.closeDrawer) window.closeDrawer();
  });

  // Deterrent only: a website cannot truly block screenshots or screen recording.
  var on = false;
  function shield(v) {
    on = v; root.classList.toggle('shield', v); root.classList.remove('away');
    var old = document.getElementById('wm'); if (old) old.remove();
    if (!v) return;
    var name = (document.getElementById('drawerUserName') || {}).textContent || 'Reseller';
    var text = (name + ' ' + new Date().toLocaleDateString()).replace(/[<>&"']/g, '');
    var svg = '<svg xmlns="http://www.w3.org/2000/svg" width="240" height="150"><text x="10" y="90" transform="rotate(-25 120 75)" font-size="15" fill="#888">' + text + '</text></svg>';
    var d = document.createElement('div'); d.id = 'wm';
    d.style.backgroundImage = 'url("data:image/svg+xml,' + encodeURIComponent(svg) + '")';
    root.appendChild(d);
  }
  addEventListener('srtx:balance', function (e) {
    var r = e.detail && e.detail.role;
    shield(r === 'reseller' || r === 'pro_reseller');   // user and pro admin are not restricted
  });
  function away(v) { if (on) root.classList.toggle('away', v); }
  addEventListener('blur', function () { away(true); });
  addEventListener('focus', function () { away(false); });
  document.addEventListener('visibilitychange', function () { away(document.hidden); });
  document.addEventListener('contextmenu', function (e) { if (on) e.preventDefault(); });
})();
