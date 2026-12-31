<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
$pageTitle = 'Reseller API — SRT X CHEATS';
$currentPage = 'apicontact';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/nav.php';
?>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&family=JetBrains+Mono:wght@400;700&display=swap">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap">
<style>
.ap{max-width:900px;margin:0 auto;padding:12px 12px 90px}
.ap .box{border:1px solid var(--glass-border);background:var(--glass-panel);border-radius:16px;padding:16px;margin-bottom:14px}
.ap h3{font-size:12px;letter-spacing:1.5px;margin:0 0 12px;color:#22d3ee}
.ap pre{background:#05060c;color:#d1d5db;border:1px solid #1f2540;border-radius:12px;padding:14px;margin:10px 0 0;overflow:auto;max-height:340px;font:11px/1.7 ui-monospace,monospace}
.ap .row{display:flex;gap:8px;align-items:center;margin:6px 0 12px}
.ap .key{flex:1;min-width:0;background:#05060c;color:#e5e7eb;border:1px solid #1f2540;border-radius:10px;padding:11px;font:12px ui-monospace,monospace;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.ap button{border:1px solid rgba(34,211,238,.45);background:rgba(34,211,238,.08);color:inherit;border-radius:10px;padding:9px 14px;font-weight:600;font-size:12px;cursor:pointer}
.ap .tabs{display:grid;grid-template-columns:repeat(3,1fr);gap:4px;padding:4px;border:1px solid var(--glass-border);border-radius:14px;margin-bottom:14px}
.ap .tabs button{border:0;background:transparent;padding:11px 4px}
.ap .tabs button.on{background:#22d3ee;color:#06121a}
.ap .stats{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;text-align:center;font-size:11px}
.ap .stats b{display:block;font-size:22px;margin-top:4px}
.ap table{width:100%;font-size:12px;border-collapse:collapse}.ap td,.ap th{padding:9px 4px;border-bottom:1px solid var(--glass-border);text-align:left}
.ap input{width:100%;box-sizing:border-box;background:#05060c;color:#e5e7eb;border:1px solid #1f2540;border-radius:10px;padding:11px;margin-bottom:10px}
.ap .prod{border:1px solid var(--glass-border);border-radius:12px;padding:12px;margin-bottom:8px}
.ap .prod .name{display:flex;justify-content:space-between;align-items:center;gap:8px;font-weight:700;font-size:13px}
.ap .chips{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px}
.ap .chips button{display:flex;flex-direction:column;align-items:center;min-width:76px;padding:7px 10px}
.ap .chips small{opacity:.65;font-weight:500}
/* dashboard fonts everywhere (stops the phone's own font showing), black code boxes, clear product boxes */
.ap,.ap button,.ap input,.ap table,.ap h3{font-family:'Plus Jakarta Sans',system-ui,sans-serif!important}
.ap pre,.ap pre *,.ap .key,.ap code{font-family:'JetBrains Mono',ui-monospace,monospace!important}
.ap .box{font-size:13px;line-height:1.6;box-shadow:0 8px 24px rgba(0,0,0,.25)}
.ap pre{background:#000!important;color:#fff!important;border:1px solid #2a2a35;font-size:11.5px;line-height:1.8}
.ap .key{background:#000;color:#fff;border-color:#2a2a35}
.ap .box>button{margin:2px 4px 2px 0}
.ap .prod{background:rgba(0,0,0,.35);border-color:rgba(168,85,247,.4);padding:14px}
.ap .prod .name{justify-content:flex-start;flex-wrap:wrap;font-size:14px}
.ap .prod .name button{background:#a855f7;border-color:#a855f7;color:#fff;border-radius:20px;padding:4px 12px;font-size:12px;font-weight:800}
.ap .chips{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.ap .chips button{min-width:0;padding:10px 4px;font-size:13px;font-weight:700;background:#000;color:#fff;border-color:#3b3b55}
.ap .chips small{opacity:1;color:#fbbf24;font-size:11px;font-weight:700;margin-top:3px}
.ap,.ap button,.ap input{font-family:'Plus Jakarta Sans',system-ui,sans-serif}
.ap pre,.ap .key{background:#000!important;color:#fff!important;border:1px solid #2a2a35;font-family:'JetBrains Mono',monospace!important}
.ap pre{font-size:11.5px;line-height:1.8;box-shadow:inset 0 1px 0 rgba(255,255,255,.05)}
.ap p,.ap label{font-size:12.5px;line-height:1.6;opacity:.85}
.ap h3{font-weight:800;font-size:12px}
.ap .box{box-shadow:0 8px 24px rgba(0,0,0,.25);padding:14px}
.ap .prod{background:rgba(0,0,0,.35)}
.ap .prod .name{justify-content:flex-start;flex-wrap:wrap}
.ap .prod .name button{padding:3px 9px;font-size:11px;border-radius:999px;background:#22d3ee;color:#04141a;border:0}
.ap .chips{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.ap .chips button{min-width:0;padding:10px 4px;font-size:12px;font-weight:700;background:#000;color:#fff;border:1px solid #2a2a35}
.ap .chips small{font-size:11px;color:#67e8f9;opacity:1}
</style>
<main class="ap">
<div class="tabs"><button data-t="keys" class="on">Keys API</button><button data-t="reset">Reset API</button><button data-t="ip">API IP</button></div>
<section id="keys">
 <div class="box"><h3>RESELLER API AUTHENTICATION</h3>
  <div>API access token</div><div class="row"><div class="key" id="k1">••••••••••••••••</div><button data-copy="k1">Copy</button></div>
  <div>Master key (x-master-key)</div><div class="row"><div class="key" id="k2">••••••••••••••••</div><button data-copy="k2">Copy</button></div>
  <div class="row"><button id="show">Show key</button><button id="regen">Re-generate keys</button></div>
  <div>Endpoint</div><div class="row"><div class="key" id="ep"></div><button data-copy="ep">Copy</button></div></div>
 <div class="box"><h3>RESELLER API CODE</h3><button data-copy="c1">Copy code</button><pre id="c1"></pre>
  <p>1. Use the exact PID from the table. 2. Send the exact duration name. 3. Quantity 1–100; read the <code>keys</code> array.</p></div>
 <div class="box"><h3>CATALOGUE API &amp; BALANCE</h3><pre id="c2"></pre></div>
 <div class="box"><h3>PRODUCT AUTO SCAN API</h3><pre id="c3"></pre></div>
 <div class="box"><h3>PRODUCT REFERENCE TABLE</h3><input id="ps" placeholder="Search product or PID"><div id="pt">Loading…</div></div>
</section>
<section id="reset" hidden>
 <div class="stats"><div class="box">Daily limit<b id="lim">-</b></div><div class="box">Used today<b id="used">-</b></div><div class="box">Left today<b id="left">-</b></div></div>
 <div class="box"><h3>HACK IDS (PROVIDER_ID)</h3><table id="ht"></table></div>
 <div class="box"><h3>RESET API CODE</h3><button data-copy="c4">Copy code</button><pre id="c4"></pre><p>check_key is free. Only successful resets use your limit.</p></div>
</section>
<section id="ip" hidden>
 <div class="stats"><div class="box">API calls<b id="tc">0</b></div><div class="box">Successful<b id="ts">0</b></div><div class="box">Unsuccessful<b id="tf">0</b></div></div>
 <div class="box"><h3>API CALLING IPs</h3><div id="ips">No API calls yet.</div></div>
</section>
</main>
<script type="module">
import { requireAuth, backendFetch, toast, esc } from '/assets/js/app.js?v=20261216-1';
const $ = (i) => document.getElementById(i);
const EP = String(window.BACKEND_URL || '').trim().replace(/\/+$/, '') + '/api/reseller/v1';
let key = 'YOUR_API_KEY', master = 'YOUR_MASTER_KEY', shown = false;
const curl = (data, head) => `$ch = curl_init('${EP}');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query($data),
    CURLOPT_HTTPHEADER     => ['x-master-key: ${head}'],
    CURLOPT_TIMEOUT        => 40,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
]);
$res = json_decode(curl_exec($ch), true);
curl_close($ch);`;
function code() {
  const k = shown ? key : 'YOUR_API_KEY', m = shown ? master : 'YOUR_MASTER_KEY', base = `'api_key' => '${k}'`;
  $('c1').textContent = `$data = [\n    ${base},\n    'action'     => 'buy',\n    'product_id' => 'PRODUCT_PID_ID',\n    'duration'   => '1 Day',\n    'quantity'   => 10,\n];\n${curl('', m)}`;
  $('c2').textContent = `// 1) Catalogue\n$data = [${base}, 'action' => 'products'];\n// 2) Balance\n$data = [${base}, 'action' => 'balance'];\n\n${curl('', m)}\n\n// {"status":"success","balance":1500,"currency":"NRP","account_type":"pro_reseller",\n//  "products":[{"product_id":12,"name":"...","maintenance":false,\n//    "durations":[{"duration":"1 Day","price":80,"currency":"NRP"}]}]}`;
  $('c3').textContent = `$data = [${base}, 'action' => 'price_list'];\n${curl('', m)}\n\n// {"status":"success","currency":"NRP","products":[{"product_id":"12","name":"...",\n//   "image":"https://...","status":"active",\n//   "durations":[{"duration":"1 Day","price_user":128,"price_reseller":110,\n//     "price_pro":96,"status":"active"}]}]}\n// status: active | maintenance | out_of_stock`;
  $('c4').textContent = `// 1) Reset a key\n$data = [\n    ${base},\n    'action'      => 'reset_key',\n    'provider_id' => 3,\n    'key'         => 'CUSTOMER_KEY_HERE',\n];\n${curl('', m)}\n\n// {"status":"success","msg":"Device reset successfully","daily_limit":50,"used_today":4,"left_today":46}\n// {"status":"error","msg":"..."}\n\n// 2) 'action' => 'reset_providers'\n// 3) 'action' => 'reset_status'\n// 4) 'action' => 'check_key', 'provider_id' => 3, 'key' => '...'`;
}
async function reveal() { const r = await backendFetch('/api/reseller-portal/credentials/reveal'); key = r.apiKey; master = r.masterKey; }
function paint() { $('k1').textContent = shown ? key : '••••••••••••••••'; $('k2').textContent = shown ? master : '••••••••••••••••'; code(); }
const ok_ = (v) => !v.blocked && (v.approved === true || (v.approved === undefined && v.ok > 0));
async function panel() {
  const p = await backendFetch('/api/reseller-portal/panel');
  $('lim').textContent = p.limit; $('used').textContent = p.used; $('left').textContent = p.left;
  $('ht').innerHTML = '<tr><th>Hack</th><th>provider_id</th></tr>' + p.providers.map((h) => `<tr><td>${esc(h.name)}</td><td><button data-val="${esc(String(h.id))}">${esc(String(h.id))}</button></td></tr>`).join('');
  const rows = Object.entries(p.ips); let ok = 0, fail = 0;
  rows.forEach(([, v]) => { ok += v.ok || 0; fail += v.fail || 0; });
  $('tc').textContent = ok + fail; $('ts').textContent = ok; $('tf').textContent = fail;
  if (rows.length) $('ips').innerHTML = rows.map(([ip, v]) => `<div class="box"><b>${esc(ip)}</b> ${v.blocked ? '— BLOCKED' : ok_(v) ? '— APPROVED' : '— WAITING FOR APPROVAL'}<br>${(v.ok || 0) + (v.fail || 0)} calls · ${v.ok || 0} ok · ${v.fail || 0} failed<div class="row"><button data-ip="${esc(ip)}" data-b="1" class="${v.blocked ? 'on' : ''}"><i class="fas fa-ban"></i> Block</button><button data-ip="${esc(ip)}" data-b="0" class="${ok_(v) ? 'on' : ''}"><i class="fas fa-check"></i> Approve</button></div></div>`).join('');
}
document.querySelector('.ap').addEventListener('click', async (e) => {
  const b = e.target.closest('button'); if (!b) return;
  try {
    if (b.dataset.t) { document.querySelectorAll('[data-t]').forEach((x) => x.classList.toggle('on', x === b)); ['keys', 'reset', 'ip'].forEach((i) => { $(i).hidden = i !== b.dataset.t; }); if (b.dataset.t !== 'keys') await panel(); }
    else if (b.dataset.copy) { await navigator.clipboard.writeText($(b.dataset.copy).textContent); toast('Copied', 'success'); }
    else if (b.dataset.val) { await navigator.clipboard.writeText(b.dataset.val); toast('Copied', 'success'); }
    else if (b.dataset.ip) { await backendFetch('/api/reseller-portal/ip', { method: 'POST', body: JSON.stringify({ ip: b.dataset.ip, blocked: b.dataset.b === '1' }) }); await panel(); }
    else if (b.id === 'show') { if (!shown) await reveal(); shown = !shown; paint(); }
    else if (b.id === 'regen' && confirm('Make new keys? The old ones stop working.')) { const r = await backendFetch('/api/reseller-portal/credentials', { method: 'POST', body: JSON.stringify({}) }); key = r.apiKey; master = r.masterKey; shown = true; paint(); }
  } catch (err) { toast(err.message || 'Failed', 'error'); }
});
requireAuth(async () => {
  $('ep').textContent = EP; code();
  try {
    const o = await backendFetch('/api/reseller-portal/overview');
    const map = new Map();
    for (const p of o.products || []) {
      const id = String(p.pid ?? p.product_id ?? '');
      if (!map.has(id)) map.set(id, { id, name: p.row || p.name || p.product_name || '', list: [] });
      map.get(id).list.push({ d: String(p.label || p.duration || ''), price: p.price });
    }
    $('pt').innerHTML = [...map.values()].map((g) => `<div class="prod"><div class="name"><span>${esc(g.name)}</span><button data-val="${esc(g.id)}">PID ${esc(g.id)}</button></div><div class="chips">${g.list.map((x) => `<button data-val="${esc(x.d)}">${esc(x.d)}<small>NRP ${esc(String(x.price ?? '-'))}</small></button>`).join('')}</div></div>`).join('') || 'No products.';
    $('ps').oninput = () => { const q = $('ps').value.toLowerCase(); [...$('pt').children].forEach((c) => { c.hidden = !c.querySelector('.name').textContent.toLowerCase().includes(q); }); };
    if (!o.credentials) $('show').textContent = 'No key yet: press Re-generate';
  } catch (err) { toast(err.message || 'Could not load', 'error'); }
});
</script>
</body>
</html>
