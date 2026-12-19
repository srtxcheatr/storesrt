<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
$pageTitle = 'Refer & Earn — SRT X CHEATS';
$currentPage = 'refer';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/nav.php';
?>
<style>
.rf-code{font-family:var(--font-mono);font-size:24px;font-weight:900;letter-spacing:3px;text-align:center;padding:14px;border-radius:12px;border:1px dashed var(--neon-purple);background:rgba(168,85,247,.1);margin:10px 0}
.rf-link{font-size:12px;word-break:break-all;text-align:center;color:var(--text-secondary);margin-bottom:12px}
.rf-actions{display:flex;gap:10px}.rf-actions .btn{flex:1;text-align:center}
.rf-stats{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:14px 0}
.rf-stat{padding:12px;border-radius:12px;border:1px solid var(--glass-border);background:var(--glass-panel);text-align:center}
.rf-stat b{display:block;font-family:var(--font-mono);font-size:18px;color:var(--neon-amber)}
.rf-stat span{font-size:11px;color:var(--text-secondary)}
.rf-row{display:flex;flex-wrap:wrap;align-items:center;gap:10px;padding:12px;border-radius:12px;border:1px solid var(--glass-border);background:var(--glass-panel);margin-bottom:8px}
.rf-row .who{flex:1 1 150px;min-width:0}
.rf-row .who b{display:block;font-size:13px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.rf-row .who small{display:block;font-size:11px;line-height:1.5;color:var(--text-secondary);white-space:normal;word-break:normal;overflow-wrap:anywhere;writing-mode:horizontal-tb}
.rf-row .btn{flex:0 0 auto;width:auto!important;min-width:84px;display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:8px 14px;font-size:12px;margin:0}
.rf-note{font-size:12px;line-height:1.6;color:var(--text-secondary);margin-top:10px}
</style>

<div class="term-window">
    <div class="term-content">
        <div class="prompt-header"><i class="fas fa-user-plus"></i> REFER &amp; EARN</div>

        <div class="panel" id="rfLocked" style="display:none">
            <div style="font-size:13px;line-height:1.7">Refer &amp; Earn is for <b>User</b>, <b>Reseller</b> and <b>Pro Reseller</b> accounts.<span id="rfByLine"></span></div>
        </div>

        <div id="rfMain" style="display:none">
            <div class="panel">
                <div class="dim" style="font-size:11px;letter-spacing:.8px;font-weight:800">YOUR REFER CODE</div>
                <div class="rf-code" id="rfCode">—</div>
                <div class="rf-link" id="rfLink">—</div>
                <div class="rf-actions">
                    <button type="button" class="btn btn-solid" id="rfCopy"><i class="fas fa-copy"></i> Copy link</button>
                    <button type="button" class="btn btn-ghost" id="rfShare"><i class="fas fa-share-nodes"></i> Share</button>
                </div>
                <div class="rf-note" id="rfRules"></div>
            </div>

            <div class="rf-stats">
                <div class="rf-stat"><b id="rfCount">0</b><span>Referred users</span></div>
                <div class="rf-stat"><b id="rfEarn">0</b><span>Earned (1%)</span></div>
                <div class="rf-stat" style="grid-column:1/-1"><b id="rfBal">0</b><span>Your balance (funds + earned) — you can transfer it to your referred users</span></div>
            </div>

            <div class="section-divider"><i class="fas fa-users"></i> Your referred users</div>
            <div id="rfList"><div class="skeleton-row" style="height:60px"></div></div>
        </div>
    </div>
</div>

<div id="rfModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%">
    <div class="prompt-header"><i class="fas fa-paper-plane"></i> TRANSFER BALANCE</div>
    <div class="dim" style="font-size:12px;margin-bottom:12px">To <strong id="rfToName" style="color:var(--neon-amber)"></strong> · your balance <span id="rfMyBal">—</span></div>
    <div class="field"><label><i class="fas fa-coins"></i> Amount (NRP)</label>
      <input type="number" id="rfAmt" min="1" step="0.01" inputmode="decimal" placeholder="e.g. 100">
      <div class="dim" id="rfAmtHint" style="font-size:11px;margin-top:4px"></div></div>
    <button class="btn btn-solid" id="rfSend" style="width:100%;margin-bottom:8px"><i class="fas fa-paper-plane"></i> Send</button>
    <button class="btn btn-ghost" id="rfCancel" style="width:100%">Cancel</button>
  </div>
</div>

<script type="module">
// src by SRT X CHEATS. Copy right SRT X CHEATS
import { requireAuth, backendFetch, getData, toast, cacheInvalidate } from '/assets/js/app.js?v=20261216-1';
const $ = (id) => document.getElementById(id);
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
let data = null, target = null, myBal = 0;

const link = () => `${location.origin}/login.php?ref=${encodeURIComponent(data.code)}`;

function render() {
    if (!data.eligible) {
        $('rfLocked').style.display = 'block'; $('rfMain').style.display = 'none';
        if (data.referredBy) $('rfByLine').textContent = ` You joined through ${data.referredBy.name || 'a reseller'}.`;
        return;
    }
    $('rfLocked').style.display = 'none'; $('rfMain').style.display = 'block';
    $('rfCode').textContent = data.code; $('rfLink').textContent = link();
    const M = window.srtxMoney, money = (n) => (M ? M.usd(n) : n);
    $('rfRules').innerHTML = `Everyone who signs up with your link pays <b>their own price + ${data.percent}%</b> on every product, and that <b>${data.percent}% is paid to you</b>. ` +
        `<br>• User referred: price 20 + ${data.percent}% = <b>20.20</b> (you earn 0.20)` +
        `<br>• Reseller referred: price 10 + ${data.percent}% = <b>10.10</b> (you earn 0.10)` +
        `<br>• Pro referred: price 5 + ${data.percent}% = <b>5.05</b> (you earn 0.05)` +
        `<br>Your earned ${data.percent}% goes to your balance, and you can transfer your balance (funds + earned) to the people you referred.`;
    $('rfCount').textContent = data.referrals.length;
    $('rfEarn').textContent = money(data.earnings || 0);
    $('rfBal').textContent = money(myBal);
    const roleName = { user: 'User', reseller: 'Reseller', pro_reseller: 'Pro' };
    $('rfList').innerHTML = data.referrals.length ? data.referrals.map((r) => `
        <div class="rf-row">
            <div class="who"><b>${esc(r.name || 'New user')} <span class="dim" style="font-size:10px">· ${esc(roleName[r.role] || 'User')}</span></b><small>${esc(r.email)} · ${r.keys} keys · spent ${money(r.spent)} · you earned ${money(r.fee)}</small></div>
            <button type="button" class="btn btn-solid" data-uid="${esc(r.uid)}" data-name="${esc(r.name || r.email || 'user')}"><i class="fas fa-paper-plane"></i> Send</button>
        </div>`).join('') : '<div class="dim" style="font-size:13px;text-align:center;padding:18px">Nobody yet. Share your link to get started.</div>';
    $('rfList').querySelectorAll('[data-uid]').forEach((b) => b.addEventListener('click', () => {
        target = b.dataset.uid; $('rfToName').textContent = b.dataset.name; $('rfAmt').value = ''; $('rfMyBal').textContent = (window.srtxMoney ? srtxMoney.usd(myBal) : myBal) + ' (' + myBal + ' NRP)'; $('rfAmtHint').textContent = '';
        $('rfModal').classList.remove('hidden'); setTimeout(() => $('rfAmt').focus(), 50);
    }));
}

async function load() {
    data = await backendFetch('/api/referral/me');
    myBal = Number(data.balance || 0);
    render();
}

$('rfCopy').addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(link()); toast('Link copied ✅', 'success'); }
    catch (_) { toast(link(), 'success'); }
});
$('rfShare').addEventListener('click', async () => {
    const text = `Join SRT X CHEATS with my refer code ${data.code}`;
    if (navigator.share) { try { await navigator.share({ title: 'SRT X CHEATS', text, url: link() }); } catch (_) {} }
    else { try { await navigator.clipboard.writeText(`${text}\n${link()}`); toast('Link copied ✅', 'success'); } catch (_) {} }
});
$('rfCancel').addEventListener('click', () => $('rfModal').classList.add('hidden'));
$('rfAmt').addEventListener('input', () => { const v = parseFloat($('rfAmt').value); $('rfAmtHint').textContent = v > 0 && window.srtxMoney ? '≈ ' + srtxMoney.usd(v) : ''; });
$('rfSend').addEventListener('click', async () => {
    const amount = Math.round(parseFloat($('rfAmt').value) * 100) / 100;
    if (!(amount >= 1)) return toast('Enter an amount of at least 1', 'error');
    if (amount > myBal) return toast('Not enough balance', 'error');
    const btn = $('rfSend'); btn.disabled = true;
    try {
        const r = await backendFetch('/api/referral/transfer', { method: 'POST', body: JSON.stringify({ toUid: target, amount }) });
        myBal = r.balance; $('rfModal').classList.add('hidden');
        toast(`Sent ${amount} NRP to ${r.toName || 'user'} ✅`, 'success');
        try { cacheInvalidate('profile'); await getData('profile', { force: true }); } catch (_) {}
        await load();
    } catch (e) { toast(e.message || 'Transfer failed', 'error'); }
    finally { btn.disabled = false; }
});

requireAuth(async () => { try { await load(); } catch (e) { toast(e.message || 'Could not load', 'error'); } });
</script>

<?php require __DIR__ . '/includes/copyright.php'; ?>
</body>
</html>
