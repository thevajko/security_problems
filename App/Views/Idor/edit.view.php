<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var string $mode */
/** @var \App\Models\Post $post */

$title = 'Chybná kontrola prístupu (IDOR)';
$slide = '60';
$modeParams = ['id' => $post->getId()];
require __DIR__ . '/../_Partials/header.php';
$isOwner = $post->getUserId() === $user->getIdentity()->getId();
?>
<div class="row">
    <div class="col-lg-6">
        <?php if (!$isOwner) { ?>
            <div class="alert alert-danger">
                Upravujete príspevok používateľa <strong><?= e($post->getAuthor()?->getLogin()) ?></strong>, hoci ste
                prihlásený ako <strong><?= e($user->getName()) ?></strong>!
            </div>
        <?php } ?>
        <form method="post" action="<?= $link->url('idor.edit', ['id' => $post->getId(), 'mode' => $mode]) ?>"
              class="card card-body">
            <h2 class="h5">Úprava príspevku č. <?= e($post->getId()) ?></h2>
            <div class="mb-2">
                <label class="form-label" for="title">Názov</label>
                <input class="form-control" id="title" name="title" value="<?= e($post->getTitle()) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="text">Text</label>
                <textarea class="form-control" id="text" name="text" rows="4" required><?= e($post->getText()) ?></textarea>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary">Uložiť</button>
                <a class="btn btn-outline-secondary" href="<?= $link->url('idor.index', ['mode' => $mode]) ?>">Späť</a>
            </div>
        </form>
    </div>
</div>
