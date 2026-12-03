<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $mode */
/** @var string|null $meno */
/** @var string $nonce */
/** @var string|null $header */
/** @var string $policy */

$title = 'Content Security Policy (CSP)';
$slide = '56';
$modes = ['vuln' => 'Bez CSP', 'report' => 'CSP Report-Only', 'safe' => 'CSP vynútená'];
$modeParams = $meno !== null ? ['meno' => $meno] : [];
require __DIR__ . '/../_Partials/header.php';

$payloads = ["<script>alert('XSS')</script>", "<img src=x onerror=alert('XSS')>",
    "<script src=\"https://evil.example/x.js\"></script>"];
?>
<p>
    HTTP hlavička, ktorou server určí, odkiaľ smie prehliadač načítať a spustiť skripty. Táto stránka má
    <strong>zámerne XSS chybu</strong> (výpis parametra <code>meno</code> bez escapovania) – CSP je druhá vrstva
    obrany, escapovanie výstupu nenahrádza. Otvorte konzolu prehliadača (F12 → Console).
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <form method="get" class="card card-body mb-3">
            <input type="hidden" name="c" value="csp">
            <input type="hidden" name="mode" value="<?= e($mode) ?>">
            <label class="form-label" for="meno">Meno</label>
            <div class="input-group">
                <input class="form-control font-monospace" id="meno" name="meno" placeholder="Jano">
                <button class="btn btn-primary">Pozdraviť</button>
            </div>
            <div class="mt-3 small">Vyskúšajte:
                <?php foreach ($payloads as $p) { ?>
                    <a class="payload" href="<?= $link->url(['mode' => $mode, 'meno' => $p]) ?>"><?= e($p) ?></a>
                <?php } ?>
            </div>
        </form>

        <?php if ($meno !== null) { ?>
            <div class="card card-body result-box mb-3">
                <h3 class="h4 mb-0">Ahoj <?= $meno /* zámerne bez escapovania */ ?></h3>
            </div>
        <?php } ?>

        <ul class="list-group mb-3">
            <li class="list-group-item" id="test-nonce">❌ inline skript s nonce – nevykonal sa</li>
            <li class="list-group-item" id="test-inline">❌ inline skript bez nonce – nevykonal sa (zablokovaný)</li>
            <li class="list-group-item" id="test-external">⏳ skript z vlastnej domény (script.js) – …</li>
        </ul>

        <div class="small">Odoslaná hlavička:</div>
        <pre class="output small"><?= $header ? e("{$header}: " . str_replace('; ', ";\n    ", $policy)) : '(žiadna)' ?></pre>
    </div>
    <div class="col-lg-6">
        <?php
        $codeKind = $mode === 'vuln' ? 'vuln' : 'safe';
        $codeTitle = 'Nastavenie hlavičky v PHP';
        $code = <<<'PHP'
$nonce = base64_encode(random_bytes(16));   // nový pri každej požiadavke
header("Content-Security-Policy: default-src 'self'; "
    . "script-src 'self' 'nonce-{$nonce}' https://cdn.jsdelivr.net; "
    . "object-src 'none'; base-uri 'self'; frame-ancestors 'none'");

// nevyhnutný inline skript sa povolí atribútom nonce:
<script nonce="<?= $nonce ?>"> ... </script>

// zavádzanie: najprv Content-Security-Policy-Report-Only – porušenia len hlási
PHP;
        require __DIR__ . '/../_Partials/code.php';
        ?>
        <div class="alert alert-info small mb-2">
            Prehliadač pri vynútenej CSP zablokuje:
            <ul class="mb-0">
                <li>inline skripty aj atribúty <code>onerror</code>, <code>onclick</code>… (útok zo slajdu 53),</li>
                <li>skripty z cudzích domén a <code>eval()</code>.</li>
            </ul>
        </div>
        <div class="alert alert-secondary small">
            Vo FW Vajíčko sa CSP nastavuje v <code>App\Configuration::CONTENT_SECURITY_POLICY</code>
            (a <code>CONTENT_SECURITY_POLICY_REPORT_ONLY</code>).
        </div>
    </div>
</div>

<script nonce="<?= e($nonce) ?>">
    document.getElementById('test-nonce').textContent = '✅ inline skript s nonce – vykonal sa';
</script>
<script>
    document.getElementById('test-inline').textContent = '✅ inline skript bez nonce – vykonal sa';
</script>
<script nonce="<?= e($nonce) ?>">
    // script.js je načítaný v hlavičke stránky (povolený zdroj 'self')
    document.getElementById('test-external').textContent =
        typeof window.vaiiScriptLoaded !== 'undefined'
            ? '✅ skript z vlastnej domény (script.js) – vykonal sa'
            : '❌ skript z vlastnej domény (script.js) – nevykonal sa';
</script>
