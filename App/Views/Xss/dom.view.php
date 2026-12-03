<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $mode */

$title = 'XSS – DOM based';
$slide = '15';
require __DIR__ . '/../_Partials/header.php';

$payloads = ['Jano', '<b>Jano</b>', '<img src=x onerror=alert(document.cookie)>', '<script>alert(document.cookie)</script>',
    "<img src=x onerror=\"document.body.style.background='red'\">"];
?>
<p>
    Chybný je len JavaScript na strane klienta – parameter <code>meno</code> z URL vloží do stránky cez
    <code>innerHTML</code>. Server o útoku nevie (kód útoku nemusí na server vôbec prísť, napr. za <code>#</code>).
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <form method="get" class="card card-body mb-3">
            <input type="hidden" name="c" value="xss">
            <input type="hidden" name="a" value="dom">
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

        <div class="card card-body result-box">
            <h3 class="h4 mb-0" id="pozdrav"></h3>
        </div>

        <div class="alert alert-info mt-3 small">
            <strong>Prečo <code>onerror</code>, a nie <code>&lt;script&gt;</code>?</strong>
            <ol class="mb-0">
                <li><code>innerHTML</code> vloží <code>&lt;img src=x&gt;</code></li>
                <li>„x“ sa nenačíta → udalosť <code>error</code></li>
                <li>prehliadač spustí kód z <code>onerror</code></li>
            </ol>
            <code>&lt;script&gt;</code> vložený cez <code>innerHTML</code> sa nespustí (HTML5).
        </div>
    </div>
    <div class="col-lg-6">
        <?php if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $code = <<<'JS'
<script>
    const meno = new URLSearchParams(location.search).get("meno");
    document.getElementById("pozdrav").innerHTML = "Ahoj " + meno;
</script>
JS;
        } else {
            $codeKind = 'safe';
            $code = <<<'JS'
<script>
    const meno = new URLSearchParams(location.search).get("meno");
    // textContent vloží text, HTML značky sa neinterpretujú
    document.getElementById("pozdrav").textContent = "Ahoj " + meno;
    // ak musí byť HTML: element.innerHTML = DOMPurify.sanitize(html);
</script>
JS;
        }
        require __DIR__ . '/../_Partials/code.php';
        ?>
    </div>
</div>

<script>
    const meno = new URLSearchParams(location.search).get("meno");
    if (meno !== null) {
        <?php if ($mode === 'vuln') { ?>
        document.getElementById("pozdrav").innerHTML = "Ahoj " + meno;
        <?php } else { ?>
        document.getElementById("pozdrav").textContent = "Ahoj " + meno;
        <?php } ?>
    }
</script>
