<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/databaseSecurity.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

$currentUserId = verifyLogin();
$t = setAndGetTranslations();

$seasonRepo = new SeasonRepository();
$itemRepo  = new ItemRepository();
$userRepo  = new UserRepository();

$seasons = $seasonRepo->getAll();
$errors   = [];

$category = $_POST['category'] ?? '';

// "all" = the "Toutes saisons" button: saved as spring (1), but kept as "all" so the
// button stays pressed if the form comes back with an error.
$seasonChoice = $_POST['season_id'] ?? 1; // Spring (default)
$seasonChoice = $seasonChoice === 'all' ? 'all' : (int) $seasonChoice;
$season_id = $seasonChoice === 'all' ? 1 : $seasonChoice;

$hue = isset($_POST['hue']) ? (int) $_POST['hue'] : 0;
$saturation = isset($_POST['saturation']) ? (int) $_POST['saturation'] : 0;
$brightness = isset($_POST['brightness']) ? (int) $_POST['brightness'] : 0;

$rate = isset($_POST['rate']) ? (int) $_POST['rate'] : 3; // default value

$rawImg = $_FILES['photo'] ?? [];
$tmpFile = $_POST['tmp_file'] ?? '';

// ---------------------------------------------------------------------------
// POST handler — resolve image path, validate, persist
// ---------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $color = new Color($hue, $saturation, $brightness);

    $errors = getInputErrors($rawImg, $tmpFile, $category, $season_id, $color, $rate);

    if (empty($errors)) {
        $itemToBeAdded = new Item($category, new Season($season_id), $color, $rate, '');
        $itemId = $itemRepo->insert($itemToBeAdded, $currentUserId);
        $userToken = $userRepo->getById($currentUserId)->getSecretToken();
        if ($itemRepo->moveToActualImgPath(!empty($tmpFile) ? $tmpFile : $rawImg, $userToken, $itemId)) {
            header('Location: wardrobe.php');
            exit;
        }
        $errors[] = $t['error_image_move'];
    }
}

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['add_item'], 'description' => $t['add_item_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'wardrobe.php', 'backLabel' => $t['nav_cancel'], 'backIcon' => 'close']); ?>

    <main class="dv-container item-form-page">
        <div class="dv-page-heading">
            <h1><?= htmlspecialchars($t['add_item']) ?></h1>
        </div>

        <!-- Affichage dynamique des erreurs -->
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php (new Message('error', $errors, $t['form_has_errors']))->display(); ?>
        <?php } ?>

        <form method="post" enctype="multipart/form-data" class="item-form">

            <?php render('photo-upload', ['tmpFile' => $tmpFile]); ?>

            <?php render('color-picker', ['hue' => $hue, 'saturation' => $saturation, 'brightness' => $brightness]); ?>

            <div class="dv-category-select">
                <label for="category"><?= htmlspecialchars($t['category_select_label']) ?></label>
                <div class="control">
                    <select id="category" name="category" required>
                        <option value=""><?= htmlspecialchars($t['category_select_placeholder']) ?></option>
                        <?php foreach ($t['categories'] as $value => $label) { ?>
                            <option value="<?= htmlspecialchars($value) ?>" <?= $category === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                        <?php } ?>
                    </select>
                    <?= renderIcon('chevron-down', ['class' => 'chevron']) ?>
                </div>
            </div>

            <?php
            render('season-select', ['seasons' => $seasons, 'selectedId' => $seasonChoice, 'required' => true, 'allSeasons' => true]);
            ?>

            <?php render('item-rating', ['value' => $rate]); ?>

            <button type="submit" class="dv-button primary md">
                <?= renderIcon('plus') ?>
                <span><?= htmlspecialchars($t['btn_add']) ?></span>
            </button>
        </form>
    </main>

    <?php render('hint-dialog'); ?>

    <?php render('bottom-navigation', ['active' => 'wardrobe']); ?>
    <?php render('footer'); ?>
    <script src="js/colorPicker.js"></script>
    <script src="js/addItem.js"></script>
    <script src="js/itemRating.js"></script>
    <script src="js/hint.js"></script>
</body>

</html>
