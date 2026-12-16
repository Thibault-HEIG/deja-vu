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
// Same order as the Figma screen "10 · Administration"
$categories = [
    'top' => $t['filter_top'],
    'jacket' => $t['filter_jacket'],
    'bottom' => $t['filter_bottom'],
    'accessory' => $t['filter_accessory'],
    'shoes' => $t['filter_shoes'],
];

/**
 * Formats a number for display: no decimals, thousands separated
 * with the separator of the current language (e.g. "8 320" in French).
 */
function formatAdminNumber(float $number): string {
    global $t;
    return number_format(round($number), 0, '.', $t['admin_thousands_separator']);
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['admin_dashboard'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'account.php', 'backLabel' => $t['nav_my_account'], 'backIcon' => 'user']); ?>

    <main id="admin" class="dv-container">
        <div class="dv-page-heading">
            <h1><?= htmlspecialchars($t['admin_dashboard']) ?></h1>
        </div>

        <div class="admin-overview">
            <section class="dv-activity-overview" aria-label="<?= htmlspecialchars($t['admin_statistics']) ?>">
                <div class="dv-metric-group">
                    <div class="dv-metric-card featured">
                        <p class="label"><?= htmlspecialchars($t['admin_registered_users']) ?></p>
                        <p class="value"><?= htmlspecialchars(formatAdminNumber($userCount)) ?></p>
                    </div>
                    <div class="dv-metric-card featured">
                        <p class="label"><?= htmlspecialchars($t['admin_generated_outfits']) ?></p>
                        <p class="value"><?= htmlspecialchars(formatAdminNumber($outfitCount)) ?></p>
                    </div>
                </div>
                <div class="dv-metric-group">
                    <div class="dv-metric-card supporting">
                        <p class="label"><?= htmlspecialchars($t['admin_added_items']) ?></p>
                        <p class="value"><?= htmlspecialchars(formatAdminNumber($itemCount)) ?></p>
                    </div>
                    <div class="dv-metric-card supporting">
                        <p class="label"><?= htmlspecialchars($t['admin_items_per_account']) ?></p>
                        <p class="value"><?= htmlspecialchars(formatAdminNumber($averageItemsPerUser)) ?></p>
                    </div>
                </div>
            </section>

            <section class="dv-inventory-distribution" aria-labelledby="admin-distribution-title">
                <h2 id="admin-distribution-title"><?= htmlspecialchars($t['admin_category_distribution']) ?></h2>
                <?php foreach ($categories as $category => $label) {
                    $count = (int) ($categoryCounts[$category] ?? 0);
                    $percentage = $itemCount > 0 ? (int) round($count / $itemCount * 100) : 0;
                    $shareText = sprintf($t['admin_share'], $percentage);
                    ?>
                    <div class="dv-distribution-bar">
                        <p>
                            <span class="label"><?= htmlspecialchars($label) ?></span>
                            <span class="share"><?= htmlspecialchars($shareText) ?></span>
                        </p>
                        <meter min="0" max="100" value="<?= $percentage ?>" aria-label="<?= htmlspecialchars($label) ?>"><?= htmlspecialchars($shareText) ?></meter>
                    </div>
                <?php } ?>
            </section>
        </div>
    </main>

    <?php render('footer'); ?>
</body>

</html>
