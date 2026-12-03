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
            <div style="font-size:13px;line-height:1.7">Refer codes are for <b>Reseller</b> and <b>Pro Reseller</b> accounts.<span id="rfByLine"></span></div>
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
                <div class="rf-stat"><b id="rfEarn">💎 0</b><span>Cashback earned</span></div>
            </div>

            <div class="section-divider"><i class="fas fa-users"></i> Your referred users</div>
            <div id="rfList"><div class="skeleton-row" style="height:60px"></div></div>
        </div>
    </div>
</div>

<div id="rfModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%">
    <div class="prompt-header"><i class="fas fa-paper-plane"></i> TRANSFER DIAMONDS</div>
    <div class="dim" style="font-size:12px;margin-bottom:12px">To <strong id="rfToName" style="color:var(--neon-amber)"></strong> · your balance 💎 <span id="rfMyBal">—</span></div>
    <div class="field"><label><i class="fas fa-gem"></i> Amount (💎)</label>
      <input type="number" id="rfAmt" min="1" step="1" inputmode="numeric" placeholder="e.g. 100"></div>
    <button class="btn btn-solid" id="rfSend" style="width:100%;margin-bottom:8px"><i class="fas fa-paper-plane"></i> Send</button>
    <button class="btn btn-ghost" id="rfCancel" style="width:100%">Cancel</button>
  </div>
</div>

<script type="module">
// src by SRT X CHEATS. Copy right SRT X CHEATS
import { requireAuth, backendFetch, getData, toast, cacheInvalidate } from '/assets/js/app.js?v=20261120-1';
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
    $('rfRules').innerHTML = `When someone signs up with your link and buys anything, you get <b>${data.percent}% cashback</b> in diamonds (💎 100 purchase = 💎 ${data.percent}). ` +
        `You can also transfer diamonds to them. If a referred user becomes Reseller or Pro, they leave your list and cashback stops.`;
    $('rfCount').textContent = data.referrals.length;
    $('rfEarn').textContent = '💎 ' + Number(data.earnings || 0).toLocaleString('en-US');
    $('rfList').innerHTML = data.referrals.length ? data.referrals.map((r) => `
        <div class="rf-row">
            <div class="who"><b>${esc(r.name || 'New user')}</b><small>${esc(r.email)} · ${r.keys} keys · spent 💎 ${r.spent} · cashback 💎 ${r.cashback}</small></div>
            <button type="button" class="btn btn-solid" data-uid="${esc(r.uid)}" data-name="${esc(r.name || r.email || 'user')}"><i class="fas fa-paper-plane"></i> Send</button>
        </div>`).join('') : '<div class="dim" style="font-size:13px;text-align:center;padding:18px">Nobody yet. Share your link to get started.</div>';
    $('rfList').querySelectorAll('[data-uid]').forEach((b) => b.addEventListener('click', () => {
        target = b.dataset.uid; $('rfToName').textContent = b.dataset.name; $('rfAmt').value = ''; $('rfMyBal').textContent = myBal;
        $('rfModal').classList.remove('hidden'); setTimeout(() => $('rfAmt').focus(), 50);
    }));
}

async function load() {
    data = await backendFetch('/api/referral/me');
    try { myBal = Number((await getData('profile'))?.balance || 0); } catch (_) {}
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
$('rfSend').addEventListener('click', async () => {
    const amount = parseInt($('rfAmt').value, 10);
    if (!amount || amount < 1) return toast('Enter a whole amount', 'error');
    const btn = $('rfSend'); btn.disabled = true;
    try {
        const r = await backendFetch('/api/referral/transfer', { method: 'POST', body: JSON.stringify({ toUid: target, amount }) });
        myBal = r.balance; $('rfModal').classList.add('hidden');
        toast(`Sent 💎 ${amount} to ${r.toName || 'user'} ✅`, 'success');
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
