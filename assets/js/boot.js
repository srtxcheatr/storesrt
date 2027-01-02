// Gift-box "secure link installation": plays once per visit, before the first page (login, store ...) is shown.
(function () {
  try { if (sessionStorage.getItem('srtx_boot')) return; sessionStorage.setItem('srtx_boot', '1'); } catch (e) {}
  var colors = { blue: '#2f7cf6', red: '#e5333f', yellow: '#d19d00', green: '#16a05a', purple: '#7c5cf0', pink: '#e0478f', orange: '#ee7118', cyan: '#0895b3' };
  var c = colors.blue;
  try { c = colors[localStorage.getItem('srtx_accent')] || c; } catch (e) {}
  var o = document.createElement('div');
  o.id = 'boot';
  o.innerHTML = '<style>#boot{position:fixed;inset:0;z-index:2147483647;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:18px;background:#080a10;color:#fff;font:600 15px system-ui;transition:opacity .35s}'
    + '#boot .box{position:relative;width:110px;height:84px;margin-top:40px;background:' + c + ';border-radius:6px;animation:bs .5s ease-in-out 3}'
    + '#boot .box:before{content:"";position:absolute;left:47px;top:0;width:16px;height:100%;background:#ffd166}'
    + '#boot .lid{position:absolute;left:-8px;top:-22px;width:126px;height:26px;background:' + c + ';filter:brightness(1.2);border-bottom:4px solid #ffd166;border-radius:5px;animation:bl .6s 1.5s forwards}'
    + '#boot .bar{width:210px;height:5px;background:#222838;border-radius:3px;overflow:hidden}#boot .bar i{display:block;height:100%;background:' + c + ';animation:bf 2.2s linear forwards}'
    + '@keyframes bs{25%{transform:rotate(-5deg)}75%{transform:rotate(5deg)}}@keyframes bl{to{transform:translate(-30px,-55px) rotate(-22deg)}}@keyframes bf{from{width:0}to{width:100%}}'
    + '@media(prefers-reduced-motion:reduce){#boot *{animation:none!important}}</style>'
    + '<div class="box"><div class="lid"></div></div><div class="bar"><i></i></div><div role="status">Secure link installation…</div>';
  document.documentElement.appendChild(o);
  setTimeout(function () { o.style.opacity = '0'; setTimeout(function () { o.remove(); }, 400); }, 2300);
})();
