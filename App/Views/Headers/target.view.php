<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */
/** @var string $mode */
/** @var bool $deleted */
/** @var int $count */

$view->setLayout(null);
?>
<!DOCTYPE html>
<!-- pevná veľkosť písma: tlačidlo musí sedieť presne nad tlačidlom na stránke útočníka -->
<html lang="sk" style="font-size: 16px">

<head>
    <meta charset="UTF-8">
    <title>Nastavenia účtu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= $link->asset('css/styl.css') ?>">
</head>
<body class="clickjacking-target">
<h1 class="h4">Nastavenia účtu</h1>
<p class="small mb-2">Režim: <?= $mode === 'safe' ? 's ochrannými hlavičkami' : 'bez ochranných hlavičiek' ?></p>
<form method="post" action="<?= $link->url('headers.target', ['mode' => $mode]) ?>">
    <button class="btn btn-danger btn-lg" id="delete-account">Zmazať účet</button>
</form>
<?php if ($deleted) { ?>
    <div class="alert alert-danger mt-3 mb-0">Účet bol zmazaný! (kliknutí: <?= e($count) ?>)</div>
<?php } ?>
</body>
</html>
