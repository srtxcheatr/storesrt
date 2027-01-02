<style>
.pro-crown-btn,#orderStatusBtn,#resellerCommunityBtn{display:none!important}
#palette{position:fixed;top:64px;right:12px;z-index:9999;display:none;gap:10px;padding:12px;border-radius:30px;background:#14141c;border:1px solid #444}
#palette.open{display:flex}
#palette button{width:32px;height:32px;border-radius:50%;border:2px solid #fff;cursor:pointer}
html[data-accent][data-accent]{--neon-purple:var(--acc);--glass-border:rgba(var(--acc-rgb),.25)}
html[data-accent][data-theme="dark"] body{background:radial-gradient(120% 60% at 50% 0,rgba(var(--acc-rgb),.18),transparent 70%),#0a0a0f!important}
#wm{position:fixed;inset:0;z-index:99998;pointer-events:none;overflow:hidden;opacity:.13;font:700 14px/90px sans-serif;word-spacing:30px;transform:rotate(-22deg) scale(1.6)}
html.veil body{filter:blur(24px)}
</style>
<script>
(function(){
  var C={blue:['#3b82f6','#1d4ed8','59,130,246'],red:['#ef233c','#b0101f','239,35,60'],yellow:['#eab308','#a16207','234,179,8'],green:['#22c55e','#15803d','34,197,94'],purple:['#a855f7','#6d28d9','168,85,247']};
  function set(n){var c=C[n]||C.blue,r=document.documentElement;r.dataset.accent=C[n]?n:'blue';r.style.setProperty('--acc',c[0]);r.style.setProperty('--acc2',c[1]);r.style.setProperty('--acc-rgb',c[2]);}
  var saved='blue';try{saved=localStorage.getItem('srtx_accent')||'blue';}catch(e){}
  set(saved);
  var protect=false;
  document.addEventListener('DOMContentLoaded',function(){
    var b=document.getElementById('paletteBtn');if(!b)return;
    var p=document.createElement('div');p.id='palette';
    Object.keys(C).forEach(function(n){var x=document.createElement('button');x.type='button';x.title=n;x.style.background=C[n][0];x.onclick=function(){set(n);try{localStorage.setItem('srtx_accent',n);}catch(e){}p.classList.remove('open');};p.appendChild(x);});
    document.body.appendChild(p);b.onclick=function(){p.classList.toggle('open');};
  });
  var NAMES={user:'User',reseller:'Reseller',pro_reseller:'Pro Reseller',pro_admin:'Pro Admin'};
  addEventListener('srtx:balance',function(e){
    var role=(e.detail&&e.detail.role)||'user',el=document.getElementById('profRole');
    if(el)el.textContent=NAMES[role]||role;
    protect=role==='reseller'||role==='pro_reseller';
    var w=document.getElementById('wm');
    if(!protect){if(w)w.remove();return;}
    if(!w){w=document.createElement('div');w.id='wm';document.body.appendChild(w);}
    var who=(document.getElementById('drawerUserName')||{}).textContent||'';
    w.textContent=(who.trim()+' • '+NAMES[role]+' • '+new Date().toLocaleDateString()+'   ').repeat(80);
  });
  document.addEventListener('visibilitychange',function(){document.documentElement.classList.toggle('veil',protect&&document.hidden);});
})();
</script>
