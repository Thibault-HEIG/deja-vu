<?php
/**
 * wardrobe-filters.php — category filters of the wardrobe (Figma 14:364 + 14:366, screen 05).
 *
 * A 2-column grid of chips (Tous, Hauts, Vestes, Bas, Accessoires, Chaussures).
 * Each chip is a plain link (`?category=top`), so filtering works without JS.
 * The current filter gets aria-current="page".
 *
 * $data keys:
 *   - current  (string) Active category: '' (all), 'top', 'jacket', 'bottom', 'accessory' or 'shoes'. Default: ''.
 *   - counts   (array)  Number of items per category, e.g. ['all' => 5, 'top' => 1, ...].
 *                       A missing key hides the count of that chip. Default: [].
 *   - basePath (string) Prefix of the link ('./' or '../' from app/public/demo/). Default: './'.
 *   - page     (string) Page the links point to. Default: 'wardrobe.php' (demo: 'demo-wardrobe.php').
 *
 * Example:
 *   render('wardrobe-filters', ['current' => $category, 'counts' => $categoryCounts]);
 *
 * CSS: .dv-wardrobe-filters / .dv-category-chip in css/components.css.
 */
global $t;

$current  = $current ?? '';
$counts   = $counts ?? [];
$basePath = $basePath ?? './';
$page     = $page ?? 'wardrobe.php';

// Figma order of the chips. The key '' means "every category".
$filters = [
    ''          => ['label' => $t['filter_all'], 'countKey' => 'all'],
    'top'       => ['label' => $t['filter_top'], 'countKey' => 'top'],
    'jacket'    => ['label' => $t['filter_jacket'], 'countKey' => 'jacket'],
    'bottom'    => ['label' => $t['filter_bottom'], 'countKey' => 'bottom'],
    'accessory' => ['label' => $t['filter_accessory'], 'countKey' => 'accessory'],
    'shoes'     => ['label' => $t['filter_shoes'], 'countKey' => 'shoes'],
];
?>
<nav class="dv-wardrobe-filters" aria-label="<?= htmlspecialchars($t['filter_categories']) ?>">
    <?php foreach ($filters as $category => $filter) { ?>
        <?php
        // "Tous" links to the page without a filter, the others add ?category=...
        $href = $basePath . $page;
        if ($category !== '') {
            $href .= '?category=' . urlencode($category);
        }
        ?>
        <a class="dv-category-chip" href="<?= htmlspecialchars($href) ?>" <?= $current === $category ? 'aria-current="page"' : '' ?>>
            <span class="label"><?= htmlspecialchars($filter['label']) ?></span>
            <?php if (isset($counts[$filter['countKey']])) { ?>
                <span class="count"><?= (int) $counts[$filter['countKey']] ?></span>
            <?php } ?>
        </a>
    <?php } ?>
</nav>
