<?php
/**
 * Top menu partial (Figma "top-menu" 45:1703).
 * Sticky bar with an optional action on the left and the Déjà-vu logo on the right.
 * Needs app/src/renderer.php (for renderIcon()).
 *
 * Usage:
 *   render('top-menu');                                             // logo only
 *   render('top-menu', ['backHref' => 'index.php']);                // "Retour" + arrow
 *   render('top-menu', ['backHref' => 'wardrobe.php', 'backLabel' => $t['nav_cancel'], 'backIcon' => 'close']);
 *   render('top-menu', ['backHref' => 'account.php', 'backLabel' => $t['nav_my_account'], 'backIcon' => 'user']);
 *   render('top-menu', ['logoHref' => 'welcome.php']);              // logged-out pages
 *
 * $data keys (all optional):
 * - 'backHref'  (string) Link of the left action, relative to the current page.
 *                Default: '' (no action, only the logo is shown).
 * - 'backLabel' (string) Text of the left action. Default: $t['nav_back'] ("Retour").
 *                Figma shows the 'arrow-left' (back) and 'close' (cancel) actions as
 *                icon only: their label is then only read by screen readers (.sr-only).
 * - 'backIcon'  (string) Any icon of img/icons/: 'arrow-left' (default) | 'close' |
 *                'user' (account) | 'outfits' / 'hanger' (demo pages).
 * - 'logoHref'  (string) Link of the logo. Default: $basePath . 'index.php'.
 * - 'basePath'  (string) Path from the current page to app/public/. Default: './'
 *                (pages in demo/ pass '../').
 */
global $t;

$basePath = $basePath ?? './';
$backHref = $backHref ?? '';
$backLabel = $backLabel ?? $t['nav_back'];
$backIcon = $backIcon ?? 'arrow-left';
$logoHref = $logoHref ?? $basePath . 'index.php';

$labelIsVisible = !in_array($backIcon, ['arrow-left', 'close'], true);
?>
<header class="dv-top-menu">
    <?php if ($backHref !== '') { ?>
        <a class="dv-top-menu-action" href="<?= htmlspecialchars($backHref) ?>">
            <?= renderIcon($backIcon) ?>
            <span <?= $labelIsVisible ? '' : 'class="sr-only"' ?>><?= htmlspecialchars($backLabel) ?></span>
        </a>
    <?php } ?>

    <a class="dv-top-menu-logo" href="<?= htmlspecialchars($logoHref) ?>">
        <img src="<?= htmlspecialchars($basePath) ?>img/logo_dark.svg" alt="<?= htmlspecialchars($t['top_menu_home']) ?>" width="64" height="35">
    </a>
</header>
