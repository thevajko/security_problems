<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $mode */
/** @var string|null $meno */

$title = 'XSS – reflected';
$slide = '16';
require __DIR__ . '/../_Partials/header.php';

$payloads = ['Jano', '<b>Jano</b>', "<script>alert('Toto je XSS útok!')</script>",
    '<img src=x onerror=alert(document.cookie)>',
    '<form action="https://example.com/phish" method="post"><input name="heslo" placeholder="Zadajte heslo"><button>Prihlásiť</button></form>'];
?>
<p>
    Server vráti hodnotu parametra z URL do stránky bez escapovania. Útočník pošle obeti upravený odkaz
    (e-mail, chat, …) a skript sa vykoná v kontexte napadnutej stránky – má prístup k jej cookies a obsahu.
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <form method="get" class="card card-body mb-3">
            <input type="hidden" name="c" value="xss">
            <input type="hidden" name="a" value="reflected">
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
            <div class="card card-body result-box">
                <h3 class="h4 mb-0">Ahoj
                    <?php if ($mode === 'vuln') { ?>
                        <?= $meno /* ZRANITEĽNÉ: bez escapovania */ ?>
                    <?php } else { ?>
                        <?= e($meno) ?>
                    <?php } ?>
                </h3>
            </div>
        <?php } ?>
    </div>
    <div class="col-lg-6">
        <?php if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $code = <<<'PHP'
<?php echo $_GET['meno']; ?>

<!-- vo view frameworku: -->
<h3>Ahoj <?= $meno ?></h3>
PHP;
        } else {
            $codeKind = 'safe';
            $code = <<<'PHP'
<?php echo htmlspecialchars($_GET['meno'], ENT_QUOTES, 'UTF-8'); ?>

<!-- vo view frameworku Vajíčko je na to funkcia e(): -->
<h3>Ahoj <?= e($meno) ?></h3>
PHP;
        }
        require __DIR__ . '/../_Partials/code.php';
        ?>
        <div class="alert alert-info small">
            Escapovanie zmení <code>&lt;</code> na <code>&amp;lt;</code>, <code>&gt;</code> na <code>&amp;gt;</code>,
            <code>"</code> na <code>&amp;quot;</code> … Prehliadač potom značky len zobrazí ako text.
        </div>
    </div>
</div>
