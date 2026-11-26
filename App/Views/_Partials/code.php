<?php
/**
 * Výpis zdrojového kódu ukážky.
 *
 * @var string $code      zdrojový kód
 * @var string|null $codeTitle nadpis bloku
 * @var string|null $codeKind  'vuln' | 'safe' | null
 */
$codeKind ??= null;
$codeTitle ??= match ($codeKind) {
    'vuln' => 'Chybný kód',
    'safe' => 'Opravený kód',
    default => 'Kód',
};
?>
<div class="code-block code-<?= e($codeKind ?? 'plain') ?> mb-3">
    <div class="code-title"><?= e($codeTitle) ?></div>
    <pre><code><?= e(trim($code)) ?></code></pre>
</div>
