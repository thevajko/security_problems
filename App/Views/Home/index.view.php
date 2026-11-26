<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var array $examples */
/** @var bool $reset */
?>
<div class="home-intro mb-4">
    <h1 class="h2">Bezpečnosť webových aplikácií – ukážky útokov</h1>
    <p class="mb-2">
        Príklady k prednáške <strong>VAII 10 – Bezpečnosť a AA</strong> (1. časť: útoky na webové aplikácie).
        Každá ukážka má <span class="badge text-bg-danger">zraniteľnú</span> verziu, na ktorej si útok vyskúšate, a
        <span class="badge text-bg-success">bezpečnú</span> verziu s opraveným kódom.
    </p>
    <div class="alert text-bg-danger small mb-2">
        <strong>Pozor:</strong> aplikácia je zámerne zraniteľná (umožňuje spúšťať príkazy na serveri a čítať súbory).
        Spúšťajte ju len lokálne v Dockeri, nikdy na verejnom serveri.
    </div>
    <div class="d-flex flex-wrap gap-3 align-items-center small">
        <span>Účty: <code>peter / peter</code>, <code>fero / fero</code>, <code>admin / admin</code></span>
        <a href="<?= $link->url('attacker.index') ?>">☠ Server útočníka</a>
        <form method="post" action="<?= $link->url('home.reset') ?>"
              onsubmit="return confirm('Obnoviť databázu do pôvodného stavu a zmazať nahraté súbory?')">
            <button class="btn btn-sm btn-outline-secondary">Obnoviť dáta</button>
        </form>
        <?php if ($reset) { ?><span class="text-success">Dáta boli obnovené.</span><?php } ?>
    </div>
</div>

<div class="row g-3">
    <?php foreach ($examples as $i => $ex) {
        $params = $ex['a'] === 'index' ? $ex['c'] . '.index' : $ex['c'] . '.' . $ex['a']; ?>
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 example-card">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="example-number"><?= $i + 1 ?></span>
                        <span class="small text-body-secondary text-end">slajd <?= e($ex['slide']) ?><br><?= e($ex['owasp']) ?></span>
                    </div>
                    <h2 class="h5 card-title">
                        <a href="<?= $link->url($params) ?>"><?= e($ex['title']) ?></a>
                    </h2>
                    <p class="card-text small flex-grow-1"><?= $ex['desc'] /* statický text s HTML entitami */ ?></p>
                    <div class="d-flex gap-2">
                        <?php if ($ex['c'] === 'csp') { ?>
                            <a class="btn btn-sm btn-danger" href="<?= $link->url($params, ['mode' => 'vuln']) ?>">Bez CSP</a>
                            <a class="btn btn-sm btn-warning" href="<?= $link->url($params, ['mode' => 'report']) ?>">Report-Only</a>
                            <a class="btn btn-sm btn-success" href="<?= $link->url($params, ['mode' => 'safe']) ?>">Vynútená</a>
                        <?php } elseif ($ex['c'] === 'session') { ?>
                            <a class="btn btn-sm btn-primary" href="<?= $link->url($params) ?>">Otvoriť ukážku</a>
                        <?php } else { ?>
                            <a class="btn btn-sm btn-danger" href="<?= $link->url($params, ['mode' => 'vuln']) ?>">Zraniteľná</a>
                            <a class="btn btn-sm btn-success" href="<?= $link->url($params, ['mode' => 'safe']) ?>">Bezpečná</a>
                        <?php } ?>
                        <?php if (in_array($ex['c'], ['csrf', 'idor'], true) && !$user->isLoggedIn()) { ?>
                            <span class="small text-body-secondary align-self-center">vyžaduje prihlásenie</span>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>
