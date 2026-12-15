<?php
/**
 * wardrobe-empty.php — empty wardrobe card (Figma 14:372, screen 04 "Accueil vide").
 *
 * Shown when the user has no item yet: hanger icon, title, short text and a
 * primary button "Ajouter un vêtement" that opens addItem.php.
 *
 * $data keys (all optional):
 *   - basePath    (string) Prefix of the link ('./' or '../' from app/public/demo/). Default: './'.
 *   - title       (string) Default: $t['wardrobe_empty_title'].
 *   - text        (string) Default: $t['wardrobe_empty_text'].
 *   - buttonLabel (string) Default: $t['add_item'].
 *   - href        (string) Button link. Default: basePath . 'addItem.php'.
 *
 * Example:
 *   render('wardrobe-empty');
 *   render('wardrobe-empty', ['basePath' => '../']);   // from app/public/demo/
 *
 * CSS: .dv-wardrobe-empty in css/components.css (uses .dv-button for the button).
 */
global $t;

$basePath    = $basePath ?? './';
$title       = $title ?? $t['wardrobe_empty_title'];
$text        = $text ?? $t['wardrobe_empty_text'];
$buttonLabel = $buttonLabel ?? $t['add_item'];
$href        = $href ?? $basePath . 'addItem.php';
?>
<section class="dv-wardrobe-empty">
    <?= renderIcon('hanger', ['class' => 'icon']) ?>
    <h2 class="title"><?= htmlspecialchars($title) ?></h2>
    <p class="text"><?= htmlspecialchars($text) ?></p>
    <a class="dv-button primary md" href="<?= htmlspecialchars($href) ?>">
        <?= renderIcon('plus', ['class' => 'dv-icon']) ?>
        <span><?= htmlspecialchars($buttonLabel) ?></span>
    </a>
</section>
