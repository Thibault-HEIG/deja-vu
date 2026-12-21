<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/databaseSecurity.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

$seasonRepo = new SeasonRepository();
$itemRepo = new ItemRepository();
$outfitRepo = new OutfitRepository();
$userRepo = new UserRepository();

$seasons = $seasonRepo->getAll();

$currentUserId = verifyLogin(allowDemo: true);
$isDemo = isDemoSession();
$t = setAndGetTranslations();
$user = $userRepo->getById($currentUserId);

$latestOutfit = $outfitRepo->getLatestByUserId($user->getId());
$errors = [];

$allItems = $itemRepo->getAllByUserIdAndCategory($user->getId());

// -------------------------
// Default values
// -------------------------
$seedItemId = isset($_POST['seed_item_id']) && $_POST['seed_item_id'] !== '' ? (int) $_POST['seed_item_id'] : null;
$seedItem = null;
$seasonHarmony = isset($_POST['harmony']) ? (float) $_POST['harmony'] : ($latestOutfit?->getSeasonHarmony() ?? 0.5);
$colorHarmony = (float) 1.0 - $seasonHarmony;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $seasonId = isset($_POST['season_id']) ? (int) $_POST['season_id'] : null;
} else {
    $seasonId = $latestOutfit?->getSeasonWishId();
}

// -----------------------------------------------
// Gestion de la soumission du formulaire
// -----------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $seedItem = isset($seedItemId) ? $itemRepo->getById($seedItemId) : null;
    $seasonWish = isset($seasonId) ? $seasonRepo->getById($seasonId)->getAvgTemperature() : null;

    $errors = getOutfitGenErrors($seedItemId, $seasonId, $colorHarmony, $seasonHarmony);

    if (empty($errors)) {
        try {
            $outfitGenerator = new OutfitGenerator(
                $user->getId(),
                $colorHarmony,
                $seasonHarmony,
                $seedItem,
                $seasonId
            );
            $outfit = $outfitGenerator->generateOutfit();
            $outfitRepo->insert($outfit);
            header('Location: index.php');
            exit;
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['generate_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'index.php']); ?>

    <main class="dv-container" id="generate-outfit">
        <div class="dv-page-heading">
            <h1><?= htmlspecialchars($t['generate_title']) ?></h1>
        </div>

        <!-- Affichage dynamique des erreurs -->
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php (new Message('error', $errors))->display(); ?>
        <?php } ?>

        <form action="./generateOutfit.php" method="POST">
            <div class="fields">
                <!-- Starting piece (optional): opens the wardrobe picker below (js/generateOutfit.js) -->
                <input type="hidden" id="seed-item-id" name="seed_item_id" value="<?= isset($seedItem) ? (int) $seedItem->getId() : '' ?>">
                <button type="button" class="dv-starting-piece" id="seed-trigger"
                    aria-haspopup="dialog" aria-controls="seed-picker"
                    data-label-empty="<?= htmlspecialchars($t['select']) ?>"
                    data-label-selected="<?= htmlspecialchars($t['change_item']) ?>">
                    <span class="thumbnail">
                        <span class="placeholder" <?= isset($seedItem) ? 'hidden' : '' ?>><?= renderIcon('hanger') ?></span>
                        <?php if (isset($seedItem)) { ?>
                            <img src="<?= htmlspecialchars($seedItem->getImgUrl()) ?>" alt="">
                        <?php } ?>
                    </span>
                    <span class="details">
                        <span class="title"><?= htmlspecialchars($t['seed_item']) ?></span>
                        <span class="caption"><?= htmlspecialchars($t['optional']) ?></span>
                    </span>
                    <span class="action"><?= htmlspecialchars(isset($seedItem) ? $t['change_item'] : $t['select']) ?></span>
                </button>

                <div class="season">
                    <?php render('season-select', ['seasons' => $seasons, 'selectedId' => $seasonId, 'optional' => true]); ?>
                </div>

                <div class="dv-harmony-range">
                    <?php // A <button> cannot go inside a <label>: both sit in .heading instead. 
                    ?>
                    <div class="heading">
                        <label for="harmony" class="label"><?= htmlspecialchars($t['harmony']) ?></label>
                        <?php render('hint', ['title' => $t['harmony'], 'text' => $t['hint_harmony']]); ?>
                    </div>
                    <div class="endpoints" id="harmony-endpoints">
                        <span><?= htmlspecialchars($t['harmony_color']) ?></span>
                        <span><?= htmlspecialchars($t['harmony_season']) ?></span>
                    </div>
                    <input type="range" id="harmony" name="harmony" min="0" max="1" step="0.01"
                        value="<?= htmlspecialchars($seasonHarmony) ?>" aria-describedby="harmony-endpoints">
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="dv-button primary">
                    <?= renderIcon('outfits') ?>
                    <span><?= htmlspecialchars($t['btn_compose_outfit']) ?></span>
                </button>
            </div>
        </form>
    </main>

    <!-- Starting-piece picker (Figma piece-picker 110:3356): a native <dialog>.
         js/generateOutfit.js opens it, marks the tapped tile and writes the chosen id
         into #seed-item-id only when "Choisir" is pressed. -->
    <dialog class="dv-piece-picker" id="seed-picker" aria-labelledby="seed-picker-title">
        <div class="content">
            <header>
                <h2 id="seed-picker-title"><?= htmlspecialchars($t['seed_picker_title']) ?></h2>
                <button type="button" class="dv-icon-button" id="seed-picker-close">
                    <?= renderIcon('close', ['aria-label' => $t['seed_picker_close']]) ?>
                </button>
            </header>

            <?php if (empty($allItems)) { ?>
                <p class="empty"><?= htmlspecialchars($t['seed_picker_empty']) ?></p>
            <?php } else { ?>
                <div class="grid">
                    <?php foreach ($allItems as $item) { ?>
                        <button type="button" class="piece" data-id="<?= (int) $item->getId() ?>"
                            aria-pressed="<?= isset($seedItem) && $seedItem->getId() === $item->getId() ? 'true' : 'false' ?>">
                            <img src="<?= htmlspecialchars($item->getImgUrl()) ?>"
                                alt="<?= htmlspecialchars($t['categories'][$item->getCategory()]) ?>" loading="lazy">
                        </button>
                    <?php } ?>
                </div>
            <?php } ?>

            <!-- "Aucun" while no tile is marked (applies "no starting piece"), "Choisir" otherwise -->
            <button type="button" class="dv-button primary" id="seed-picker-confirm"
                data-label-none="<?= htmlspecialchars($t['none']) ?>"
                data-label-select="<?= htmlspecialchars($t['select']) ?>">
                <?= htmlspecialchars(isset($seedItem) ? $t['select'] : $t['none']) ?>
            </button>
        </div>
    </dialog>

    <?php render('hint-dialog'); ?>

    <?php render('bottom-navigation', ['active' => 'outfits', 'isDemo' => $isDemo]); ?>
    <?php render('footer'); ?>
    <script src="js/generateOutfit.js"></script>
    <script src="js/hint.js"></script>
</body>

</html>
