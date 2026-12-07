<?php
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

verifyAdmin();
$t = setAndGetTranslations();

$userCount = (new UserRepository())->getTotalCount();
$outfitCount = (new OutfitRepository())->getTotalCount();
$itemRepo = new ItemRepository();
$itemCount = $itemRepo->getTotalCount();
$averageItemsPerUser = $userCount > 0 ? $itemCount / $userCount : 0; // Avoid division by zero

$categoryCounts = $itemRepo->getCountByCategory();
$categories = [
    'top' => $t['filter_top'],
    'jacket' => $t['filter_jacket'],
    'bottom' => $t['filter_bottom'],
    'accessory' => $t['filter_accessory'],
    'shoes' => $t['filter_shoes'],
];
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['admin_dashboard'], 'description' => $t['site_description']]); ?>

<body>
    <header>
        <a href="account.php">
            <img src="img/icons/profile.svg" alt="">
            <span><?= htmlspecialchars($t['account_title']) ?></span>
        </a>
        <a href="index.php" aria-label="Déjà-vu">
            <img src="img/logo_light.svg" id="logo" alt="Déjà-vu">
        </a>
    </header>

    <main>
        <h1><?= htmlspecialchars($t['admin_dashboard']) ?></h1>

        <section aria-label="<?= htmlspecialchars($t['admin_statistics']) ?>">
            <article>
                <h2><?= htmlspecialchars($t['admin_registered_users']) ?></h2>
                <p><?= htmlspecialchars($userCount) ?></p>
            </article>
            <article>
                <h2><?= htmlspecialchars($t['admin_generated_outfits']) ?></h2>
                <p><?= htmlspecialchars($outfitCount) ?></p>
            </article>
            <div>
                <h2><?= htmlspecialchars($t['admin_added_items']) ?></h2>
                <p><?= htmlspecialchars($itemCount) ?></p>
            </div>
            <div>
                <h2><?= htmlspecialchars($t['admin_items_per_account']) ?></h2>
                <p><?= htmlspecialchars($averageItemsPerUser) ?></p>
            </div>
        </section>

        <section aria-labelledby="category-distribution">
            <h2 id="category-distribution"><?= htmlspecialchars($t['admin_category_distribution']) ?></h2>
            <?php foreach ($categories as $category => $label) {
                $count = (int) ($categoryCounts[$category] ?? 0);
                $percentage = $itemCount > 0 ? $count / $itemCount * 100 : 0;
                ?>
                <div>
                    <span><?= htmlspecialchars($label) ?></span>
                    <span><?= htmlspecialchars($percentage) ?> %</span>
                    <progress value="<?= htmlspecialchars($percentage) ?>" max="100">
                        <?= htmlspecialchars($percentage) ?> %
                    </progress>
                </div>
            <?php } ?>
        </section>
    </main>
</body>
</html>
