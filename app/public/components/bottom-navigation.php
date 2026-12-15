<?php
/**
 * Bottom navigation partial (Figma "bottom-navigation" 14:469).
 * Three tabs fixed at the bottom of the screen: Garde-robe / Tenues / Compte.
 * Needs app/src/renderer.php (for renderIcon()).
 * Put it right before render('footer') so theme.css can keep the footer above it.
 *
 * Usage:
 *   render('bottom-navigation', ['active' => 'wardrobe']);
 *   render('bottom-navigation', ['active' => 'outfits', 'basePath' => '../']); // demo/ pages
 *
 * $data keys (all optional):
 * - 'active'   (string) Current tab: 'wardrobe' | 'outfits' | 'account'.
 *               It gets aria-current="page". Default: '' (no active tab).
 * - 'basePath' (string) Path from the current page to app/public/. Default: './'.
 */
global $t;

$basePath = $basePath ?? './';
$active = $active ?? '';

// One entry per tab, in the fixed Figma order. The outfits tab is the home page.
$tabs = [
    ['key' => 'wardrobe', 'href' => 'wardrobe.php', 'icon' => 'hanger', 'label' => $t['nav_wardrobe']],
    ['key' => 'outfits', 'href' => 'index.php', 'icon' => 'outfits', 'label' => $t['nav_outfits']],
    ['key' => 'account', 'href' => 'account.php', 'icon' => 'user', 'label' => $t['nav_account']],
];
?>
<nav class="dv-bottom-navigation" aria-label="<?= htmlspecialchars($t['nav_main']) ?>">
    <?php foreach ($tabs as $tab) { ?>
        <a href="<?= htmlspecialchars($basePath . $tab['href']) ?>" <?= $tab['key'] === $active ? 'aria-current="page"' : '' ?>>
            <?= renderIcon($tab['icon']) ?>
            <span><?= htmlspecialchars($tab['label']) ?></span>
        </a>
    <?php } ?>
</nav>
