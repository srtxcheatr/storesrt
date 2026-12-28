<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
$pageTitle = 'SRT X CHEATS — BALANCE LOAD';
require_once __DIR__ . '/../includes/head.php';
require_once __DIR__ . '/../includes/nav.php';
?>
<style>
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.owner-wrap{max-width:620px;margin:0 auto;padding:22px 14px 90px}
.owner-card{padding:20px}
.owner-title{font-family:var(--font-display);font-size:18px;font-weight:900;letter-spacing:.5px;margin-bottom:6px}
.owner-sub{font-size:12px;color:var(--text-secondary);margin-bottom:14px}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */

.owner-balance-line{font-size:13px;color:var(--text-secondary);margin-bottom:16px}
.owner-balance-line strong{color:var(--neon-amber);font-family:var(--font-mono);font-weight:800}

.warning-banner{display:flex;gap:10px;align-items:flex-start;padding:13px 14px;border-radius:12px;background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.35);margin-bottom:12px;font-size:12px;color:var(--neon-red);line-height:1.55}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.warning-banner strong{color:#fff}

.contact-limited-banner{display:flex;gap:10px;align-items:flex-start;padding:13px 14px;border-radius:12px;background:rgba(255,176,32,.08);border:1px solid rgba(255,176,32,.3);margin-bottom:18px;font-size:12px;color:#ffb020;line-height:1.55}

.amt-section-label{font-size:12px;font-weight:700;color:var(--text-secondary);margin:4px 0 8px}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.amt-chip-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.amt-chip{padding:11px 8px;border-radius:10px;border:1px solid var(--glass-border);background:var(--glass-panel);color:var(--text-primary);font-weight:700;font-size:13px;font-family:var(--font-mono);cursor:pointer;transition:border-color .15s ease,background .15s ease,color .15s ease}
.amt-chip:hover{border-color:var(--neon-purple)}
.amt-chip.active{border-color:var(--neon-purple);background:rgba(168,85,247,.14);color:var(--neon-purple)}

/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.profile-missing-note{display:flex;gap:8px;align-items:flex-start;font-size:11.5px;color:var(--neon-amber);margin-top:10px;line-height:1.5}
.profile-missing-note a{color:var(--neon-amber);text-decoration:underline}

#depositBtn:disabled{opacity:.55;cursor:not-allowed}

/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.clear-cache-btn{flex:none;display:inline-flex;align-items:center;gap:6px;padding:8px 12px;border-radius:10px;font-size:11px;font-weight:800;
  font-family:inherit;letter-spacing:.3px;cursor:pointer;color:#bfdbfe;background:#1e3a8a;border:1px solid #3b82f6}
.clear-cache-btn:active{transform:scale(.97)}
.clear-cache-btn:disabled{opacity:.6}
.pay-or{display:flex;align-items:center;gap:10px;margin:12px 0 2px;font-size:11px;color:var(--text-secondary)}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.pay-or:before,.pay-or:after{content:"";flex:1;height:1px;background:var(--glass-border)}
.qr-full{position:fixed;inset:0;z-index:1100;display:flex;flex-direction:column;background:#05060d;
  padding:max(10px,env(safe-area-inset-top)) 12px max(12px,env(safe-area-inset-bottom))}
.qr-full.hidden{display:none}
.qr-top{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:4px 2px 10px}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.qr-top .amt{font-family:var(--font-mono);font-weight:800;font-size:15px;color:var(--neon-amber)}
.qr-top .hint{font-size:11px;color:var(--text-secondary)}
.qr-close{width:38px;height:38px;border-radius:50%;border:1px solid var(--glass-border);background:var(--glass-panel);color:var(--text-primary);font-size:16px;cursor:pointer}
.qr-img-wrap{flex:1;min-height:0;display:flex;align-items:center;justify-content:center}
.qr-img-wrap img{max-width:100%;max-height:100%;object-fit:contain;border-radius:14px}
/* src by SRT X CHEATS. Copy right SRT X CHEATS */
.qr-bottom{padding-top:10px}
.pending-note{background:rgba(156,163,175,.2);border:1px solid rgba(156,163,175,.4);border-radius:12px;padding:14px;
  font-size:13px;line-height:1.7;color:var(--text-primary);text-align:left}
</style>

<main class="page-shell">
<div class="owner-wrap">
  <?php require __DIR__ . '/../includes/topup-warning.php'; ?>
  <div class="panel owner-card">
    <div class="owner-title" style="display:flex;align-items:center;justify-content:space-between;gap:10px">
      <span><i class="fas fa-wallet" style="color:var(--neon-purple)"></i> BALANCE LOAD</span>
      <button type="button" id="clearCacheBtn" class="clear-cache-btn" data-no-busy><i class="fas fa-broom"></i> Clear cache</button>
    </div>
    <div class="owner-sub">Pay with QR, or deposit through our Telegram bot — your details are filled in for you.</div>

    <div class="owner-balance-line">Current balance: <strong id="ownerBalance">—</strong></div>

    <div class="warning-banner">
      <i class="fas fa-triangle-exclamation" style="margin-top:1px"></i>
      <span>Once a deposit is added to your balance it <strong>cannot be refunded</strong>. This is our policy — please confirm the amount before sending.</span>
    </div>


    <div class="amt-section-label" id="amtLabel">Choose an amount</div>
    <div class="amt-chip-grid" id="amountPresets"></div>

    <div class="field" style="margin-top:14px" id="customField">
      <label><i class="fas fa-pen"></i> Or enter a custom amount (NRP)</label>
      <input type="number" id="customAmount" placeholder="e.g. 500" min="100" step="1" inputmode="numeric">
    </div>

    <div class="dim" id="payHint" style="font-size:12.5px;text-align:center;margin-top:10px;min-height:18px"></div>

    <div class="profile-missing-note hidden" id="profileMissingNote">
      <i class="fas fa-circle-info"></i> Your name/number isn't set yet. <a href="/profile.php">Complete your profile</a> first so the owner can identify your deposit.
    </div>

    <button type="button" class="btn btn-solid" id="qrPayBtn" style="margin-top:16px;width:100%">
      <span class="btn-text"><i class="fas fa-qrcode"></i> Pay with QR</span>
    </button>
    <div class="pay-or">or</div>
    <button type="button" class="btn btn-ghost" id="depositBtn" style="margin-top:8px;width:100%">
      <i class="fab fa-telegram" style="color:#29a9eb"></i> Deposit via Telegram
    </button>
    <div class="dim" style="font-size:11.5px;text-align:center;margin-top:8px;line-height:1.5">The bot shows the store QR, asks the amount and your eSewa transaction code.</div>
  </div>
</div>

<div id="qrFull" class="qr-full hidden">
  <div class="qr-top">
    <div><div class="amt" id="qrAmt">Rs 0</div><div class="hint">Pay exactly this amount, then tap “I have paid”.</div></div>
    <button type="button" class="qr-close" id="qrClose" aria-label="Close"><i class="fas fa-xmark"></i></button>
  </div>
  <div class="qr-img-wrap"><img src="/assets/img/srtx-pay-qr.jpg?v=1" alt="Scan and pay"></div>
  <div class="qr-bottom"><button type="button" class="btn btn-solid" id="qrPaidBtn" style="width:100%"><i class="fas fa-check"></i> I have paid</button></div>
</div>

<div id="txModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%">
    <div class="prompt-header"><i class="fas fa-hashtag"></i> SEND TRANSACTION ID</div>
    <div class="dim" style="font-size:12px;margin-bottom:12px">Amount: <strong id="txAmt" style="color:var(--neon-amber)"></strong>. We check your payment with this ID.</div>
    <div class="field"><label><i class="fas fa-receipt"></i> Transaction ID</label>
      <input type="text" id="txCode" placeholder="Enter transaction ID" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="20" inputmode="text" aria-describedby="txErr"></div>
    <div id="txErr" role="alert" style="display:none;margin:0 0 10px;padding:9px 11px;border-radius:10px;font-size:12.5px;line-height:1.45;color:#fecaca;background:rgba(239,68,68,.14);border:1px solid rgba(239,68,68,.55)"><i class="fas fa-triangle-exclamation"></i> <span id="txErrText"></span></div>
    <button class="btn btn-solid" id="txSendBtn" style="margin-bottom:8px;position:relative;width:100%">
      <span class="btn-text"><i class="fas fa-paper-plane"></i> Send</span>
      <span class="btn-spinner"><span class="spinner"></span></span>
    </button>
    <button class="btn btn-ghost" id="txBackBtn" style="width:100%"><i class="fas fa-arrow-left"></i> Back to QR</button>
  </div>
</div>


<!-- eSewa auto-verified deposit: step 1 name, step 2 QR, step 3 live check -->
<div id="esNameModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%">
    <div class="prompt-header"><i class="fas fa-wallet"></i> COMPLETE DEPOSIT</div>
    <div class="dim" style="font-size:12px;margin-bottom:12px">Amount: <strong id="esAmtLbl" style="color:var(--neon-amber)"></strong></div>
    <div class="field"><label><i class="fas fa-user"></i> Your eSewa account name</label>
      <input type="text" id="esSender" placeholder="Enter your eSewa account name" autocomplete="off" maxlength="60"></div>
    <div class="dim" style="font-size:11.5px;margin:-4px 0 12px">Enter the exact sender name you will pay from, so we can verify your payment instantly.</div>
    <div id="esNameErr" role="alert" style="display:none;margin:0 0 10px;font-size:12.5px;color:#fecaca"></div>
    <div style="display:flex;gap:8px">
      <button class="btn btn-ghost" id="esNameCancel" style="flex:1">Cancel</button>
      <button class="btn btn-solid" id="esNamePay" style="flex:1;position:relative"><span class="btn-text">PAY</span><span class="btn-spinner"><span class="spinner"></span></span></button>
    </div>
  </div>
</div>

<div id="esPayModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%;max-height:92vh;overflow:auto;text-align:center">
    <div class="prompt-header" style="justify-content:center"><i class="fas fa-qrcode"></i> SCAN &amp; PAY</div>
    <div style="font-size:26px;font-weight:800;color:#22c55e" id="esPayAmt"></div>
    <div class="dim" style="font-size:12px;margin-bottom:8px">You receive: <strong id="esPayDia" style="color:var(--neon-amber)"></strong></div>
    <div class="dim" style="font-size:12px">Ref: <code id="esRef"></code> <span style="opacity:.7">(add it in the remarks if you can)</span></div>
    <div class="qr-img-wrap" style="margin:10px auto;max-width:240px"><img src="/assets/img/srtx-pay-qr.jpg?v=1" alt="Scan and pay" style="width:100%"></div>
    <div class="dim" style="font-size:11px;letter-spacing:.06em">ESEWA ID / MOBILE NUMBER</div>
    <div style="display:flex;gap:8px;align-items:center;justify-content:center;margin:4px 0 6px">
      <code id="esId" style="font-size:20px;font-weight:700"></code>
      <button type="button" class="btn btn-ghost" id="esCopy" style="padding:6px 10px" data-no-busy><i class="fas fa-copy"></i></button>
    </div>
    <div style="font-size:13px;margin-bottom:12px">Account Name: <strong id="esAcct" style="color:#22c55e"></strong></div>
    <div style="display:flex;gap:8px">
      <button class="btn btn-ghost" id="esPayCancel" style="flex:1">Cancel</button>
      <button class="btn btn-solid" id="esPayDone" style="flex:1.4"><i class="fas fa-check"></i> PAYMENT DONE</button>
    </div>
  </div>
</div>

<div id="esCheckModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%;text-align:center">
    <div class="prompt-header" style="justify-content:center"><i class="fas fa-circle-notch fa-spin" id="esSpin"></i> <span id="esCheckTitle">PAYMENT CHECKING...</span></div>
    <div class="dim" style="font-size:12.5px;margin:6px 0 12px" id="esCheckMsg">Checking for instant payment verification. Keep this open…</div>
    <div class="dim" style="font-size:12px" id="esCheckTimer"></div>
    <div style="height:6px;border-radius:6px;background:rgba(148,163,184,.25);margin:8px 0 14px;overflow:hidden"><div id="esBar" style="height:100%;width:0;background:#22c55e;transition:width .4s"></div></div>
    <button class="btn btn-solid hidden" id="esWaitMore" style="width:100%;margin-bottom:8px">Keep waiting</button>
    <button class="btn btn-ghost hidden" id="esUseTx" style="width:100%;margin-bottom:8px">Send transaction ID instead</button>
    <button class="btn btn-ghost" id="esCheckClose" style="width:100%">Close</button>
  </div>
</div>

<div id="topupPendingModal" class="modal-overlay hidden">
  <div class="panel" style="max-width:400px;width:100%;text-align:center">
    <div class="prompt-header" style="justify-content:center"><i class="fas fa-hourglass-half" style="color:var(--neon-amber)"></i> ORDER PENDING</div>
    <div class="pending-note" id="pendingNote">
      Your order is pending (verifying order) ⏳<br>
      Please wait 10 min. After 10 min your order will be automatically completed ✅ if your payment is real! 🤣
    </div>
    <button class="btn btn-solid" id="pendingOk" style="margin-top:14px;width:100%"><i class="fas fa-check"></i> OK</button>
  </div>
</div>
</main>

<script type="module">
// src by SRT X CHEATS. Copy right SRT X CHEATS
import { requireAuth, getData, toast, backendFetch, cacheClear } from '/assets/js/app.js?v=20261216-1';

// Top-up is chosen in $ (1$ = X NRP, set by the admin). A USER pays Rs = NRP. A PRO RESELLER pays 10% extra:
//   $4 = 100 NRP -> Rs 110,  $8 = 200 NRP -> Rs 220,  $12 = 300 NRP -> Rs 330 ...
const NRP_PRESETS = [100, 300, 500, 1000, 2000, 5000];
if (window.srtxMoney && srtxMoney.pin) srtxMoney.pin('NRP');   // top-up amounts are chosen in $ credit, so this page always shows $
let FEE_PCT = 0;              // 10 for a pro reseller (sent by the server in the profile: depositFeePct)
let qrDiamonds = null;        // NRP that will be credited (sent for a pro so the server can check the charge)
let payRs = 0;                // Rs the user has to pay
const QR_MIN_AMOUNT = 100;    // minimum Rs

const quoteUsd = (usd) => {
    const credit = Math.round(Number(usd));   // amounts are typed in NRP
    return { credit, pay: FEE_PCT ? Math.ceil(credit * (1 + FEE_PCT / 100) - 1e-9) : credit };
};
const amountInput = document.getElementById('customAmount');
const chipGrid = document.getElementById('amountPresets');
// src by SRT X CHEATS. Copy right SRT X CHEATS
const depositBtn = document.getElementById('depositBtn');
const missingNote = document.getElementById('profileMissingNote');

let profileCache = null;

function renderPresets() {
    document.getElementById('customField').classList.remove('hidden');
    chipGrid.innerHTML = NRP_PRESETS.map(u => {
        const q = quoteUsd(u);
        return `<button type="button" class="amt-chip" data-usd="${u}">NRP ${u}${q.pay !== u ? ` (pay ${q.pay})` : ''}</button>`;
    }).join('');
    chipGrid.querySelectorAll('.amt-chip').forEach(btn => {
        btn.addEventListener('click', () => { amountInput.value = btn.dataset.usd; syncActiveChip(); });
    });
    syncActiveChip();
}

function syncActiveChip() {
    const usd = Number(amountInput.value) || 0;
    const q = usd > 0 ? quoteUsd(usd) : { credit: 0, pay: 0 };
    payRs = q.pay;
    qrDiamonds = FEE_PCT && q.credit > 0 ? q.credit : null;
    chipGrid.querySelectorAll('.amt-chip').forEach(b => b.classList.toggle('active', Number(b.dataset.usd) === usd));
    const hint = document.getElementById('payHint');
    if (hint) hint.innerHTML = q.pay > 0 ? `You pay <b>Rs ${q.pay}</b> &rarr; you get <b>${srtxMoney.usd(q.credit)}</b>${FEE_PCT ? ` <span style="opacity:.7">(includes ${FEE_PCT}% charge)</span>` : ''}` : '';
}
document.addEventListener('srtx-rate', renderPresets);
amountInput.addEventListener('input', syncActiveChip);

document.getElementById('clearCacheBtn').addEventListener('click', async (e) => {
    const b = e.currentTarget; b.disabled = true;
    // src by SRT X CHEATS. Copy right SRT X CHEATS
    try { cacheClear(); } catch (_) {}
    try { if (window.caches) { const ks = await caches.keys(); await Promise.all(ks.map((k) => caches.delete(k))); } } catch (_) {}
    try { const regs = await (navigator.serviceWorker?.getRegistrations?.() || []); await Promise.all(regs.filter((r) => !r.active?.scriptURL.endsWith('/srt-push-sw.js')).map((r) => r.unregister())); } catch (_) {}
    toast('Cache cleared ✅ reloading...', 'success');
    setTimeout(() => location.replace(location.pathname + '?c=' + Date.now()), 600);
// src by SRT X CHEATS. Copy right SRT X CHEATS
});
const $ = (id) => document.getElementById(id);
let qrAmount = 0;
const lockScroll = (on) => { document.documentElement.style.overflow = on ? 'hidden' : ''; };
const openOv = (id) => $(id).classList.remove('hidden');
// src by SRT X CHEATS. Copy right SRT X CHEATS
const closeOv = (id) => $(id).classList.add('hidden');
function setBusy(btn, on) { btn.classList.toggle('loading', on); btn.disabled = on; }

$('qrPayBtn').addEventListener('click', () => {
    const amount = payRs;
    // src by SRT X CHEATS. Copy right SRT X CHEATS
    if (!amount || amount < QR_MIN_AMOUNT) { toast(`Enter an amount of at least ${srtxMoney.usd(QR_MIN_AMOUNT)}`, 'error'); return; }
    qrAmount = amount;
    $('qrAmt').textContent = `Rs ${amount}`;
    $('txAmt').textContent = qrDiamonds ? `Rs ${amount} (${srtxMoney.usd(qrDiamonds)})` : `Rs ${amount} (${srtxMoney.usd(amount)})`;
    openOv('qrFull'); lockScroll(true);
// src by SRT X CHEATS. Copy right SRT X CHEATS
});
$('qrClose').addEventListener('click', () => { closeOv('qrFull'); lockScroll(false); });
$('qrPaidBtn').addEventListener('click', () => { closeOv('qrFull'); openOv('txModal'); setTimeout(() => $('txCode').focus(), 50); });
$('txBackBtn').addEventListener('click', () => { closeOv('txModal'); openOv('qrFull'); });
// The transaction-code rules are NOT checked or described here on purpose: the server validates and rejects a bad code at once
// (see /api/user/topup-qr). Showing the format in the browser would only teach fakers how to build a code that passes.
function showTxErr(msg) {
    const box = $('txErr');
    if (!msg) { box.style.display = 'none'; return; }
    $('txErrText').textContent = msg; box.style.display = 'block';
}
$('txCode').addEventListener('input', () => showTxErr(''));
// src by SRT X CHEATS. Copy right SRT X CHEATS

$('txSendBtn').addEventListener('click', async () => {
    const txCode = $('txCode').value.trim();
    if (!txCode) { const m = 'Enter your eSewa transaction ID.'; showTxErr(m); toast(m, 'error'); $('txCode').focus(); return; }
    showTxErr('');
    const btn = $('txSendBtn');
    // src by SRT X CHEATS. Copy right SRT X CHEATS
    setBusy(btn, true);
    try {
        await backendFetch('/api/user/topup-qr', { method: 'POST', body: JSON.stringify({ amount: qrAmount, diamonds: qrDiamonds || undefined, txCode }) });
        closeOv('txModal'); lockScroll(false);
        $('txCode').value = ''; amountInput.value = ''; qrDiamonds = null; syncActiveChip();
        // src by SRT X CHEATS. Copy right SRT X CHEATS
        openOv('topupPendingModal');
        setTimeout(() => { try { window.srtFxConfetti && window.srtFxConfetti(); } catch (_) {} }, 250);
        // ~5 s after sending, re-read the account: if the payment was checked and found fake, the strike warning shows now
        // (same as when an admin presses Cancel). A real payment changes nothing here.
        setTimeout(async () => {
            const before = Number(profileCache?.fakePayment?.count || 0);
            try {
                profileCache = await getData('profile', { force: true, strict: true });
                if ($('ownerBalance')) $('ownerBalance').textContent = srtxMoney.usd(profileCache?.balance ?? 0);
                if (window.srtxRenderFakePay) window.srtxRenderFakePay(profileCache);
                const f = profileCache?.fakePayment;
                if (f && Number(f.count) > before) toast(f.text || 'Your payment was marked as fake.', 'error');
            } catch (_) {}
        }, 5000);
    } catch (e) {
        showTxErr(e.message || 'Could not send. Try again.');   // e.g. the server's "Payment rejected: ..." for a fake code
        toast(e.message || 'Could not send. Try again.', 'error');
        $('txCode').focus();
    } finally {
        // src by SRT X CHEATS. Copy right SRT X CHEATS
        setBusy(btn, false);
    }
});

// ---------- eSewa auto-verified deposit ----------
// start -> user pays -> "PAYMENT DONE" -> we poll /status every 2.5 s for up to 120 s; the server credits the balance
// the moment the receiving phone reports the payment. If it takes too long the user can send the transaction ID (old flow).
let esAuto = { enabled: false }, esSession = null, esTimer = null;
const ES_POLL_MS = 2500, ES_MAX_S = 120;
const esErr = (m) => { const b = $('esNameErr'); b.textContent = m || ''; b.style.display = m ? 'block' : 'none'; };
function esStop() { if (esTimer) { clearInterval(esTimer); esTimer = null; } }
function esReset() { esStop(); esSession = null; closeOv('esNameModal'); closeOv('esPayModal'); closeOv('esCheckModal'); lockScroll(false); }
async function esLoadConfig() { try { const r = await backendFetch('/api/user/esewa/config'); esAuto = { enabled: !!r.enabled }; } catch (_) { esAuto = { enabled: false }; } }
function esOpenName() {
    $('esAmtLbl').textContent = qrDiamonds ? `Rs ${qrAmount} (${srtxMoney.usd(qrDiamonds)})` : `Rs ${qrAmount} (${srtxMoney.usd(qrAmount)})`;
    esErr(''); openOv('esNameModal'); lockScroll(true); setTimeout(() => $('esSender').focus(), 50);
}
$('esNameCancel').addEventListener('click', esReset);
$('esNamePay').addEventListener('click', async () => {
    const senderName = $('esSender').value.trim();
    if (senderName.length < 3) { esErr('Enter the exact eSewa account name you will pay from.'); return; }
    const btn = $('esNamePay'); setBusy(btn, true); esErr('');
    try {
        const r = await backendFetch('/api/user/esewa/start', { method: 'POST', body: JSON.stringify({ amount: qrAmount, diamonds: qrDiamonds || undefined, senderName }) });
        esSession = r;
        $('esPayAmt').textContent = `Rs. ${Number(r.amount).toFixed(2)}`; $('esPayDia').textContent = srtxMoney.usd(r.diamonds);
        $('esRef').textContent = r.ref; $('esId').textContent = r.esewaId; $('esAcct').textContent = r.accountName || '';
        closeOv('esNameModal'); openOv('esPayModal');
    } catch (e) { esErr(e.message || 'Could not start. Try again.'); }
    finally { setBusy(btn, false); }
});
$('esCopy').addEventListener('click', async () => { try { await navigator.clipboard.writeText($('esId').textContent); toast('Copied ✅', 'success'); } catch (_) { toast('Copy failed', 'error'); } });
async function esCancelSession() { const id = esSession?.reqId; if (id) { try { await backendFetch('/api/user/esewa/cancel', { method: 'POST', body: JSON.stringify({ reqId: id }) }); } catch (_) {} } }
$('esPayCancel').addEventListener('click', async () => { await esCancelSession(); esReset(); });
$('esPayDone').addEventListener('click', () => { closeOv('esPayModal'); esStartPolling(); });

function esStartPolling() {
    esStop(); openOv('esCheckModal');
    $('esSpin').className = 'fas fa-circle-notch fa-spin'; $('esCheckTitle').textContent = 'PAYMENT CHECKING...';
    $('esCheckMsg').textContent = 'Checking for instant payment verification. Keep this open…';
    $('esWaitMore').classList.add('hidden'); $('esUseTx').classList.add('hidden');
    const t0 = Date.now(); let busy = false;
    const tick = async () => {
        if (busy) return; busy = true;
        const sec = Math.floor((Date.now() - t0) / 1000);
        $('esCheckTimer').textContent = `Checking: ${Math.min(sec, ES_MAX_S)}s / ${ES_MAX_S}s  ·  Auto-polling every ${ES_POLL_MS / 1000}s`;
        $('esBar').style.width = Math.min(100, sec / ES_MAX_S * 100) + '%';
        try {
            const r = await backendFetch('/api/user/esewa/status/' + encodeURIComponent(esSession.reqId));
            if (r.status === 'APPROVED') {
                esStop(); $('esSpin').className = 'fas fa-circle-check'; $('esSpin').style.color = '#22c55e';
                $('esCheckTitle').textContent = 'PAYMENT RECEIVED ✅'; $('esCheckMsg').textContent = `${srtxMoney.usd(r.credited)} added to your balance.`;
                if ($('ownerBalance')) $('ownerBalance').textContent = srtxMoney.usd(r.balance);
                amountInput.value = ''; qrDiamonds = null; syncActiveChip();
                try { window.srtFxConfetti && window.srtFxConfetti(); } catch (_) {}
                try { profileCache = await getData('profile', { force: true, strict: true }); } catch (_) {}
                return;
            }
            if (r.status === 'REJECTED' || r.status === 'CANCELLED' || r.status === 'EXPIRED') {
                esStop(); $('esSpin').className = 'fas fa-circle-xmark'; $('esCheckTitle').textContent = 'PAYMENT NOT COMPLETED';
                $('esCheckMsg').textContent = r.status === 'EXPIRED' ? 'This payment session expired. If you already paid, send the transaction ID.' : 'This payment was not completed.';
                $('esUseTx').classList.remove('hidden'); return;
            }
        } catch (_) { /* network blip: keep polling */ }
        finally { busy = false; }
        if (Date.now() - t0 >= ES_MAX_S * 1000) {
            esStop(); $('esSpin').className = 'fas fa-hourglass-half';
            $('esCheckTitle').textContent = 'STILL CHECKING…';
            $('esCheckMsg').textContent = 'Not confirmed yet. Payments can take a minute. Keep waiting, or send your eSewa transaction ID so we can check it.';
            $('esWaitMore').classList.remove('hidden'); $('esUseTx').classList.remove('hidden');
        }
    };
    tick(); esTimer = setInterval(tick, ES_POLL_MS);
}
$('esWaitMore').addEventListener('click', esStartPolling);
$('esUseTx').addEventListener('click', async () => {   // fall back to the manual transaction-ID flow
    await esCancelSession(); esStop(); closeOv('esCheckModal'); esSession = null;
    $('txAmt').textContent = qrDiamonds ? `Rs ${qrAmount} (${srtxMoney.usd(qrDiamonds)})` : `Rs ${qrAmount} (${srtxMoney.usd(qrAmount)})`;
    openOv('txModal'); setTimeout(() => $('txCode').focus(), 50);
});
$('esCheckClose').addEventListener('click', esReset);   // payment stays PENDING and is still matched automatically for 30 min

$('pendingOk').addEventListener('click', () => closeOv('topupPendingModal'));

// src by SRT X CHEATS. Copy right SRT X CHEATS
requireAuth(async (user) => {
    renderPresets();

    try {
        profileCache = await getData('profile');
        if (Number(profileCache?.depositFeePct) > 0) { FEE_PCT = Number(profileCache.depositFeePct); renderPresets(); }
        // src by SRT X CHEATS. Copy right SRT X CHEATS
        document.getElementById('ownerBalance').textContent = srtxMoney.usd(profileCache?.balance ?? 0);
        if (window.srtxRenderFakePay) window.srtxRenderFakePay(profileCache);
    } catch (e) {
        console.error('[owner] profile load failed', e);
    }
// src by SRT X CHEATS. Copy right SRT X CHEATS

    depositBtn.addEventListener('click', async () => {
        if (!profileCache?.profileName || !profileCache?.profilePhone) {
            toast('Add your name and number in Profile first', 'error');
            missingNote.classList.remove('hidden');
            return;
        }
        missingNote.classList.add('hidden');
        // open the tab right now (inside the tap) so pop-up blockers allow it, then point it at the bot
        const tab = window.open('', '_blank');
        depositBtn.disabled = true;
        try {
            const r = await backendFetch('/api/user/telegram-deposit-link', { method: 'POST' });
            if (tab) tab.location.href = r.url; else window.location.href = r.url;
        } catch (e) {
            if (tab) tab.close();
            toast(e.message || 'Could not open Telegram. Please try again.', 'error');
        } finally { depositBtn.disabled = false; }
    });
});
</script>
