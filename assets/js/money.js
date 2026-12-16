// $ CREDIT display. The backend stores balances and prices in NRP; the admin sets "1$ = X NRP" and everything the user sees is
// shown in dollars:  $ = NRP / rate   (1$ = 25 NRP  ->  100 NRP shows as $4.00).
(function () {
  var rate = Number(window.SRTX_RATE) || 0;
  try { if (!rate) rate = Number(localStorage.getItem('srtx_rate')) || 0; } catch (e) {}
  if (!(rate > 0)) rate = 25;
  function usd(nrp) {
    var n = Number(nrp);
    if (!isFinite(n)) n = 0;
    return '$' + (Math.round((n / rate + 1e-9) * 100) / 100).toFixed(2);
  }
  function set(r) {
    r = Number(r);
    if (!(r > 0) || r === rate) return;
    rate = r;
    try { localStorage.setItem('srtx_rate', String(r)); } catch (e) {}
    try { document.dispatchEvent(new CustomEvent('srtx-rate', { detail: r })); } catch (e) {}
  }
  window.srtxMoney = { usd: usd, rate: function () { return rate; }, set: set };
  // keep the rate fresh (admin can change it any time); the profile / balance replies carry it too
  try {
    var base = String(window.BACKEND_URL || '').replace(/\/+$/, '');
    if (base && window.fetch) fetch(base + '/api/currency').then(function (r) { return r.json(); }).then(function (d) { if (d && d.nrpPerUsd) set(d.nrpPerUsd); }).catch(function () {});
  } catch (e) {}
})();
