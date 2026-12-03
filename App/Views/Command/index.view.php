<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $mode */
/** @var string|null $server */
/** @var string|null $command */
/** @var string|null $output */
/** @var string|null $error */

$title = 'OS command injection';
$slide = '47';
require __DIR__ . '/../_Partials/header.php';

$payloads = ['localhost', '127.0.0.1', 'localhost;ls -l', 'localhost;cat /etc/passwd', 'localhost && id',
    'x || cat ../App/Configuration.php'];
?>
<p>
    Skript spustí na serveri program <code>ping</code> a parameter <code>server</code> z URL pripojí k príkazu.
    Shell interpretuje znaky <code>;</code>, <code>&amp;&amp;</code>, <code>||</code>, <code>|</code> ako oddeľovače
    príkazov, takže útočník môže spustiť čokoľvek s právami web servera.
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <form method="get" class="card card-body mb-3">
            <input type="hidden" name="c" value="command">
            <input type="hidden" name="mode" value="<?= e($mode) ?>">
            <label class="form-label" for="server">Server, ktorý chcete pingnúť</label>
            <div class="input-group">
                <input class="form-control font-monospace" id="server" name="server" value="<?= e($server) ?>"
                       placeholder="localhost">
                <button class="btn btn-primary">Ping</button>
            </div>
            <div class="mt-3 small">Vyskúšajte:
                <?php foreach ($payloads as $p) { ?>
                    <a class="payload" href="<?= $link->url(['mode' => $mode, 'server' => $p]) ?>"><?= e($p) ?></a>
                <?php } ?>
            </div>
        </form>

        <?php if ($error) { ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php } ?>
        <?php if ($command !== null) { ?>
            <div class="mb-2">Spustený príkaz: <code class="d-block p-2 bg-body-tertiary"><?= e($command) ?></code></div>
            <pre class="output"><?= e($output ?? '') ?></pre>
            <p class="small text-body-secondary">
                Poznámka: v Docker obraze nemusí byť program <code>ping</code> nainštalovaný („ping: not found“).
                Na ukážke to nič nemení – príkaz za <code>;</code> sa vykoná aj tak.
            </p>
        <?php } ?>
    </div>
    <div class="col-lg-6">
        <?php if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $code = <<<'PHP'
// slajd: <?php system('ping '.$_GET['server']); ?>
$command = 'ping -c 2 ' . $server;
$output = shell_exec($command . ' 2>&1');
PHP;
            require __DIR__ . '/../_Partials/code.php';
            ?>
            <div class="alert alert-warning">
                Zneužitie: <code>?server=localhost;ls%20-l</code> → shell vykoná
                <code>ping localhost; ls -l</code>.
            </div>
        <?php } else {
            $codeKind = 'safe';
            $code = <<<'PHP'
// 1. validácia vstupu – whitelist (IP adresa alebo názov hostiteľa)
if (filter_var($server, FILTER_VALIDATE_IP) === false
    && filter_var($server, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) === false) {
    $error = 'Neplatná IP adresa alebo názov servera.';
} else {
    // 2. escapovanie argumentu – escapeshellarg(), nie escapeshellcmd()
    $command = 'ping -c 2 ' . escapeshellarg($server);
    $output = shell_exec($command . ' 2>&1');
}
PHP;
            require __DIR__ . '/../_Partials/code.php';
            ?>
            <div class="alert alert-success">
                Najlepšie riešenie je shell vôbec nevolať a použiť funkciu jazyka (napr. pre DNS
                <code>gethostbyname()</code>).
            </div>
        <?php } ?>
    </div>
</div>
