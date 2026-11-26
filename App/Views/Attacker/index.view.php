<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\StolenData[] $items */
?>
<div class="attacker-page">
    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
        <h1 class="h2 mb-0">☠ Server útočníka</h1>
        <form method="post" action="<?= $link->url('attacker.clear') ?>">
            <button class="btn btn-sm btn-outline-light">Vymazať záznamy</button>
        </form>
        <a class="btn btn-sm btn-outline-light" href="<?= $link->url('attacker.index') ?>">Obnoviť</a>
    </div>
    <p>
        Sem posielajú dáta XSS útoky z ukážok <a href="<?= $link->url('xss.stored') ?>">stored XSS</a>
        a <a href="<?= $link->url('session.index') ?>">session hijacking</a>.
        V skutočnosti by tento skript bežal na serveri útočníka (inej doméne).
    </p>

    <details class="mb-3">
        <summary>Ako ukradnutú session použiť (session hijacking)</summary>
        <ol class="mt-2">
            <li>Obeť (napr. prihlásený <em>admin</em>) si zobrazí stránku so škodlivým komentárom.</li>
            <li>Tu sa objaví jej cookie <code>PHPSESSID=…</code>.</li>
            <li>Útočník otvorí aplikáciu v inom prehliadači (alebo v anonymnom okne), v nástrojoch vývojára
                (F12 → Application/Úložisko → Cookies) nastaví <code>PHPSESSID</code> na ukradnutú hodnotu.</li>
            <li>Po obnovení stránky je prihlásený ako obeť – bez znalosti hesla.</li>
        </ol>
        Ak má cookie príznak <code>HttpOnly</code>, <code>document.cookie</code> ju neobsahuje a útok zlyhá.
    </details>

    <table class="table table-dark table-sm table-striped">
        <thead>
        <tr><th>Čas</th><th>Ukradnuté dáta</th><th>Stránka (Referer)</th><th>Prehliadač</th></tr>
        </thead>
        <tbody>
        <?php if (count($items) === 0) { ?>
            <tr><td colspan="4" class="text-center">Zatiaľ nič…</td></tr>
        <?php } ?>
        <?php foreach ($items as $item) { ?>
            <tr>
                <td class="text-nowrap"><?= e($item->getCreatedAt()) ?></td>
                <td class="font-monospace text-break"><?= e($item->getData()) ?></td>
                <td class="small text-break"><?= e($item->getReferer()) ?></td>
                <td class="small"><?= e($item->getUserAgent()) ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
