<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $mode */
/** @var string|null $subor */
/** @var string[] $files */
/** @var string|null $path */
/** @var string|null $content */
/** @var string|null $error */

$title = 'Directory traversal';
$slide = '10';
require __DIR__ . '/../_Partials/header.php';

$payloads = ['../../../../../../etc/passwd', '../../App/Configuration.php', '../../docker/.env', '../../../../../../etc/os-release'];
?>
<p>
    Skript vypíše obsah súboru z adresára <code>data/files/</code> podľa parametra <code>subor</code>.
    Pomocou <code>../</code> sa útočník dostane mimo tohto adresára a prečíta napr. <code>/etc/passwd</code>
    alebo konfiguráciu aplikácie s heslom k databáze.
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card card-body mb-3">
            <div class="mb-2">Súbory v adresári:</div>
            <div class="mb-3">
                <?php foreach ($files as $f) { ?>
                    <a class="btn btn-sm btn-outline-primary me-1"
                       href="<?= $link->url(['mode' => $mode, 'subor' => $f]) ?>"><?= e($f) ?></a>
                <?php } ?>
            </div>
            <div class="small">Zneužitie:
                <?php foreach ($payloads as $p) { ?>
                    <a class="payload" href="<?= $link->url(['mode' => $mode, 'subor' => $p]) ?>"><?= e($p) ?></a>
                <?php } ?>
            </div>
        </div>

        <?php if ($subor !== null) { ?>
            <div class="mb-2 small">URL parameter: <code>?subor=<?= e($subor) ?></code></div>
            <?php if ($path) { ?>
                <div class="mb-2 small">Otvorená cesta: <code><?= e($path) ?></code></div>
            <?php } ?>
            <?php if ($error) { ?>
                <div class="alert alert-danger"><?= e($error) ?></div>
            <?php } else { ?>
                <pre class="output"><?= e($content) ?></pre>
            <?php } ?>
        <?php } ?>
    </div>
    <div class="col-lg-6">
        <?php if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $code = <<<'PHP'
// slajd: <?php $fp = fopen($_GET['subor'], 'r'); fpassthru($fp); ?>
$path = $this->filesDir() . $subor;
$fp = fopen($path, 'r');
$content = stream_get_contents($fp);
PHP;
            require __DIR__ . '/../_Partials/code.php';
        } else {
            $codeKind = 'safe';
            $code = <<<'PHP'
$baseDir = realpath($this->filesDir());
// basename() odstráni z názvu všetky adresáre (../../etc/passwd → passwd)
$path = realpath($baseDir . DIRECTORY_SEPARATOR . basename($subor));
// realpath() vráti skutočnú cestu – overíme, že je v povolenom adresári
if ($path === false || !str_starts_with($path, $baseDir . DIRECTORY_SEPARATOR) || !is_file($path)) {
    $error = 'Súbor neexistuje alebo k nemu nemáte prístup.';
} else {
    $content = file_get_contents($path);
}
// ešte lepšie: whitelist povolených súborov, napr. in_array($subor, ['abc.txt', 'def.txt'], true)
PHP;
            require __DIR__ . '/../_Partials/code.php';
        } ?>
    </div>
</div>
