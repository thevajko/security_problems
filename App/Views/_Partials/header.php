<?php
/**
 * Hlavička stránky s ukážkou: nadpis, číslo slajdu a prepínač zraniteľná / bezpečná verzia.
 *
 * Očakávané premenné:
 * @var \Framework\Support\LinkGenerator $link
 * @var string $title     nadpis ukážky
 * @var string $slide     číslo slajdu v prednáške
 * @var string $mode      aktuálny režim (kľúč z $modes)
 * @var array|null $modes voliteľné vlastné režimy [kľúč => popis], predvolene vuln/safe; [] = bez prepínača
 * @var array|null $modeParams ďalšie parametre, ktoré sa zachovajú pri prepnutí režimu
 */
$modes ??= ['vuln' => 'Zraniteľná verzia', 'safe' => 'Bezpečná verzia'];
$modeParams ??= [];
?>
<div class="demo-header mb-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-1">
            <li class="breadcrumb-item"><a href="<?= $link->url('home.index') ?>">Príklady</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= e($title) ?></li>
        </ol>
    </nav>
    <div class="d-flex flex-wrap align-items-center gap-3">
        <h1 class="h2 mb-0"><?= e($title) ?></h1>
        <span class="badge text-bg-secondary">slajd <?= e($slide) ?></span>
    </div>
    <?php if ($modes) { ?>
    <ul class="nav nav-pills mt-3 mode-switch">
        <?php foreach ($modes as $key => $label) { ?>
            <li class="nav-item">
                <a class="nav-link mode-<?= e($key) ?> <?= $key === $mode ? 'active' : '' ?>"
                   href="<?= $link->url(['mode' => $key] + $modeParams) ?>"><?= e($label) ?></a>
            </li>
        <?php } ?>
    </ul>
    <?php } ?>
</div>
