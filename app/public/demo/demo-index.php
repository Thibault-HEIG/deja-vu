<?php
require_once __DIR__ . '/../../src/renderer.php';
require_once __DIR__ . '/../../src/constants.php';
require_once __DIR__ . '/../../src/databaseSecurity.php';
require_once __DIR__ . '/../../src/i18n/translationsLoader.php';
require_once __DIR__ . '/../../src/utilsFunctions.php';

$userRepo = new UserRepository();
$outfitRepo = new OutfitRepository();
$itemRepo = new ItemRepository();

$t = setAndGetTranslations();

// Demo page: no login, the shared demo user is used (and kept in the session).
$user = setAndGetDemoUser();
$name = $user->getName();

$latestOutfit = $outfitRepo->getLatestByUserId($user->getId());
$errors = [];

// Remove once the demo has the items.
$canComposeOutfit = $itemRepo->hasRequiredOutfitCategories($user->getId());

// Reroll
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($latestOutfit)) {
        $errors[] = $t['err_no_params_defined'];
    } else {
        $seedItemId = $latestOutfit->getSeedItemId();
        $seedItem = isset($seedItemId) ? $itemRepo->getById($seedItemId) : null;
        $seasonId = $latestOutfit->getSeasonWishId();
        $seasonHarmony = $latestOutfit->getSeasonHarmony();
        $colorHarmony = $latestOutfit->getColorHarmony();

        $errors = getOutfitGenErrors($seedItemId, $seasonId, $colorHarmony, $seasonHarmony);

        if (empty($errors)) {
            $outfitGenerator = new OutfitGenerator(
                $user->getId(),
                $colorHarmony,
                $seasonHarmony,
                $seedItem,
                $seasonId
            );
            try {
                $outfit = $outfitGenerator->generateOutfit();
                $outfitRepo->insert($outfit);
                header('Location: demo-index.php');
                exit;
            } catch (RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['index_title'], 'description' => $t['site_description'], 'basePath' => '../']); ?>

<body>
    <?php render('top-menu', [
        'backHref' => 'demo-wardrobe.php',
        'backLabel' => $t['nav_wardrobe'],
        'backIcon' => 'hanger',
        'logoHref' => 'demo-index.php',
        'basePath' => '../',
    ]); ?>

    <main class="dv-container" id="index">
        <?php render('demo-banner'); ?>

        <?php if (isset($latestOutfit)) { ?>
            <!-- 08 · Votre tenue -->
            <div class="dv-page-heading">
                <h1><?= htmlspecialchars($t['index_title']) ?></h1>
            </div>

            <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
                <?php (new Message('error', $errors))->display(); ?>
            <?php } ?>

            <div class="outfit">
                <?php render('weather-summary'); ?>
                <?php render('outfit-preview', [
                    'top' => $latestOutfit->getTop(),
                    'jacket' => $latestOutfit->getJacket(),
                    'bottom' => $latestOutfit->getBottom(),
                    'accessory' => $latestOutfit->getAccessory(),
                    'shoes' => $latestOutfit->getShoes(),
                    'basePath' => '../',
                ]); ?>
            </div>

            <div class="actions">
                <form action="demo-index.php" method="POST">
                    <button type="submit" class="dv-button primary">
                        <?= renderIcon('reload') ?>
                        <span><?= htmlspecialchars($t['btn_new_outfit']) ?></span>
                    </button>
                </form>
                <a class="dv-button tertiary" href="../generateOutfit.php">
                    <?= renderIcon('params') ?>
                    <span><?= htmlspecialchars($t['btn_change_params']) ?></span>
                </a>
            </div>
        <?php } else { ?>
            <!-- 04 · Accueil vide -->
            <h1 class="greeting"><?= htmlspecialchars($t['hello'] . ' ' . $name) ?></h1>

            <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
                <?php (new Message('error', $errors))->display(); ?>
            <?php } ?>

            <div class="outfit">
                <?php render('weather-summary'); ?>
                <?php // Remove if/else once the demo has the items. ?>
                <?php if (!$canComposeOutfit) {?>
                    <?php render('wardrobe-empty', ['basePath' => '../']); ?>
                <?php } else { ?>
                    <?php // Figma "04 · Accueil · Aucune tenue" (110:2459): items but no outfit yet. ?>
                    <?php render('wardrobe-empty', [
                        'title' => $t['first_outfit_title'],
                        'text' => $t['first_outfit_text'],
                        'buttonLabel' => $t['first_outfit_button'],
                        'buttonIcon' => 'outfits',
                        'href' => '../generateOutfit.php',
                    ]); ?>
                <?php } ?>
            </div>
        <?php } ?>
    </main>

    <?php render('footer'); ?>
</body>

</html>
