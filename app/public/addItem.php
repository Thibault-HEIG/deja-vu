<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/autoLoader.php';

$user = Auth::verifyUser();
$t = Translator::setAndGetTranslations();

$seasonRepo = new SeasonRepository();
$itemRepo  = new ItemRepository();
$imageStorage = new ImageStorage();

$seasons = $seasonRepo->getAll();
$errors   = [];

$category = $_POST['category'] ?? '';

$season_id = isset($_POST['season_id']) ? (int) $_POST['season_id'] : ALL_SEASON_IDS['spring']; // default value

$hue = isset($_POST['hue']) ? (int) $_POST['hue'] : 0;
$saturation = isset($_POST['saturation']) ? (int) $_POST['saturation'] : 0;
$brightness = isset($_POST['brightness']) ? (int) $_POST['brightness'] : 0;

$rate = isset($_POST['rate']) ? (int) $_POST['rate'] : 3; // default value

// Photo without its background: js/addItem.js replaced the original (or kept it if that failed)
$uploadedPhoto = $_FILES['photo'] ?? ['error' => UPLOAD_ERR_NO_FILE];

// ---------------------------------------------------------------------------
// POST handler — resolve image path, validate, persist
// ---------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $errors = InputValidator::getInputErrors($uploadedPhoto, true, $category, $season_id, $hue, $saturation, $brightness, $rate);

    if (empty($errors)) {
        $season = new Season($season_id);
        $color = new Color($hue, $saturation, $brightness);

        // The file name contains the id of the item: insert it first, then store its photo
        try {
            $itemId = $itemRepo->insert(new Item($category, $season, $color, $rate, ''), $user->getId());
        } catch (Exception $exception) {
            error_log($exception);
            $errors[] = 'err_item_save';
        }
    }

    // Move the photo to the actual path
    if (empty($errors) && isset($itemId)) {
        try {
            $imgUrl = $imageStorage->save($uploadedPhoto, $user->getSecretToken(), $itemId);
            $itemRepo->update(new Item($category, $season, $color, $rate, $imgUrl, $itemId));
            header('Location: wardrobe.php');
            exit;
        } catch (Exception $exception) {
            error_log($exception);
            header('Location: editItem.php?id=' . $itemId); // Go directly re-upload the photo
            exit;
        }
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
            <?php (new Message('error', $errors, 'form_has_errors'))->display(); ?>
        <?php } ?>

        <form method="post" enctype="multipart/form-data" class="item-form">

            <?php render('photo-upload'); ?>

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
            render('season-select', ['seasons' => $seasons, 'selectedId' => $season_id, 'required' => true, 'allSeasons' => true]);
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
