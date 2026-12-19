<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
$pageTitle = 'Sub Reseller — SRT X CHEATS';
$currentPage = 'subreseller';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/nav.php';
?>
<style>
.sr-stats{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:10px 0 14px}
.sr-stat{padding:12px;border-radius:12px;border:1px solid var(--glass-border);background:var(--glass-panel);text-align:center}
.sr-stat b{display:block;font-family:var(--font-mono);font-size:18px;color:var(--neon-amber)}
.sr-stat span{font-size:11px;color:var(--text-secondary)}
.sr-note{font-size:12.5px;line-height:1.7;color:var(--text-secondary)}
.sr-calc{margin-top:10px;padding:12px;border-radius:12px;border:1px dashed var(--neon-purple);background:rgba(168,85,247,.08);font-size:13px;line-height:1.9}
.sr-calc b{font-family:var(--font-mono)}
.sr-row{padding:12px;border-radius:12px;border:1px solid var(--glass-border);background:var(--glass-panel);margin-bottom:10px}
.sr-row .top{display:flex;align-items:center;gap:8px;justify-content:space-between;flex-wrap:wrap}
.sr-row .top b{font-size:14px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:60%}
.sr-row small{display:block;font-size:11.5px;line-height:1.6;color:var(--text-secondary);margin-top:4px}
.sr-row .acts{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;align-items:center}
.sr-row .acts .btn{width:auto!important;flex:0 0 auto;padding:8px 12px;font-size:12px;margin:0}
.sr-row select,.sr-sel{padding:8px 10px;border-radius:10px;border:1px solid var(--glass-border);background:var(--glass-panel);color:inherit;font-size:13px}
.sr-cred{font-family:var(--font-mono);font-size:15px;line-height:2;padding:12px;border-radius:12px;border:1px dashed var(--neon-green);background:rgba(34,197,94,.08);word-break:break-all;text-align:left}
</style>

<div class="term-window">
  <div class="term-content">
    <div class="prompt-header"><i class="fas fa-sitemap"></i> SUB RESELLER</div>

    <div class="panel" id="srLocked" style="display:none">
      <div style="font-size:13px;line-height:1.7">Sub Reseller is only for <b>PRO RESELLER</b> accounts.</div>
    </div>

    <div id="srMain" style="display:none">
      <div class="sr-stats">
        <div class="sr-stat"><b id="srCount">0</b><span>Sub resellers</span></div>
        <div class="sr-stat"><b id="srEarn">$0.00</b><span>Profit earned</span></div>
      </div>

      <div class="panel">
        <div class="dim" style="font-size:11px;letter-spacing:.8px;font-weight:800">HOW IT WORKS</div>
        <div class="sr-note" style="margin-top:6px">
          Create a Sub Reseller for <b><span id="srCost">800</span></b>. Choose the profit you want on every key they buy
          (0, 10, 20, 30, 40 or 50&nbsp;%). They log in on the <b>Pro Login</b> tab with the username and password you give them.
          Send them balance (minimum <b><span id="srMin">100</span></b>) so they can buy.
        </div>
        <div class="sr-calc" id="srCalc"></div>
        <div style="display:flex;gap:8px;align-items:center;margin-top:10px;flex-wrap:wrap">
          <span class="sr-note">Try a price:</span>
          <input type="number" id="srTry" value="5.5" step="0.01" min="0" inputmode="decimal" class="sr-sel" style="width:100px">
          <select id="srTryPct" class="sr-sel"></select>
        </div>
      </div>

      <div class="panel" style="margin-top:12px">
        <div class="prompt-header"><i class="fas fa-user-plus"></i> NEW SUB RESELLER</div>
        <div class="field"><label><i class="fas fa-user"></i> Name <span class="dim">(optional)</span></label><input type="text" id="srName" maxlength="40" placeholder="e.g. Ram shop"></div>
        <div class="field"><label><i class="fas fa-at"></i> Username <span class="dim">(optional, auto if empty)</span></label><input type="text" id="srUser" maxlength="24" autocapitalize="off" autocomplete="off" placeholder="letters, numbers, . - _"></div>
        <div class="field"><label><i class="fas fa-percent"></i> Your profit</label><select id="srPct" class="sr-sel" style="width:100%"></select></div>
        <button class="btn btn-solid" id="srCreate" style="width:100%"><i class="fas fa-gem"></i> Create for <span class="srCostTxt">800</span></button>
        <div class="dim" style="font-size:11.5px;margin-top:8px">Your balance: <span id="srBal">—</span></div>
      </div>

      <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;margin:16px 0 8px">
        <div class="section-divider" style="margin:0;flex:1"><i class="fas fa-users"></i> Your sub resellers</div>
        <span style="display:flex;gap:6px;align-items:center"><select id="srAllPct" class="sr-sel"></select><button class="btn btn-ghost" id="srAllBtn" style="width:auto;padding:8px 12px;font-size:12px">Set for all</button></span>
      </div>
      <div id="srList"><div class="skeleton-row" style="height:70px"></div></div>
    </div>
  </div>
</div>

<div id="srModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%">
    <div class="prompt-header" id="srModalTitle"></div>
    <div id="srModalBody"></div>
    <button class="btn btn-ghost" id="srModalClose" style="width:100%;margin-top:10px">Close</button>
  </div>
</div>

<script type="module">
// src by SRT X CHEATS. Copy right SRT X CHEATS
import { requireAuth, backendFetch, getData, toast, cacheInvalidate } from '/assets/js/app.js?v=20261216-1';
const $ = (id) => document.getElementById(id);
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const r2 = (v) => Math.round((Number(v) + Number.EPSILON) * 100) / 100;
let data = null;

const post = (path, body) => backendFetch('/api/sub-reseller' + path, { method: 'POST', body: JSON.stringify(body || {}) });
const pctOptions = (sel) => { const list = data.percents.slice(); if (sel != null && !list.includes(sel)) list.unshift(sel); return list.map((p) => `<option value="${p}"${p === sel ? ' selected' : ''}>${p}%</option>`).join(''); };   // 10% ... 100%, change any time
function showModal(title, html) { $('srModalTitle').innerHTML = title; $('srModalBody').innerHTML = html; $('srModal').classList.remove('hidden'); }
$('srModalClose').onclick = () => $('srModal').classList.add('hidden');

function calc() {
    const base = Number($('srTry').value) || 0, pct = Number($('srTryPct').value) || 0;
    const price = r2(base * (1 + pct / 100)), profit = r2(price - base);
    $('srCalc').innerHTML = `Your Pro price: <b>${base}</b><br>Sub reseller pays: <b>${base} + ${pct}% = ${price}</b><br>` +
        `After the sale: <b>${base}</b> is the dashboard price, <b style="color:var(--neon-green)">+${profit}</b> is your profit`;
}
function creds(c) {
    return `<div class="sr-cred">Username: <b>${esc(c.username)}</b><br>Password: <b>${esc(c.password)}</b></div>
      <div class="dim" style="font-size:11.5px;margin-top:8px">Save this now — the password is shown only once. Your sub reseller logs in on the <b>Pro Login</b> tab.</div>
      <button class="btn btn-solid" id="srCopyCred" style="width:100%;margin-top:10px"><i class="fas fa-copy"></i> Copy</button>`;
}
function bindCopy(c) {
    const b = $('srCopyCred'); if (!b) return;
    b.onclick = async () => { const t = `Username: ${c.username}\nPassword: ${c.password}`; try { await navigator.clipboard.writeText(t); toast('Copied ✅', 'success'); } catch (_) { toast(t, 'success'); } };
}

function render() {
    if (data.locked) { $('srLocked').style.display = 'block'; $('srMain').style.display = 'none'; return; }
    $('srLocked').style.display = 'none'; $('srMain').style.display = 'block';
    $('srCost').textContent = srtxMoney.usd(data.cost); $('srMin').textContent = srtxMoney.usd(data.minTransfer);
    document.querySelectorAll('.srCostTxt').forEach((e) => { e.textContent = srtxMoney.usd(data.cost); });
    $('srCount').textContent = data.subs.length; $('srEarn').textContent = srtxMoney.usd(data.earnings || 0);
    $('srBal').textContent = srtxMoney.usd(data.balance);
    if (!$('srPct').options.length) { $('srPct').innerHTML = pctOptions(10); $('srTryPct').innerHTML = pctOptions(10); $('srAllPct').innerHTML = pctOptions(10); }
    calc();
    $('srList').innerHTML = data.subs.length ? data.subs.map((s) => `
      <div class="sr-row" data-uid="${esc(s.uid)}" data-name="${esc(s.name || s.username)}">
        <div class="top"><b>${esc(s.name || s.username)}</b><span class="dim" style="font-size:12px">@${esc(s.username)}</span></div>
        <small>Balance ${srtxMoney.usd(s.balance)} · ${s.keys} keys · spent ${srtxMoney.usd(s.spent)} · your profit from them ${srtxMoney.usd(s.profit)}</small>
        <div class="acts">
          <select class="sr-sel" data-act="pct">${pctOptions(s.percent)}</select>
          <button class="btn btn-solid" data-act="send"><i class="fas fa-paper-plane"></i> Send credit</button>
          <button class="btn btn-ghost" data-act="pw"><i class="fas fa-key"></i> New password</button>
        </div>
      </div>`).join('') : '<div class="dim" style="font-size:13px;text-align:center;padding:18px">No sub resellers yet.</div>';
    $('srList').querySelectorAll('.sr-row').forEach((row) => {
        const uid = row.dataset.uid, name = row.dataset.name;
        row.querySelector('[data-act="pct"]').onchange = async (e) => {
            try { await post('/percent', { uid, percent: Number(e.target.value) }); toast(`Profit set to ${e.target.value}% ✅`, 'success'); }
            catch (err) { toast(err.message || 'Could not save', 'error'); load(); }
        };
        row.querySelector('[data-act="pw"]').onclick = async () => {
            if (!confirm(`Create a new password for ${name}? The old one stops working.`)) return;
            try { const c = await post('/reset-password', { uid }); showModal('<i class="fas fa-key"></i> NEW PASSWORD', creds(c)); bindCopy(c); }
            catch (err) { toast(err.message || 'Failed', 'error'); }
        };
        row.querySelector('[data-act="send"]').onclick = () => {
            showModal('<i class="fas fa-paper-plane"></i> SEND DIAMONDS',
              `<div class="dim" style="font-size:12px;margin-bottom:12px">To <strong style="color:var(--neon-amber)">${esc(name)}</strong> · your balance ${srtxMoney.usd(data.balance)}</div>
               <div class="field"><label><i class="fas fa-gem"></i> Amount in NRP (min ${data.minTransfer} = ${srtxMoney.usd(data.minTransfer)})</label><input type="number" id="srAmt" min="${data.minTransfer}" step="1" inputmode="decimal" placeholder="e.g. ${data.minTransfer}"></div>
               <button class="btn btn-solid" id="srSend" style="width:100%"><i class="fas fa-paper-plane"></i> Send</button>`);
            $('srSend').onclick = async () => {
                const amount = Number($('srAmt').value);
                if (!(amount >= data.minTransfer)) return toast(`Minimum is ${srtxMoney.usd(data.minTransfer)}`, 'error');
                const b = $('srSend'); b.disabled = true;
                try { const r = await post('/transfer', { uid, amount }); $('srModal').classList.add('hidden'); toast(`Sent ${srtxMoney.usd(amount)} to ${r.toName || 'sub reseller'} ✅`, 'success'); await refreshProfile(); await load(); }
                catch (err) { toast(err.message || 'Transfer failed', 'error'); } finally { b.disabled = false; }
            };
        };
    });
}
async function refreshProfile() { try { cacheInvalidate('profile'); await getData('profile', { force: true }); } catch (_) {} }

async function load() {
    try { data = await backendFetch('/api/sub-reseller/me'); }
    catch (e) { if (e.code === 'NOT_PRO' || /only for PRO/i.test(e.message || '')) data = { locked: true }; else throw e; }
    render();
}

['srTry', 'srTryPct'].forEach((id) => $(id).addEventListener('input', calc));
$('srAllBtn').onclick = async () => {
    const pct = Number($('srAllPct').value);
    if (!confirm(`Set ${pct}% profit for ALL your sub resellers?`)) return;
    try { await post('/percent-all', { percent: pct }); toast('Updated ✅', 'success'); await load(); } catch (e) { toast(e.message || 'Failed', 'error'); }
};
$('srCreate').onclick = async () => {
    if (!confirm(`Create a Sub Reseller for ${srtxMoney.usd(data.cost)}?`)) return;
    const b = $('srCreate'); b.disabled = true;
    try {
        const c = await post('/create', { name: $('srName').value.trim(), username: $('srUser').value.trim(), percent: Number($('srPct').value) });
        $('srName').value = ''; $('srUser').value = '';
        showModal('<i class="fas fa-circle-check" style="color:var(--neon-green)"></i> SUB RESELLER CREATED', creds(c)); bindCopy(c);
        await refreshProfile(); await load();
    } catch (e) { toast(e.message || 'Could not create', 'error'); } finally { b.disabled = false; }
};

requireAuth(async () => { try { await load(); } catch (e) { toast(e.message || 'Could not load', 'error'); } });
</script>

<?php require __DIR__ . '/includes/copyright.php'; ?>
</body>
</html>
