<?php
require_once __DIR__ . '/../../src/renderer.php';
require_once __DIR__ . '/../../src/i18n/translationsLoader.php';
require_once __DIR__ . '/../../src/utilsFunctions.php';

$itemRepo = new ItemRepository();

$t = setAndGetTranslations();

$user = setAndGetDemoUser();
$currentUserId = $user->getId();

$category = $_GET['category'] ?? '';

// Same logic as wardrobe.php: fetch every item once, count them per category
// and keep only the items of the selected category.
$allItems = $itemRepo->getAllByUserIdAndCategory($currentUserId);
$clothesCount = count($allItems);

$categoryCounts = ['all' => $clothesCount];
foreach ($t['categories'] as $categoryKey => $categoryLabel) {
    $categoryCounts[$categoryKey] = 0;
}

$items = [];
foreach ($allItems as $item) {
    if (isset($categoryCounts[$item->getCategory()])) {
        $categoryCounts[$item->getCategory()]++;
    }
    if ($category === '' || $item->getCategory() === $category) {
        $items[] = $item;
    }
}

if ($clothesCount === 1) {
    $countLabel = sprintf($t['wardrobe_count_one'], $clothesCount);
} else {
    $countLabel = sprintf($t['wardrobe_count_many'], $clothesCount);
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['my_wardrobe'], 'description' => $t['site_description'], 'basePath' => '../']); ?>

<body>
    <?php render('top-menu', [
        'backHref' => '../register.php',
        'backLabel' => $t['register_link'],
        'backIcon' => 'user',
        'logoHref' => 'demo-index.php',
        'basePath' => '../',
    ]); ?>

    <main class="dv-container wardrobe-page">
        <div class="dv-page-heading">
            <h1><?= htmlspecialchars($t['my_wardrobe']) ?></h1>
            <p><?= htmlspecialchars($countLabel) ?></p>
        </div>

        <div class="wardrobe-content">
            <?php render('wardrobe-filters', [
                'current' => $category,
                'counts' => $categoryCounts,
                'page' => 'demo-wardrobe.php', // same folder: keep the default basePath './'
            ]); ?>

            <!-- Demo: the shared demo wardrobe is read-only (no add tile, tiles are not links) -->
            <div class="wardrobe-gallery">
                <?php foreach ($items as $item) { ?>
                    <?php render('garment-tile', [
                        'imgUrl' => $item->getImgUrl(),
                        'alt' => $t['categories'][$item->getCategory()] ?? $t['garment_tile_alt'],
                        'rate' => $item->getRate(),
                        'basePath' => '../',
                    ]); ?>
                <?php } ?>
            </div>
        </div>
    </main>

    <?php render('bottom-navigation', ['active' => 'wardrobe', 'basePath' => '../']); ?>
    <?php render('footer'); ?>
</body>

</html>
