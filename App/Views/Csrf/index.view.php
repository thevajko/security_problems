<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var string $mode */
/** @var int $balance */
/** @var array $history */
/** @var string $token */

$title = 'Cross-site request forgery (CSRF)';
$slide = '59';
require __DIR__ . '/../_Partials/header.php';

// Stránka útočníka musí byť na inej „site“ – localhost a 127.0.0.1 sú pre prehliadač rôzne
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$port = parse_url('http://' . $host, PHP_URL_PORT);
$hostname = parse_url('http://' . $host, PHP_URL_HOST);
$attackerHost = ($hostname === '127.0.0.1' ? 'localhost' : '127.0.0.1') . ($port ? ':' . $port : '');
$appUrl = 'http://' . $host . '/';
$attackerUrl = 'http://' . $attackerHost . '/attacker/csrf.html?target=' . rawurlencode($appUrl);
$sameSiteUrl = '/attacker/csrf.html?target=' . rawurlencode($appUrl);
?>
<p>
    Útočník prinúti prihlásenú obeť navštíviť svoju stránku. Tá pošle požiadavku do napadnutej aplikácie –
    prehliadač k nej automaticky pridá session cookie obete. Útočník nezíska prístup k aplikácii, ale vykoná
    akciu, ktorej URL pozná (tu: prevod peňazí).
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Internet banking – účet používateľa <strong><?= e($user->getName()) ?></strong></span>
                <form method="post" action="<?= $link->url('csrf.reset', ['mode' => $mode]) ?>">
                    <button class="btn btn-sm btn-outline-secondary">Reset</button>
                </form>
            </div>
            <div class="card-body">
                <div class="display-6 mb-3 <?= $balance < 1000 ? 'text-danger' : '' ?>"><?= e($balance) ?> €</div>

                <?php if ($mode === 'vuln') { ?>
                    <!-- ZRANITEĽNÉ: GET formulár, bez tokenu -->
                    <form method="get" class="row g-2">
                        <input type="hidden" name="c" value="csrf">
                        <input type="hidden" name="a" value="transferVuln">
                        <div class="col-5"><input class="form-control" name="to" placeholder="Komu" required></div>
                        <div class="col-4"><input class="form-control" name="amount" type="number" min="1" placeholder="Suma" required></div>
                        <div class="col-3"><button class="btn btn-primary w-100">Poslať</button></div>
                    </form>
                <?php } else { ?>
                    <!-- BEZPEČNÉ: POST formulár s CSRF tokenom -->
                    <form method="post" action="<?= $link->url('csrf.transferSafe') ?>" class="row g-2">
                        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                        <div class="col-5"><input class="form-control" name="to" placeholder="Komu" required></div>
                        <div class="col-4"><input class="form-control" name="amount" type="number" min="1" placeholder="Suma" required></div>
                        <div class="col-3"><button class="btn btn-primary w-100">Poslať</button></div>
                    </form>
                <?php } ?>

                <h3 class="h6 mt-4">História prevodov</h3>
                <table class="table table-sm small">
                    <thead><tr><th>Čas</th><th>Komu</th><th>Suma</th><th>Metóda</th><th>Endpoint</th><th>Referer</th></tr></thead>
                    <tbody>
                    <?php if (!$history) { ?>
                        <tr><td colspan="6" class="text-center text-body-secondary">žiadne prevody</td></tr>
                    <?php } ?>
                    <?php foreach (array_reverse($history) as $h) { ?>
                        <tr class="<?= $h['to'] === 'utocnik' ? 'table-danger' : '' ?>">
                            <td><?= e($h['time']) ?></td><td><?= e($h['to']) ?></td><td><?= e($h['amount']) ?> €</td>
                            <td><?= e($h['method']) ?></td><td><?= e($h['endpoint']) ?></td>
                            <td class="text-break"><?= e($h['referer']) ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-body mb-3 border-danger">
            <h3 class="h6">Stránka útočníka</h3>
            <p class="small mb-2">
                Otvorte ju ako obeť (v tomto prehliadači, prihlásený). Beží na adrese
                <code><?= e($attackerHost) ?></code> – pre prehliadač je to iná stránka (site) ako
                <code><?= e($hostname) ?></code>, preto sa uplatní SameSite.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-danger btn-sm" href="<?= e($attackerUrl) ?>" target="_blank">Otvoriť stránku útočníka (cudzia site)</a>
                <a class="btn btn-outline-danger btn-sm" href="<?= e($sameSiteUrl) ?>" target="_blank">… z tej istej site (bez vplyvu SameSite)</a>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <?php if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $code = <<<'PHP'
// URL: ?c=csrf&a=transferVuln&to=utocnik&amount=100
public function transferVuln(Request $request): Response
{
    // prijme GET aj POST, nekontroluje odkiaľ požiadavka prišla
    $to = $request->value('to');
    $amount = (int)$request->value('amount');
    $_SESSION['csrf.balance'] -= $amount;
    ...
}
PHP;
            require __DIR__ . '/../_Partials/code.php';
            $codeKind = null;
            $codeTitle = 'Stránka útočníka (napr. evil.example/vyhra.html)';
            $code = <<<'HTML'
<!-- 1. obrázok – požiadavka sa pošle sama pri načítaní stránky -->
<img src="http://localhost/?c=csrf&a=transferVuln&to=utocnik&amount=100">

<!-- 2. odkaz – obeť naň klikne -->
<a href="http://localhost/?c=csrf&a=transferVuln&to=utocnik&amount=200">Vyhrali ste iPhone!</a>

<!-- 3. skrytý formulár odoslaný JavaScriptom -->
<form id="f" method="post" action="http://localhost/?c=csrf&a=transferVuln">
    <input type="hidden" name="to" value="utocnik">
    <input type="hidden" name="amount" value="300">
</form>
<script>document.getElementById('f').submit();</script>
HTML;
            require __DIR__ . '/../_Partials/code.php';
        } else {
            $codeKind = 'safe';
            $code = <<<'PHP'
// vo formulári:
<input type="hidden" name="csrf_token" value="<?= e($token) ?>">

// v kontroléri:
if (!$request->isPost()) {
    throw new HttpException(405);                    // GET nesmie meniť stav
}
if (!hash_equals($_SESSION['csrf.token'], (string)$request->post('csrf_token'))) {
    throw new HttpException(403);                    // token nesedí
}
// + kontrola hlavičky Origin, session cookie s SameSite=Lax
PHP;
            require __DIR__ . '/../_Partials/code.php';
        } ?>
        <div class="alert alert-info small">
            <strong>Čo uvidíte</strong> (session cookie bez explicitného SameSite, Chrome/Edge ju berú ako
            <code>Lax</code>):
            <ul class="mb-0">
                <li><strong>obrázok</strong> z cudzej site – Chrome cookie nepošle (útok zlyhá), Firefox ju pošle,</li>
                <li><strong>odkaz</strong> (navigácia GET na najvyššej úrovni) – cookie sa pošle aj pri Lax →
                    útok vyjde. Preto <strong>GET nesmie meniť stav</strong>,</li>
                <li><strong>POST formulár</strong> z cudzej site – pri Lax sa cookie nepošle (Chrome ju však prvé
                    2 minúty po vzniku cookie pošle – „Lax+POST“),</li>
                <li>bezpečný endpoint odmietne všetko bez platného <strong>CSRF tokenu</strong>.</li>
            </ul>
            Príznak SameSite sa dá nastaviť na stránke
            <a href="<?= $link->url('session.index') ?>">Session hijacking</a>.
        </div>
    </div>
</div>
