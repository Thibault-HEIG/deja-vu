<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';
require_once __DIR__ . '/../src/utilsFunctions.php';

$itemRepo = new ItemRepository();

$currentUserId = verifyLogin(allowDemo: true);
$isDemo = isDemoSession();
$t = setAndGetTranslations();

$category = $_GET['category'] ?? '';

// ---------------------------------------------------------------------------
// Fetch every item of the user once, then count them per category (filter
// chips) and keep only the items of the selected category (gallery).
// ---------------------------------------------------------------------------
$allItems = $itemRepo->getAllByUserIdAndCategory($currentUserId);
$clothesCount = count($allItems);

// Fill table with keys
$categoryCounts = ['all' => $clothesCount];
foreach ($t['categories'] as $categoryKey => $categoryLabel) {
    $categoryCounts[$categoryKey] = 0;
}

// Displayed filtered items
$items = [];
foreach ($allItems as $item) {
    $categoryCounts[$item->getCategory()]++;
    
    if ($category === '' || $item->getCategory() === $category) {
        $items[] = $item;
    }
}

// Singular / Plural
if ($clothesCount === 1) {
    $countLabel = sprintf($t['wardrobe_count_one'], $clothesCount);
} else {
    $countLabel = sprintf($t['wardrobe_count_many'], $clothesCount);
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['my_wardrobe'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu'); ?>

    <main class="dv-container wardrobe-page">
        <?php if ($isDemo) {
            render('demo-banner');
        } ?>

        <div class="dv-page-heading">
            <h1><?= htmlspecialchars($t['my_wardrobe']) ?></h1>
            <p><?= htmlspecialchars($countLabel) ?></p>
        </div>

        <?php if ($clothesCount === 0) { ?>
            <!-- No item at all: empty card instead of filters + gallery (no Figma for this state) -->
            <?php render('wardrobe-empty'); ?>
        <?php } else { ?>
            <div class="wardrobe-content">
                <?php render('wardrobe-filters', ['current' => $category, 'counts' => $categoryCounts]); ?>

                <?php // Demo: the shared wardrobe is read-only (no add tile, tiles are not links). 
                ?>
                <div class="wardrobe-gallery">
                    <?php if (!$isDemo) { ?>
                        <a class="dv-wardrobe-add-tile" href="addItem.php">
                            <?= renderIcon('plus', ['class' => 'icon']) ?>
                            <span><?= htmlspecialchars($t['add_item']) ?></span>
                        </a>
                    <?php } ?>
                    <?php foreach ($items as $item) { ?>
                        <?php render('garment-tile', [
                            'imgUrl' => $item->getImgUrl(),
                            'alt' => $t['categories'][$item->getCategory()] ?? $t['garment_tile_alt'],
                            'href' => $isDemo ? null : 'editItem.php?id=' . (int) $item->getId(),
                            'rate' => $item->getRate(),
                        ]); ?>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </main>

    <?php render('bottom-navigation', ['active' => 'wardrobe', 'isDemo' => $isDemo]); ?>
    <?php render('footer'); ?>
</body>

</html>
