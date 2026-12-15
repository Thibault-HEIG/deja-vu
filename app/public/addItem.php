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

$season_id = isset($_POST['season_id']) ? (int) $_POST['season_id'] : 1; // Spring (default)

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
            <?php (new Message('error', $errors))->display(); ?>
        <?php } ?>

        <form method="post" enctype="multipart/form-data" class="item-form">

            <?php render('photo-upload', ['tmpFile' => $tmpFile]); ?>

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
            // Figma shows this group as "Optionnel", but getInputErrors() needs a season (1-4):
            // it stays required, with spring checked by default.
            render('season-select', ['seasons' => $seasons, 'selectedId' => $season_id, 'required' => true]);
            ?>

            <div class="dv-color-picker">
                <p class="title" id="color-title"><?= htmlspecialchars($t['color']) ?></p>
                <div class="swatch" id="apercu" role="img" aria-labelledby="color-title"></div>
                <div class="zone" id="zone">
                    <canvas id="carre" width="260" height="200"></canvas>
                    <div class="rond" id="rond"></div>
                </div>
                <input type="range" class="hue" id="h" name="hue" value="<?= htmlspecialchars($hue) ?>" aria-label="<?= htmlspecialchars($t['color_hue']) ?>">
                <input type="hidden" id="s" name="saturation" value="<?= htmlspecialchars($saturation) ?>">
                <input type="hidden" id="v" name="brightness" value="<?= htmlspecialchars($brightness) ?>">
                <!-- TODO: Figma's colour name + "Choisir cette couleur" confirm action (open/closed
                     states) are not wired yet: the picker is always open and saves on submit. -->
            </div>

            <?php render('item-rating', ['value' => $rate]); ?>

            <button type="submit" class="dv-button primary md">
                <?= renderIcon('plus') ?>
                <span><?= htmlspecialchars($t['btn_add']) ?></span>
            </button>
        </form>
    </main>

    <?php render('bottom-navigation', ['active' => 'wardrobe']); ?>
    <?php render('footer'); ?>
    <script src="js/colorPicker.js"></script>
    <script src="js/addItem.js"></script>
    <script src="js/itemRating.js"></script>
</body>

</html>
