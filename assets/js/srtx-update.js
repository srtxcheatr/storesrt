(()=>{
const d=document,ls=localStorage,page=location.pathname.split('/').pop().replace('.php','')||'index';
const el=(h)=>{const t=d.createElement('template');t.innerHTML=h.trim();return t.content.firstChild};
d.head.append(el(`<style data-sx0>#proCrownBtn,#orderStatusBtn,#resellerCommunityBtn{display:none!important}
#sx{position:fixed;inset:0;z-index:99999;background:#050505;display:flex;align-items:center;justify-content:center;text-align:center;color:#0ef}
#sx div{width:78%;max-width:360px;padding:44px 28px;border-radius:28px;background:#0e1017;box-shadow:0 0 60px #0ff2;letter-spacing:5px;font-size:21px}
#sx i{display:block;width:80px;height:80px;margin:32px auto;border-radius:50%;border:5px solid #0ff2;border-top-color:#0ef;animation:sxr 1s linear infinite}
#sx small{display:block;color:#888;letter-spacing:1px;font-size:12px}#sx b{display:block;height:7px;margin-top:20px;border-radius:9px;background:#0ef;animation:sxb 1.8s forwards}
@keyframes sxr{to{transform:rotate(360deg)}}@keyframes sxb{from{width:0}}
#liveBox{margin:14px 0;padding:14px;max-height:300px;overflow:auto}.lv{padding:10px 0;border-bottom:1px solid #8883;font-size:12px;line-height:1.7;animation:lvin .6s both}
@keyframes lvin{from{opacity:0;transform:translateX(-30px)}}
#sxc{position:fixed;top:64px;right:12px;z-index:9999;display:flex;gap:10px;padding:10px;border-radius:30px;background:#111c}#sxc button{width:28px;height:28px;border-radius:50%;border:2px solid #fff6}
#sxw{position:fixed;inset:0;z-index:9998;pointer-events:none;opacity:.09;display:flex;flex-wrap:wrap;gap:50px;overflow:hidden;font-size:14px;color:#888}#sxw span{transform:rotate(-25deg)}</style>`));

// secure link screen: login (also after logout), store, and dashboard right after login
const fresh=!sessionStorage.sx; sessionStorage.sx=1;
if(['login','store','index'].includes(page)||(page==='dashboard'&&(fresh||/login/.test(d.referrer)))){
  const s=el('<div id="sx"><div>SECURITY<br>VALIDATION<i></i><small>Initializing secure link...</small><b></b></div></div>');
  d.documentElement.append(s); setTimeout(()=>s.remove(),1900);
}

// store colour: every blue / purple / pink colour becomes ONE hue. Works on the CSS text, so gradients never mix.
const HUES={red:355,yellow:45,green:140,purple:275,sky:198};
const rehue=(css,h)=>css.replace(/#(?:[0-9a-f]{8}|[0-9a-f]{6}|[0-9a-f]{3,4})(?![\w-])|rgba?\(\s*[\d.][^()]*\)|(-rgb\s*:\s*)(\d+\s*,\s*\d+\s*,\s*\d+)/gi,(c,pre,tri)=>{
  let p;if(tri)p=tri.split(',').map(Number);else if(c[0]==='#'){let x=c.slice(1);if(x.length<5)x=x.replace(/./g,'$&$&');p=[0,2,4].map(i=>parseInt(x.substr(i,2),16));if(x.length===8)p.push(parseInt(x.substr(6),16)/255)}else p=(c.match(/[\d.]+%?/g)||[]).map((n,i)=>i===3&&n.endsWith('%')?parseFloat(n)/100:parseFloat(n));
  const [r,g,b,a=1]=p,M=Math.max(r,g,b),m=Math.min(r,g,b),D=M-m;if(!D)return c;
  const H=(60*(M===r?(g-b)/D:M===g?(b-r)/D+2:(r-g)/D+4)+360)%360,L=(M+m)/510,S=D/255/(1-Math.abs(2*L-1));
  if(H<175||H>345||S<.15)return c;
  const C=(1-Math.abs(2*L-1))*S,f=n=>{const k=(n+h/30)%12;return Math.round(255*(L-C/2*Math.max(-1,Math.min(k-3,9-k,1))))};
  return tri?pre+[f(0),f(8),f(4)].join(','):`rgba(${f(0)},${f(8)},${f(4)},${a})`});
let run=0;
async function paint(){
  const me=++run,h=HUES[ls.srtx_color];
  const made=await Promise.all([...d.querySelectorAll('link[rel=stylesheet],style:not([data-sx])')].map(async n=>{
    if(h===undefined)return[n];
    let css=n.textContent;
    if(n.tagName==='LINK'){if(new URL(n.href).origin!==location.origin)return[n];try{css=await(await fetch(n.href)).text()}catch(e){return[n]}
      css=css.replace(/url\(\s*(['"]?)(?!data:|#)([^'")]+)\1\s*\)/g,(m,q,u)=>`url("${new URL(u,n.href).href}")`)}
    const out=rehue(css,h);if(out===css)return[n];
    const st=d.createElement('style');st.dataset.sx=1;st.textContent=out;if(n.media)st.media=n.media;return[n,st]}));
  if(me!==run)return;
  d.querySelectorAll('style[data-sx]').forEach(x=>x.remove());
  made.forEach(([n,st])=>{if(st)n.after(st);if(n.sheet)n.sheet.disabled=!!st});
  d.querySelectorAll('[style]').forEach(x=>{if(x.closest('#sxc'))return;if(x.dataset.sxo===undefined)x.dataset.sxo=x.getAttribute('style');x.setAttribute('style',h===undefined?x.dataset.sxo:rehue(x.dataset.sxo,h))});
}
addEventListener('load',()=>{
  paint();
  const bar=d.querySelector('.nav-header-actions');
  if(bar){const b=el('<button type="button" class="theme-toggle-btn" title="Store colour">🎨</button>');bar.prepend(b);
    b.onclick=()=>{const old=d.getElementById('sxc');if(old)return old.remove();const p=el('<div id="sxc"></div>');
      [['original','#6f5ff0'],...Object.entries(HUES).map(([n,h])=>[n,`hsl(${h} 85% 55%)`])].forEach(([n,c])=>{const q=el(`<button title="${n}" style="background:${c}"></button>`);q.onclick=()=>{ls.srtx_color=n;paint();p.remove()};p.append(q)});d.body.append(p)}}
  const hero=d.querySelector('.dash-hero');
  let box=d.getElementById('liveBox'); if(!box&&hero){box=el('<div class="panel" id="liveBox"></div>');hero.after(box)}
  if(box){live(box);if(page!=='livepurchase'){box.style.cursor='pointer';box.onclick=()=>location.href='/livepurchase.php'}}
  setTimeout(role,1500);
});
async function live(box){
  try{const j=await (await fetch(window.SRTX_API+'/api/live')).json();
    box.innerHTML='<a href="/livepurchase.php"><b>🔴 LIVE PURCHASE &amp; BALANCE LOAD</b></a>';
    j.items.forEach((x,i)=>{const row=el('<div class="lv"></div>');row.style.animationDelay=i*.25+'s';
      row.style.whiteSpace='pre-line';row.textContent=Object.entries(x).filter(([k,v])=>k!=='at'&&v).map(([k,v])=>k+' - '+v).join('\n')+'\nDate - '+new Date(x.at).toLocaleString();box.append(row)});
    if(!j.items.length)box.append('No recent activity yet.');
  }catch(e){box.textContent='Live feed is not available right now.'}
  setTimeout(()=>live(box),30000);
}
// role on profile + watermark for reseller / pro reseller (a website cannot truly block screenshots)
function role(){
  let u;for(const k in ls){try{const v=JSON.parse(ls[k]).v;if(v&&v.role&&v.email){u=v;break}}catch(e){}}
  if(!u)return;
  const name={user:'User',reseller:'Reseller',pro_reseller:'Pro Reseller',pro_admin:'Pro Admin'}[u.role]||u.role;
  const em=d.getElementById('profDisplayEmail');if(em)em.after(el(`<div><b>Role - ${name.replace(/[<>&]/g,'')}</b></div>`));
  if(u.role==='reseller'||u.role==='pro_reseller'){const w=el('<div id="sxw"></div>');for(let i=0;i<40;i++){const s=el('<span></span>');s.textContent=u.email;w.append(s)}d.body.append(w);
    d.addEventListener('visibilitychange',()=>d.body.style.filter=d.hidden?'blur(14px)':'');d.addEventListener('contextmenu',e=>e.preventDefault())}
}
})();
