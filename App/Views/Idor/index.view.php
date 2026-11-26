<?php
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */
/** @var string $mode */
/** @var \App\Models\Post[] $posts */
/** @var int $userId */

$title = 'Chybná kontrola prístupu (IDOR)';
$slide = '22';
require __DIR__ . '/../_Partials/header.php';
?>
<p>
    <em>Insecure Direct Object Reference</em> – aplikácia overí prihlásenie, ale nie právo na konkrétny záznam.
    Tlačidlo „Upraviť“ je len pri vašich príspevkoch, no útočník stačí zmeniť <code>id</code> v URL.
    OWASP Top 10:2025 – A01 Broken Access Control (najčastejšie riziko).
</p>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="mb-2">Prihlásený: <strong><?= e($user->getName()) ?></strong> (id <?= e($userId) ?>)</div>
        <table class="table">
            <thead><tr><th>id</th><th>Autor</th><th>Názov</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($posts as $post) { ?>
                <tr>
                    <td><?= e($post->getId()) ?></td>
                    <td><?= e($post->getAuthor()?->getLogin()) ?></td>
                    <td>
                        <strong><?= e($post->getTitle()) ?></strong>
                        <div class="small text-body-secondary"><?= e($post->getText()) ?></div>
                    </td>
                    <td>
                        <?php if ($post->getUserId() === $userId) { ?>
                            <a class="btn btn-sm btn-primary"
                               href="<?= $link->url('idor.edit', ['id' => $post->getId(), 'mode' => $mode]) ?>">Upraviť</a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        <div class="alert alert-warning small">
            <strong>Postup útoku:</strong> prihláste sa ako <code>peter</code> (heslo <code>peter</code>), otvorte úpravu
            svojho príspevku (<code>…&amp;a=edit&amp;id=15</code>) a v adresnom riadku zmeňte <code>id</code> na
            <code>16</code> – príspevok používateľa fero.
            <?php $foreign = array_values(array_filter($posts, fn($p) => $p->getUserId() !== $userId))[0] ?? null; ?>
            <?php if ($foreign) { ?>
                <br>Skratka: <a href="<?= $link->url('idor.edit', ['id' => $foreign->getId(), 'mode' => $mode]) ?>">upraviť
                    cudzí príspevok č. <?= e($foreign->getId()) ?></a>
            <?php } ?>
        </div>
    </div>
    <div class="col-lg-6">
        <?php if ($mode === 'vuln') {
            $codeKind = 'vuln';
            $code = <<<'PHP'
public function authorize(Request $request, string $action): bool
{
    return $this->user->isLoggedIn();   // len prihlásenie
}

public function edit(Request $request): Response
{
    $post = Post::getOne($request->value('id'));
    // chýba kontrola vlastníka!
    ...
}
PHP;
        } else {
            $codeKind = 'safe';
            $code = <<<'PHP'
public function edit(Request $request): Response
{
    $post = Post::getOne($request->value('id'));
    if ($post->getUserId() !== $this->user->getIdentity()->getId()) {
        throw new HttpException(403);   // 403 Forbidden
    }
    ...
}
PHP;
        }
        require __DIR__ . '/../_Partials/code.php';
        ?>
        <div class="alert alert-info small">
            Skrytie tlačidla v používateľskom rozhraní nestačí – požiadavku vie poslať ktokoľvek.
            Vo FW Vajíčko: metóda <code>authorize()</code> v kontroléri + kontrola vlastníka záznamu
            (pozor, kontrolovať treba zobrazenie formulára aj jeho uloženie).
        </div>
    </div>
</div>
