<?php if (in_array(basename($_SERVER['SCRIPT_NAME'], '.php'), ['store', 'login'], true)): ?>
<div id="boot" style="position:fixed;inset:0;z-index:100000;background:#07070b;display:flex;align-items:center;justify-content:center;text-align:center;color:#fff;font-family:sans-serif">
  <div id="b1" style="width:80%;max-width:330px;padding:36px 24px;border-radius:24px;background:#0f1119;box-shadow:0 0 50px rgba(var(--acc-rgb),.25)">
    <div style="color:var(--acc);font-size:22px;letter-spacing:4px">SECURITY<br>VALIDATION</div>
    <div class="bsp"></div><div style="color:#999">Initializing secure link…</div><div class="bbar"><i></i></div>
  </div>
  <div id="b2" style="display:none;width:72%;max-width:320px">
    <img src="/assets/img/logo.png" alt="" style="width:130px;height:130px;border-radius:50%;padding:8px;border:3px dashed var(--acc);box-shadow:0 0 60px rgba(var(--acc-rgb),.5)">
    <h2 style="letter-spacing:8px">SRT X CHEATS</h2><div class="bbar"><i></i></div>
    <div style="color:#99a;letter-spacing:2px;font-size:12px">ESTABLISHING 256-BIT ENCRYPTION…</div>
  </div>
</div>
<style>.bsp{width:76px;height:76px;margin:26px auto;border-radius:50%;border:5px solid rgba(var(--acc-rgb),.18);border-top-color:var(--acc);animation:bs 1s linear infinite}@keyframes bs{to{transform:rotate(360deg)}}.bbar{height:7px;margin:18px 0;background:#222;border-radius:8px;overflow:hidden}.bbar i{display:block;height:100%;width:0;background:var(--acc);animation:bf 1.4s forwards}@keyframes bf{to{width:100%}}</style>
<script>
(function(){var o=document.getElementById('boot');
try{if(sessionStorage.getItem('srtx_boot')){o.remove();return;}sessionStorage.setItem('srtx_boot','1');}catch(e){}
setTimeout(function(){document.getElementById('b1').style.display='none';document.getElementById('b2').style.display='block';},1500);
setTimeout(function(){o.remove();},3000);})();
</script>
<?php endif; ?>
