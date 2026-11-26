<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $mode */
/** @var string $attackerUrl */

$title = 'Bezpečnostné HTTP hlavičky a clickjacking';
$slide = '25';
require __DIR__ . '/../_Partials/header.php';
?>
<p>
    <strong>Clickjacking</strong> – útočník vloží stránku aplikácie do neviditeľného <code>&lt;iframe&gt;</code>
    a nad ňu umiestni lákavý obsah. Obeť si myslí, že kliká na tlačidlo útočníka, ale v skutočnosti klikne na
    skrytý prvok aplikácie (tu „Zmazať účet“). Ochranou je hlavička, ktorá vkladanie do rámca zakáže.
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-body mb-3">
            <h3 class="h6">Hlavičky odpovede tejto stránky</h3>
            <pre class="output small mb-2" id="headers">načítavam…</pre>
            <div class="small text-body-secondary">Načítané cez <code>fetch()</code>; to isté uvidíte v nástrojoch
                vývojára (F12 → Network → požiadavka → Headers), online kontrola: securityheaders.com.</div>
        </div>
        <div class="card card-body mb-3 border-danger">
            <h3 class="h6">Útok</h3>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-danger btn-sm" target="_blank"
                   href="<?= e($attackerUrl . '&mode=' . $mode) ?>">Otvoriť stránku útočníka</a>
                <a class="btn btn-outline-secondary btn-sm" target="_blank"
                   href="<?= $link->url('headers.target', ['mode' => $mode]) ?>">Cieľová stránka samostatne</a>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <?php if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $codeTitle = 'Žiadne bezpečnostné hlavičky';
            $code = <<<'TXT'
HTTP/1.1 200 OK
Content-Type: text/html; charset=UTF-8
Set-Cookie: PHPSESSID=…; path=/
TXT;
        } else {
            $codeKind = 'safe';
            $code = <<<'PHP'
header("Content-Security-Policy: frame-ancestors 'none'");    // zákaz vkladania do iframe
header('X-Frame-Options: DENY');                               // to isté pre staršie prehliadače
header('X-Content-Type-Options: nosniff');                     // zákaz hádania MIME typu
header('Referrer-Policy: strict-origin-when-cross-origin');    // menej údajov v hlavičke Referer
header('Strict-Transport-Security: max-age=31536000');         // HSTS – len cez HTTPS

// alebo v konfigurácii Apache:
// Header always set X-Frame-Options "DENY"
PHP;
        }
        require __DIR__ . '/../_Partials/code.php';
        ?>
        <table class="table table-sm small">
            <thead><tr><th>Hlavička</th><th>Účel</th></tr></thead>
            <tbody>
            <tr><td><code>Content-Security-Policy</code></td><td>povolené zdroje skriptov a štýlov (obrana proti XSS),
                    <code>frame-ancestors</code> proti clickjackingu – <a href="<?= $link->url('csp.index') ?>">ukážka CSP</a></td></tr>
            <tr><td><code>Strict-Transport-Security</code></td><td>komunikácia so serverom len cez HTTPS</td></tr>
            <tr><td><code>X-Content-Type-Options: nosniff</code></td><td>zákaz hádania MIME typu</td></tr>
            <tr><td><code>X-Frame-Options</code></td><td>ochrana proti clickjackingu (staršia alternatíva frame-ancestors)</td></tr>
            <tr><td><code>Referrer-Policy</code></td><td>obmedzenie údajov posielaných v hlavičke Referer</td></tr>
            <tr><td><code>Set-Cookie: …; HttpOnly; Secure; SameSite=Lax</code></td><td>bezpečné cookies –
                    <a href="<?= $link->url('session.index') ?>">ukážka</a></td></tr>
            </tbody>
        </table>
    </div>
</div>
<script>
    fetch(location.href, {method: 'HEAD'}).then(res => {
        const lines = ['HTTP ' + res.status];
        res.headers.forEach((value, name) => lines.push(name + ': ' + value));
        document.getElementById('headers').textContent = lines.join('\n');
    });
</script>
