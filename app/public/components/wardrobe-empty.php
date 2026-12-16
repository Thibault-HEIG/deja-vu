<?php
/**
 * wardrobe-empty.php — empty state card (Figma 14:372).
 *
 * Screen 04 "Accueil vide": no item yet, button "Ajouter un vêtement" (addItem.php).
 * Screen "04 · Accueil · Aucune tenue" (110:2459): items but no outfit yet,
 * button "Composer une tenue" with the outfits icon (generateOutfit.php).
 *
 * $data keys (all optional):
 *   - basePath    (string) Prefix of the link ('./' or '../' from app/public/demo/). Default: './'.
 *   - title       (string) Default: $t['wardrobe_empty_title'].
 *   - text        (string) Default: $t['wardrobe_empty_text'].
 *   - buttonLabel (string) Default: $t['add_item'].
 *   - href        (string) Button link. Default: basePath . 'addItem.php'.
 *   - buttonIcon  (string) Icon of the button (img/icons/). Default: 'plus'.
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
$buttonIcon  = $buttonIcon ?? 'plus';
?>
<section class="dv-wardrobe-empty">
    <?= renderIcon('hanger', ['class' => 'icon']) ?>
    <h2 class="title"><?= htmlspecialchars($title) ?></h2>
    <p class="text"><?= htmlspecialchars($text) ?></p>
    <a class="dv-button primary md" href="<?= htmlspecialchars($href) ?>">
        <?= renderIcon($buttonIcon, ['class' => 'dv-icon']) ?>
        <span><?= htmlspecialchars($buttonLabel) ?></span>
    </a>
</section>
