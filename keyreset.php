<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
$pageTitle = 'Key Reset — SRT X CHEATS';
$currentPage = 'keyreset';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/nav.php';
?>
<style>
.kr-note{font-size:12px;line-height:1.6;color:var(--text-secondary);margin-bottom:12px}
.kr-left{display:inline-block;padding:4px 10px;border-radius:999px;border:1px solid var(--glass-border);font-family:var(--font-mono);font-size:12px;color:var(--neon-amber)}
.kr-sel{width:100%;padding:12px;border-radius:12px;border:1px solid var(--glass-border);background:var(--glass-panel);color:var(--text-primary);font-size:14px}
.kr-actions{display:flex;gap:10px;margin-top:14px}.kr-actions .btn{flex:1;text-align:center}
.kr-out{margin-top:14px;padding:12px;border-radius:12px;border:1px solid var(--glass-border);background:var(--glass-panel);font-size:13px;line-height:1.7;display:none}
.kr-out.ok{border-color:var(--neon-green,#22c55e)}.kr-out.bad{border-color:var(--neon-red,#ef4444)}
.kr-out b{color:var(--neon-amber)}
.kr-row{display:flex;justify-content:space-between;gap:10px;padding:4px 0;border-bottom:1px dashed var(--glass-border)}
.kr-row:last-child{border-bottom:0}.kr-row span:first-child{color:var(--text-secondary)}
</style>

<div class="term-window">
    <div class="term-content">
        <div class="prompt-header"><i class="fas fa-rotate"></i> KEY RESET</div>

        <div class="panel">
            <div class="kr-note">Reset the <b>device</b> linked to a key, so the key can be used on a new phone.
                It works only for keys <b>you bought here</b>. <span id="krLeftWrap" style="display:none">Resets left today: <span class="kr-left" id="krLeft">—</span></span></div>

            <div class="field"><label><i class="fas fa-key"></i> Choose from your keys</label>
                <select id="krPick" class="kr-sel"><option value="">Loading your keys…</option></select></div>

            <div class="field"><label><i class="fas fa-pen"></i> Or paste the key</label>
                <input type="text" id="krKey" placeholder="PASTE-YOUR-KEY-HERE" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="120"></div>

            <div class="field"><label><i class="fas fa-gamepad"></i> Hack</label>
                <select id="krProv" class="kr-sel"><option value="">Loading…</option></select>
                <div class="dim" style="font-size:11px;margin-top:4px" id="krProvHint">Selected automatically from your product. Change it if it is wrong.</div></div>

            <div class="kr-actions">
                <button type="button" class="btn btn-ghost" id="krCheck"><i class="fas fa-magnifying-glass"></i> Check key</button>
                <button type="button" class="btn btn-solid" id="krReset"><i class="fas fa-rotate"></i> Reset device</button>
            </div>
            <div class="kr-out" id="krOut"></div>
        </div>
    </div>
</div>

<script type="module">
// src by SRT X CHEATS. Copy right SRT X CHEATS
import { requireAuth, backendFetch, toast } from '/assets/js/app.js?v=20261216-1';
const $ = (id) => document.getElementById(id);
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
let keys = [], busy = false;

const mask = (k) => (k.length > 12 ? k.slice(0, 7) + '…' + k.slice(-4) : k);
function showOut(kind, html) { const o = $('krOut'); o.className = 'kr-out ' + kind; o.style.display = 'block'; o.innerHTML = html; }

async function load() {
    const d = await backendFetch('/api/key-reset/keys');
    keys = d.keys || [];
    $('krProv').innerHTML = '<option value="">Choose the hack…</option>' + (d.providers || []).map((p) => `<option value="${p.id}">${esc(p.name)} (ID ${p.id})</option>`).join('');
    $('krPick').innerHTML = keys.length
        ? '<option value="">Choose a key…</option>' + keys.map((k, i) => `<option value="${i}">${esc(k.row || k.name || 'Key')} · ${esc(k.duration)} · ${esc(mask(k.key))}</option>`).join('')
        : '<option value="">No keys bought yet — you can still paste a key below</option>';
    $('krLeft').textContent = Math.max(0, d.cap - d.used) + ' / ' + d.cap;
    $('krLeftWrap').style.display = '';
}
function apply(k) {
    if (!k) return;
    $('krKey').value = k.key;
    if (k.suggested) $('krProv').value = String(k.suggested);
}
$('krPick').addEventListener('change', () => { const k = keys[Number($('krPick').value)]; if ($('krPick').value !== '') apply(k); });
$('krKey').addEventListener('input', () => {
    const v = $('krKey').value.trim(); const k = keys.find((x) => x.key === v);
    if (k && k.suggested) $('krProv').value = String(k.suggested);
});

function read() {
    const key = $('krKey').value.trim(), providerId = Number($('krProv').value);
    if (key.length < 6) { toast('Enter your key', 'error'); return null; }
    if (!providerId) { toast('Choose the hack of this key', 'error'); return null; }
    return { key, providerId };
}
async function run(kind) {
    if (busy) return; const body = read(); if (!body) return;
    if (kind === 'reset' && !confirm('Reset the device of this key?\nThe key can then be used on a new device.')) return;
    busy = true; $('krCheck').disabled = $('krReset').disabled = true;
    showOut('', kind === 'reset' ? 'Resetting… this can take up to 40 seconds.' : 'Checking…');
    try {
        const r = await backendFetch('/api/key-reset/' + kind, { method: 'POST', body: JSON.stringify(body) });
        if (kind === 'reset') {
            showOut('ok', `<b>✅ ${esc(r.msg)}</b><br>You can log in again on your new device.<br><span class="dim">Resets left today: ${r.left}</span>`);
            $('krLeft').textContent = r.left + ' / ' + $('krLeft').textContent.split('/')[1].trim();
            toast('Device reset ✅', 'success');
        } else {
            const rows = (o) => Object.entries(o || {}).map(([k, v]) => `<div class="kr-row"><span>${esc(k)}</span><span>${esc(v)}</span></div>`).join('');
            showOut('ok', `<b>${esc(r.hack || 'Key found')}</b>${rows(r.details)}${rows(r.panel)}<div class="kr-row"><span>Resets today</span><span>${r.resetsToday}</span></div>`);
        }
    } catch (e) { showOut('bad', '❌ ' + esc(e.message || 'Failed')); }
    finally { busy = false; $('krCheck').disabled = $('krReset').disabled = false; }
}
$('krCheck').addEventListener('click', () => run('check'));
$('krReset').addEventListener('click', () => run('reset'));

requireAuth(async () => { try { await load(); } catch (e) { toast(e.message || 'Could not load', 'error'); $('krPick').innerHTML = '<option value="">Could not load your keys</option>'; } });
</script>

<?php require __DIR__ . '/includes/copyright.php'; ?>
</body>
</html>
