<?php // src by SRT X CHEATS. Copy right SRT X CHEATS
// SITE-WIDE IP BLOCK. After a failed Pro login the backend blocks the visitor's IP for 15 minutes; this guard makes
// EVERY page of the website show the "Access Denied" screen for that time (refresh, new tab, cleared cookies: still blocked).
//   1) cookie  srtx_deny=<until ms>      set by login.php the moment the block starts (instant, same browser)
//   2) backend GET /api/ip-status/check  true IP check (needs SITE_GUARD_KEY in this site's .env AND on the backend)
// If the backend cannot be reached the page is allowed (fail open) so a backend outage never locks everybody out.
(function () {
    $key = (string) (getenv('SITE_GUARD_KEY') ?: '');
    $nowMs = (int) round(microtime(true) * 1000);

    $isPrivate = static function (string $ip): bool {
        return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false;
    };
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if ($ip === '' || $isPrivate($ip)) {                       // behind our own proxy: take the visitor from the proxy headers
        foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_TRUE_CLIENT_IP'] as $h) {
            $v = trim((string) ($_SERVER[$h] ?? ''));
            if ($v !== '' && filter_var($v, FILTER_VALIDATE_IP) && !$isPrivate($v)) { $ip = $v; break; }
        }
        if ($isPrivate($ip)) {
            $xff = array_reverse(array_filter(array_map('trim', explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? '')))));
            foreach ($xff as $v) { if (filter_var($v, FILTER_VALIDATE_IP) && !$isPrivate($v)) { $ip = $v; break; } }
        }
    }

    $until = 0; $rid = '';
    $ck = $_COOKIE['srtx_deny'] ?? '';
    if (preg_match('/^(\d{13})(?:\.([0-9a-f]{7}))?$/', (string) $ck, $m) && (int) $m[1] > $nowMs) { $until = (int) $m[1]; $rid = $m[2] ?? ''; }

    if ($key !== '' && $ip !== '' && defined('BACKEND_URL')) {
        $cache = sys_get_temp_dir() . '/srtx_ipg_' . md5($ip) . '.json';
        $c = is_readable($cache) ? json_decode((string) @file_get_contents($cache), true) : null;
        if (is_array($c) && ($nowMs - (int) ($c['at'] ?? 0)) < 10000) {                 // answer is reused for 10 s
            if ((int) ($c['until'] ?? 0) > $nowMs) { $until = max($until, (int) $c['until']); $rid = $rid ?: (string) ($c['rid'] ?? ''); }
        } else {
            $ctx = stream_context_create(['http' => ['timeout' => 1.5, 'ignore_errors' => true, 'header' => "x-site-key: $key\r\n"]]);
            $raw = @file_get_contents(rtrim(BACKEND_URL, '/') . '/api/ip-status/check?ip=' . rawurlencode($ip), false, $ctx);
            $j = $raw ? json_decode($raw, true) : null;
            if (is_array($j)) {
                $u = !empty($j['blocked']) ? (int) ($j['until'] ?? 0) : 0;
                @file_put_contents($cache, json_encode(['at' => $nowMs, 'until' => $u, 'rid' => (string) ($j['requestId'] ?? '')]), LOCK_EX);
                if ($u > $nowMs) { $until = max($until, $u); $rid = $rid ?: (string) ($j['requestId'] ?? ''); }
            }
        }
    }

    if ($until <= $nowMs) return;

    if ($rid === '') $rid = substr(md5($ip . intdiv($until, 1000)), 0, 7);
    if (!headers_sent()) {
        http_response_code(403);
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('X-Robots-Tag: noindex');
        header('Retry-After: ' . max(1, intdiv($until - $nowMs, 1000)));
    }
    $t = new DateTime('now', new DateTimeZone('Asia/Kathmandu'));
    $waitMs = $until - $nowMs + 1500;
    ?><!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="robots" content="noindex,nofollow">
<title>403 Access Denied</title>
<link href="https://fonts.googleapis.com/css2?family=Delius&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{box-sizing:border-box}html,body{margin:0;height:100%}
body{background:#dc3545;display:flex;align-items:center;justify-content:center;padding:20px;font-family:'Delius','Patrick Hand','Comic Sans MS',cursive;color:#2b2f36}
.deny-card{width:min(420px,100%);background:#fff;border-radius:28px;padding:34px 28px 30px;text-align:center;box-shadow:0 24px 60px rgba(120,0,15,.45)}
.deny-icon{width:92px;height:92px;border-radius:50%;background:#dc3545;color:#fff;display:flex;align-items:center;justify-content:center;font-size:46px;margin:0 auto 18px}
h1{font-size:34px;font-weight:400;margin:0;line-height:1.15;color:#22262d}
.deny-sub{font-size:14px;letter-spacing:4px;color:#6b7280;margin:6px 0 20px}
p{font-size:17px;margin:0 0 22px}
.deny-info{background:#f6f7f9;border-radius:16px;padding:6px 16px;margin-bottom:22px;text-align:left}
.deny-info>div{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:13px 0;border-bottom:1px solid #e3e6ea;font-size:15px}
.deny-info>div:last-child{border-bottom:0}
.deny-info span{color:#6b7280}.deny-info span i{color:#dc3545;width:20px;margin-right:4px}
.deny-pill{display:inline-flex;align-items:center;gap:8px;background:#dc3545;color:#fff;border-radius:999px;padding:14px 30px;font-family:system-ui,sans-serif;font-size:17px}
</style></head><body>
<div class="deny-card" role="alert">
  <div class="deny-icon"><i class="fas fa-ban"></i></div>
  <h1>Access Denied</h1><div class="deny-sub">FORBIDDEN</div>
  <p>You do not have permission to access this.</p>
  <div class="deny-info">
    <div><span><i class="fas fa-fingerprint"></i> Request ID</span><b style="font-weight:400"><?= htmlspecialchars($rid) ?></b></div>
    <div><span><i class="fas fa-clock"></i> Time</span><b style="font-weight:400"><?= $t->format('h:i A') ?></b></div>
    <div><span><i class="fas fa-calendar"></i> Date</span><b style="font-weight:400"><?= $t->format('d M Y') ?></b></div>
  </div>
  <div class="deny-pill"><i class="fas fa-shield-halved"></i> ERROR 403</div>
</div>
<script>setTimeout(function(){location.reload();}, <?= (int) $waitMs ?>);</script>
</body></html>
<?php
    exit;
})();
