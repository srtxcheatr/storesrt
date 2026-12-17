// DISPLAY CURRENCY. The backend stores balances and prices in NRP; everything the user sees goes through srtxMoney.usd(nrp).
// The user picks the currency in profile.php:
//   CREDIT  "$ credit" (default): $ = NRP / rate        (admin sets 1$ = X NRP)
//   NRP     the stored amount as it is
//   USDT / BDT (BD Taka) / INR : LIVE rates (served by the backend /api/currency -> fx, refreshed every minute)
// srtxMoney.usd keeps its old name so every page works unchanged.
(function () {
  var rate = Number(window.SRTX_RATE) || 0;
  try { if (!rate) rate = Number(localStorage.getItem('srtx_rate')) || 0; } catch (e) {}
  if (!(rate > 0)) rate = 25;

  var LIST = [
    { code: 'CREDIT', label: '$ Credit', note: 'Store credit ($)' },
    { code: 'NRP',    label: 'NRP',      note: 'Nepali rupee' },
    { code: 'USDT',   label: 'USDT',     note: 'Tether (live)' },
    { code: 'BDT',    label: 'BD Taka',  note: 'Bangladeshi taka (live)' },
    { code: 'INR',    label: 'INR',      note: 'Indian rupee (live)' }
  ];
  var fx = window.SRTX_FX || null;
  try { if (!fx) fx = JSON.parse(localStorage.getItem('srtx_fx') || 'null'); } catch (e) {}
  var cur = 'CREDIT', pinned = null;
  try { var c = localStorage.getItem('srtx_cur'); if (c && LIST.some(function (x) { return x.code === c; })) cur = c; } catch (e) {}

  function num(n) { n = Number(n); return isFinite(n) ? n : 0; }
  function r2(n) { return (Math.round((n + 1e-9) * 100) / 100); }
  function group(n, d) { return r2(n).toLocaleString('en-US', { minimumFractionDigits: d, maximumFractionDigits: d }); }
  function active() { return pinned || cur; }
  function ready(code) { return code === 'CREDIT' || code === 'NRP' || !!(fx && fx[{ USDT: 'usdtPerNrp', BDT: 'bdtPerNrp', INR: 'inrPerNrp' }[code]] > 0); }

  function fmt(nrp, code) {
    var n = num(nrp);
    code = code || active();
    if (!ready(code)) code = 'CREDIT';            // live rate not available (yet): never show a wrong number
    switch (code) {
      case 'NRP':  return 'NRP ' + group(n, Math.abs(n % 1) > 1e-9 ? 2 : 0);
      case 'USDT': return group(n * fx.usdtPerNrp, 2) + ' USDT';
      case 'BDT':  return '\u09F3' + group(n * fx.bdtPerNrp, 2);
      case 'INR':  return '\u20B9' + group(n * fx.inrPerNrp, 2);
      default:     return '$' + r2(n / rate).toFixed(2);
    }
  }
  function set(r) {
    r = Number(r);
    if (!(r > 0) || r === rate) return;
    rate = r;
    try { localStorage.setItem('srtx_rate', String(r)); } catch (e) {}
    try { document.dispatchEvent(new CustomEvent('srtx-rate', { detail: r })); } catch (e) {}
  }
  function setFx(f) {
    if (!f || !(f.usdtPerNrp > 0)) return;
    fx = f;
    try { localStorage.setItem('srtx_fx', JSON.stringify(f)); } catch (e) {}
    try { document.dispatchEvent(new CustomEvent('srtx-fx', { detail: f })); } catch (e) {}
  }
  function setCurrency(code) {
    if (!LIST.some(function (x) { return x.code === code; })) return false;
    cur = code;
    try { localStorage.setItem('srtx_cur', code); } catch (e) {}
    try { document.dispatchEvent(new CustomEvent('srtx-currency', { detail: code })); } catch (e) {}
    return true;
  }

  window.srtxMoney = {
    usd: function (nrp) { return fmt(nrp); },               // display currency of the user
    fmt: fmt,                                               // fmt(nrp, 'INR') for one specific currency
    rate: function () { return rate; },                     // NRP per $1 credit (admin)
    set: set, setFx: setFx,
    list: LIST, currency: function () { return cur; }, setCurrency: setCurrency, ready: ready,
    fx: function () { return fx; },
    pin: function (code) { pinned = code || null; }         // pages that work in $ (top-up) pin CREDIT
  };

  // keep rates fresh (admin can change the $ rate any time; live rates move every minute)
  function refresh() {
    try {
      var base = String(window.BACKEND_URL || '').replace(/\/+$/, '');
      if (base && window.fetch) fetch(base + '/api/currency').then(function (r) { return r.json(); }).then(function (d) {
        if (d && d.nrpPerUsd) set(d.nrpPerUsd);
        if (d && d.fx) setFx(d.fx);
      }).catch(function () {});
    } catch (e) {}
  }
  refresh();
  try { setInterval(refresh, 60000); } catch (e) {}
})();
