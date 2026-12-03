<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var string $mode */
/** @var string $login */
/** @var string|null $where */
/** @var string|null $message */
/** @var bool $success */
/** @var bool $legit */
/** @var array|null $foundUsers */

$title = 'SQL injection vo FW Vajíčko';
$slide = '13';
require __DIR__ . '/../_Partials/header.php';

$payload = "xxx' UNION SELECT id, login, (SELECT password FROM users WHERE login='fero') AS password FROM users WHERE login='peter";
?>
<p>
    Nesprávne použitie metódy <code>getAll()</code> – podmienka WHERE je zostavená spájaním reťazcov. Útočník
    <strong>fero</strong> (heslo <code>fero</code>) sa prihlási pod loginom <strong>peter</strong>, hoci Petrovo
    heslo nepozná: dopyt vráti Petrov riadok, ale s hashom Ferovho hesla.
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <form method="post" class="card card-body mb-3" action="<?= $link->url(['mode' => $mode]) ?>">
            <div class="mb-3">
                <label class="form-label" for="login">Login</label>
                <textarea class="form-control font-monospace" id="login" name="login" rows="3"><?= e($login) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Heslo</label>
                <input class="form-control" type="text" id="password" name="password" value="fero">
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-primary">Prihlásiť</button>
                <button class="btn btn-outline-danger" type="button" id="fill-payload">Vložiť útok do loginu</button>
            </div>
            <div class="small text-body-secondary mt-2">Účty: peter / peter, fero / fero, admin / admin</div>
        </form>

        <?php if ($where !== null) { ?>
            <div class="mb-2">Podmienka WHERE odovzdaná do <code>User::getAll()</code>:
                <code class="d-block p-2 bg-body-tertiary"><?= e($where) ?></code>
            </div>
        <?php } ?>
        <?php if ($foundUsers !== null) { ?>
            <div class="mb-2 small">Riadky vrátené z DB:</div>
            <table class="table table-sm small">
                <thead><tr><th>id</th><th>login</th><th>password (hash)</th></tr></thead>
                <tbody>
                <?php foreach ($foundUsers as $u) { ?>
                    <tr><td><?= e($u['id']) ?></td><td><?= e($u['login']) ?></td>
                        <td class="font-monospace text-break"><?= e($u['password']) ?></td></tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } ?>
        <?php if ($message) { ?>
            <div class="alert <?= $success ? ($legit ? 'alert-success' : 'alert-danger') : 'alert-secondary' ?>"><?= e($message) ?></div>
        <?php } ?>
    </div>
    <div class="col-lg-6">
        <?php if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $code = <<<'PHP'
$users = User::getAll("login='{$_POST['login']}'");
$user = $users[0] ?? null;
if ($user !== null && password_verify($_POST['password'], $user->getPassword())) {
    // prihlásený ako $user
}
PHP;
            require __DIR__ . '/../_Partials/code.php';
            ?>
            <div class="mb-2">Modifikovaný SQL dopyt (login používateľa):</div>
            <pre class="output small"><?= e("SELECT id, login, password FROM users\nWHERE login='" . $payload . "'") ?></pre>
        <?php } else {
            $codeKind = 'safe';
            $code = <<<'PHP'
$users = User::getAll('login=?', [$_POST['login']]);
$user = $users[0] ?? null;
if ($user !== null && password_verify($_POST['password'], $user->getPassword())) {
    // prihlásený ako $user
}
PHP;
            require __DIR__ . '/../_Partials/code.php';
            ?>
            <div class="alert alert-success">Celý reťazec sa porovná so stĺpcom <code>login</code> ako hodnota – taký
                používateľ neexistuje.
            </div>
        <?php } ?>
    </div>
</div>
<script>
    document.getElementById('fill-payload').addEventListener('click', () => {
        document.getElementById('login').value = <?= json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
        document.getElementById('password').value = 'fero';
    });
</script>
