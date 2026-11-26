<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var string $mode */
/** @var array|null $data */
/** @var array $errors */

$title = 'Validácia vstupu (klient vs. server)';
$slide = '27–30';
require __DIR__ . '/../_Partials/header.php';

$invalid = fn(string $f) => isset($errors[$f]) ? ' is-invalid' : '';
?>
<p>
    Validácia na strane klienta (HTML5 atribúty, JavaScript) zlepšuje UX, ale <strong>nie je bezpečná</strong> –
    ktokoľvek ju obíde cez nástroje vývojára alebo pošle požiadavku priamo (curl, Postman). Jediná spoľahlivá
    forma ochrany je validácia na serveri. Pred SQL injection a XSS chránia hlavne parametrizované dopyty
    a escapovanie výstupu – validácia je len doplnková ochrana.
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <form method="post" class="card card-body mb-3 validation-form" action="<?= $link->url(['mode' => $mode]) ?>">
            <div class="mb-2">
                <label class="form-label" for="meno">Meno</label>
                <input class="form-control<?= $invalid('meno') ?>" id="meno" name="meno" required maxlength="50"
                       value="<?= e($data['meno'] ?? '') ?>">
                <div class="invalid-feedback"><?= e($errors['meno'] ?? '') ?></div>
            </div>
            <div class="mb-2">
                <label class="form-label" for="email">E-mail</label>
                <input class="form-control<?= $invalid('email') ?>" type="email" id="email" name="email" required
                       value="<?= e($data['email'] ?? '') ?>">
                <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
            </div>
            <div class="mb-2">
                <label class="form-label" for="vek">Vek</label>
                <input class="form-control<?= $invalid('vek') ?>" type="number" id="vek" name="vek" min="1" max="120"
                       required value="<?= e($data['vek'] ?? '') ?>">
                <div class="invalid-feedback"><?= e($errors['vek'] ?? '') ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="web">Webová stránka</label>
                <input class="form-control<?= $invalid('web') ?>" type="url" id="web" name="web"
                       value="<?= e($data['web'] ?? '') ?>" placeholder="https://">
                <div class="invalid-feedback"><?= e($errors['web'] ?? '') ?></div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-primary">Odoslať</button>
                <button class="btn btn-outline-danger" formnovalidate id="bypass">Odoslať bez validácie v prehliadači</button>
            </div>
            <div class="small text-body-secondary mt-2">
                Tlačidlo „bez validácie“ (atribút <code>formnovalidate</code>) simuluje útočníka. Rovnako sa dá
                v F12 zmazať atribút <code>required</code> alebo zmeniť <code>type="email"</code> na
                <code>type="text"</code>. Vyskúšajte napr. vek <code>-5</code> alebo web
                <code>javascript:alert(1)</code>.
            </div>
        </form>

        <?php if ($data !== null) { ?>
            <?php if ($errors) { ?>
                <div class="alert alert-danger">Server údaje odmietol (<?= count($errors) ?> chyby).</div>
            <?php } else { ?>
                <div class="alert <?= $mode === 'vuln' ? 'alert-warning' : 'alert-success' ?>">
                    Server údaje <strong>prijal a uložil</strong>:
                    <ul class="mb-0 mt-1">
                        <?php foreach ($data as $k => $v) { ?>
                            <li><?= e($k) ?>: <code><?= e(var_export($v, true)) ?></code></li>
                        <?php } ?>
                    </ul>
                    <?php if ($data['web'] !== '') { ?>
                        Odkaz na profil: <a href="<?= e($data['web']) ?>">môj web</a>
                        <?php if ($mode === 'vuln') { ?>
                            <span class="small">(pri <code>javascript:</code> URL sa po kliknutí spustí skript –
                                <code>e()</code> tu nestačí, schému treba overiť)</span>
                        <?php } ?>
                    <?php } ?>
                </div>
            <?php } ?>
        <?php } ?>
    </div>
    <div class="col-lg-6">
        <?php
        $codeKind = null;
        $codeTitle = 'Client-side: HTML, JavaScript (Constraint Validation API), CSS';
        $code = <<<'HTML'
<input type="email" required>
<input type="number" min="1" max="120">

<script>
const email = document.querySelector('#email');
email.addEventListener('input', () => {
    email.setCustomValidity(email.validity.typeMismatch ? 'Zadajte platný e-mail' : '');
});
</script>

<style> input:invalid { border-color: red; } </style>
HTML;
        require __DIR__ . '/../_Partials/code.php';

        if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $codeTitle = 'Server: dôveruje údajom z prehliadača';
            $code = <<<'PHP'
$meno = $request->post('meno');
$email = $request->post('email');
$vek = $request->post('vek');
$web = $request->post('web');
// uloženie bez akejkoľvek kontroly…
PHP;
        } else {
            $codeKind = 'safe';
            $codeTitle = 'Server: validácia pomocou filter_var()';
            $code = <<<'PHP'
if (trim($meno) === '' || mb_strlen($meno) > 50) {
    $errors['meno'] = 'Meno je povinné, najviac 50 znakov.';
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errors['email'] = 'Zadajte platný e-mail.';
}
if (filter_var($vek, FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 120]]) === false) {
    $errors['vek'] = 'Vek musí byť celé číslo od 1 do 120.';
}
$scheme = strtolower((string)parse_url($web, PHP_URL_SCHEME));
if (filter_var($web, FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
    $errors['web'] = 'Povolené sú len adresy http:// a https://';
}
PHP;
        }
        require __DIR__ . '/../_Partials/code.php';
        ?>
        <div class="alert alert-info small">
            Validácia vstupu ≠ escapovanie výstupu. Validuje sa pri príjme dát, escapuje sa tesne pred výpisom
            podľa kontextu (HTML, atribút, URL, JavaScript, SQL).
        </div>
    </div>
</div>
<script>
    const email = document.querySelector('#email');
    email.addEventListener('input', () => {
        email.setCustomValidity(email.validity.typeMismatch ? 'Zadajte platný e-mail' : '');
    });
    document.getElementById('bypass').addEventListener('click', () => email.setCustomValidity(''));
</script>
