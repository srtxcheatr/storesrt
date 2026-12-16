<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
$pageTitle = 'PRO Reseller ID — SRT X CHEATS';
$currentPage = 'proid';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/nav.php';
?>
<style>
.pi-cred{font-family:var(--font-mono);font-size:15px;line-height:2;padding:12px;border-radius:12px;border:1px dashed var(--neon-green);background:rgba(34,197,94,.08);word-break:break-all}
.pi-row{display:flex;flex-wrap:wrap;align-items:center;gap:10px;padding:12px;border-radius:12px;border:1px solid var(--glass-border);background:var(--glass-panel);margin-bottom:8px}
.pi-row .who{flex:1 1 150px;min-width:0}.pi-row .who b{display:block;font-size:13px}
.pi-row .who small{display:block;font-size:11px;line-height:1.5;color:var(--text-secondary)}
.pi-row .btn{flex:0 0 auto;width:auto!important;padding:8px 14px;font-size:12px;margin:0}
.pi-note{font-size:12.5px;line-height:1.7;color:var(--text-secondary)}
</style>

<div class="term-window">
  <div class="term-content">
    <div class="prompt-header"><i class="fas fa-crown" style="color:var(--neon-amber)"></i> PRO RESELLER ID</div>

    <div class="panel" id="piBuy">
      <div class="pi-note">
        Buy a <b>PRO RESELLER</b> login for <b><span id="piCost">800</span></b>. You get a <b>username and password</b>.
        Open the login page, choose the <b>Pro Login</b> tab and sign in — the Pro dashboard has the lowest prices and the
        <b>Sub Reseller</b> tools.
      </div>
      <div class="field" style="margin-top:12px"><label><i class="fas fa-user"></i> Name <span class="dim">(optional)</span></label><input type="text" id="piName" maxlength="40" placeholder="e.g. My pro shop"></div>
      <button class="btn btn-solid" id="piBtn" style="width:100%"><i class="fas fa-gem"></i> Buy for <span class="piCostTxt">800</span></button>
      <div class="dim" style="font-size:11.5px;margin-top:8px">Your balance: <span id="piBal">—</span></div>
    </div>
    <div class="panel" id="piNo" style="display:none"><div style="font-size:13px;line-height:1.7">PRO IDs can be bought from a normal <b>User</b> or <b>Reseller</b> account.</div></div>

    <div class="section-divider"><i class="fas fa-id-card"></i> Your PRO IDs</div>
    <div id="piList"><div class="skeleton-row" style="height:60px"></div></div>
  </div>
</div>

<div id="piModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%">
    <div class="prompt-header" id="piModalTitle"></div>
    <div id="piModalBody"></div>
    <button class="btn btn-ghost" id="piModalClose" style="width:100%;margin-top:10px">Close</button>
  </div>
</div>

<script type="module">
// src by SRT X CHEATS. Copy right SRT X CHEATS
import { requireAuth, backendFetch, getData, toast, cacheInvalidate } from '/assets/js/app.js?v=20261120-1';
const $ = (id) => document.getElementById(id);
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
let data = null;

function credsHtml(c) {
    return `<div class="pi-cred">User name: <b>${esc(c.username)}</b><br>Password: <b>${esc(c.password)}</b></div>
      <div class="dim" style="font-size:11.5px;margin-top:8px">Save it now — the password is shown only once. Log in from the login page → <b>Pro Login</b>.</div>
      <button class="btn btn-solid" id="piCopy" style="width:100%;margin-top:10px"><i class="fas fa-copy"></i> Copy</button>`;
}
function showCreds(title, c) {
    $('piModalTitle').innerHTML = title; $('piModalBody').innerHTML = credsHtml(c); $('piModal').classList.remove('hidden');
    $('piCopy').onclick = async () => { const t = `User name: ${c.username}\nPassword: ${c.password}`; try { await navigator.clipboard.writeText(t); toast('Copied ✅', 'success'); } catch (_) { toast(t, 'success'); } };
}
$('piModalClose').onclick = () => $('piModal').classList.add('hidden');

function render() {
    document.querySelectorAll('.piCostTxt').forEach((e) => { e.textContent = srtxMoney.usd(data.cost); }); $('piCost').textContent = srtxMoney.usd(data.cost);
    $('piBal').textContent = srtxMoney.usd(data.balance);
    $('piBuy').style.display = data.canBuy ? 'block' : 'none'; $('piNo').style.display = data.canBuy ? 'none' : 'block';
    $('piList').innerHTML = data.ids.length ? data.ids.map((i) => `
      <div class="pi-row"><div class="who"><b>${esc(i.name || i.username)}</b><small>@${esc(i.username)} · balance ${srtxMoney.usd(i.balance)} · ${i.keys} keys</small></div>
      <button type="button" class="btn btn-ghost" data-uid="${esc(i.uid)}"><i class="fas fa-key"></i> New password</button></div>`).join('')
      : '<div class="dim" style="font-size:13px;text-align:center;padding:18px">No PRO ID yet.</div>';
    $('piList').querySelectorAll('[data-uid]').forEach((b) => b.onclick = async () => {
        if (!confirm('Create a new password? The old one stops working.')) return;
        try { const c = await backendFetch('/api/pro-id/reset-password', { method: 'POST', body: JSON.stringify({ uid: b.dataset.uid }) }); showCreds('<i class="fas fa-key"></i> NEW PASSWORD', c); }
        catch (e) { toast(e.message || 'Failed', 'error'); }
    });
}
async function load() { data = await backendFetch('/api/pro-id/mine'); render(); }

$('piBtn').onclick = async () => {
    if (!confirm(`Buy a PRO RESELLER login for ${srtxMoney.usd(data.cost)}?`)) return;
    const b = $('piBtn'); b.disabled = true;
    try {
        const c = await backendFetch('/api/pro-id/buy', { method: 'POST', body: JSON.stringify({ name: $('piName').value.trim() }) });
        $('piName').value = '';
        showCreds('<i class="fas fa-circle-check" style="color:var(--neon-green)"></i> PRO ID READY', c);
        try { cacheInvalidate('profile'); await getData('profile', { force: true }); } catch (_) {}
        await load();
    } catch (e) { toast(e.message || 'Could not buy', 'error'); } finally { b.disabled = false; }
};

requireAuth(async () => { try { await load(); } catch (e) { toast(e.message || 'Could not load', 'error'); } });
</script>

<?php require __DIR__ . '/includes/copyright.php'; ?>
</body>
</html>
