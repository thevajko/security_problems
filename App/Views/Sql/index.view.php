<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $mode */
/** @var string|null $id */
/** @var string|null $sql */
/** @var array|null $rows */
/** @var string|null $error */

$title = 'SQL injection';
$slide = '11–12';
require __DIR__ . '/../_Partials/header.php';

$payloads = [
    '1254' => 'v poriadku',
    '1254 or id<>0' => 'všetci zákazníci',
    "1254'" => 'chyba SQL',
    '0 UNION SELECT id, login, password, NULL, NULL, NULL FROM users' => 'heslá používateľov',
    '0 UNION SELECT 1, version(), database(), user(), @@hostname, NULL' => 'informácie o DB serveri',
    '0 UNION SELECT 1, table_name, column_name, NULL, NULL, NULL FROM information_schema.columns WHERE table_schema=database()' => 'štruktúra DB',
];
?>
<p>
    Pozmenenie SQL dopytu tak, aby vrátil (alebo zmenil) dáta, ktoré potrebuje útočník. Skript vypíše zákazníka
    podľa parametra <code>ID</code>, ktorý sa vkladá priamo do SQL dopytu.
</p>

<div class="row g-4">
    <div class="col-lg-7">
        <form method="get" class="card card-body mb-3">
            <input type="hidden" name="c" value="sql">
            <input type="hidden" name="mode" value="<?= e($mode) ?>">
            <label class="form-label" for="ID">ID zákazníka</label>
            <div class="input-group">
                <input class="form-control font-monospace" id="ID" name="ID" value="<?= e($id) ?>" placeholder="1254">
                <button class="btn btn-primary">Zobraziť</button>
            </div>
            <div class="mt-3 small">Vyskúšajte:
                <?php foreach ($payloads as $p => $label) { ?>
                    <a class="payload" title="<?= e($p) ?>"
                       href="<?= $link->url(['mode' => $mode, 'ID' => $p]) ?>"><?= e($label) ?></a>
                <?php } ?>
            </div>
        </form>

        <?php if ($sql !== null) { ?>
            <div class="mb-2">Vykonaný SQL dopyt:
                <code class="d-block p-2 bg-body-tertiary"><?= e($sql) ?></code>
                <?php if ($mode === 'safe') { ?>
                    <span class="small">parameter: <code><?= e(var_export($id, true)) ?></code></span>
                <?php } ?>
            </div>
        <?php } ?>
        <?php if ($error) { ?>
            <div class="alert alert-danger font-monospace small"><?= e($error) ?></div>
        <?php } elseif ($rows !== null) { ?>
            <?php if (count($rows) === 0) { ?>
                <div class="alert alert-info">Žiadny záznam.</div>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead>
                        <tr><?php foreach (array_keys($rows[0]) as $col) { ?><th><?= e($col) ?></th><?php } ?></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $row) { ?>
                            <tr><?php foreach ($row as $val) { ?><td><?= e($val) ?></td><?php } ?></tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        <?php } ?>
    </div>
    <div class="col-lg-5">
        <?php if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $code = <<<'PHP'
// slajd: mysqli_query($conn, "SELECT * FROM zakaznici WHERE id=".$_GET["ID"]);
$sql = "SELECT * FROM zakaznici WHERE id=" . $id;
$rows = Connection::getInstance()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
PHP;
            require __DIR__ . '/../_Partials/code.php';
            ?>
            <div class="alert alert-warning">
                <code>?ID=1254+or+id%3C%3E0</code> →
                <code>SELECT * FROM zakaznici WHERE id=1254 OR id&lt;&gt;0</code> – podmienka platí pre všetky
                riadky. Pomocou <code>UNION</code> útočník pripojí výsledok ľubovoľného iného dopytu.
            </div>
        <?php } else {
            $codeKind = 'safe';
            $code = <<<'PHP'
$stmt = $pdo->prepare("SELECT * FROM zakaznici WHERE id = ?");
$stmt->execute([$_GET["ID"]]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
PHP;
            require __DIR__ . '/../_Partials/code.php';
            ?>
            <div class="alert alert-success">
                Hodnota parametra sa nikdy nestane súčasťou SQL príkazu – DB ju berie len ako dáta.
                Reťazec <code>1254 or id&lt;&gt;0</code> sa porovná s číselným stĺpcom ako hodnota (MySQL ho
                pretypuje na 1254). Navyše je vhodné vstup validovať, napr. <code>filter_var($id, FILTER_VALIDATE_INT)</code>.
            </div>
        <?php } ?>
    </div>
</div>
