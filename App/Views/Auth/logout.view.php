<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-9 col-md-7 col-lg-5">
            Boli ste odhlásený. <br>
            Môžete sa znova <a href="<?= App\Configuration::LOGIN_URL ?>">prihlásiť</a> alebo sa vrátiť
            na <a href="<?= $link->url("home.index") ?>">zoznam príkladov</a>.
        </div>
    </div>
</div>
