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
$errors  = [];

// ---------------------------------------------------------------------------
// 1. Récupère le vêtement à modifier (id dans l'URL : editItem.php?id=12)
// ---------------------------------------------------------------------------
$itemId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$item = $itemRepo->getById($itemId);

// Le vêtement n'existe pas : retour à la garde-robe
if ($item === null) {
    header('Location: wardrobe.php');
    exit;
}

// ---------------------------------------------------------------------------
// 2. Autorisation : le vêtement doit appartenir à l'utilisateur connecté
// ---------------------------------------------------------------------------
$isOwner = $itemRepo->isOwnedBy($itemId, $user->getId());

if (!$isOwner) {
    header('Location: wardrobe.php');
    exit;
}

// ---------------------------------------------------------------------------
// 3. Valeurs du formulaire : celles envoyées, sinon celles du vêtement
// ---------------------------------------------------------------------------
// Photo without its background: js/addItem.js replaced the original (or kept it if that failed)
$uploadedPhoto = $_FILES['photo'] ?? ['error' => UPLOAD_ERR_NO_FILE];
$photoIsRequired = $item->getImgUrl() === '';
$category   = $_POST['category'] ?? $item->getCategory();
$season_id  = isset($_POST['season_id']) ? (int) $_POST['season_id'] : $item->getSeason()->getId();
$hue        = isset($_POST['hue']) ? (int) $_POST['hue'] : (int) $item->getColor()->getHue();
$saturation = isset($_POST['saturation']) ? (int) $_POST['saturation'] : (int) $item->getColor()->getSaturation();
$brightness = isset($_POST['brightness']) ? (int) $_POST['brightness'] : (int) $item->getColor()->getBrightness();
$rate       = isset($_POST['rate']) ? (int) $_POST['rate'] : $item->getRate();

// ---------------------------------------------------------------------------
// 4. POST : vérifier puis enregistrer
// ---------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_item'])) {
        try {
            $itemRepo->deleteById($itemId);
            header('Location: wardrobe.php');
            exit;
        } catch (Exception $exception) {
            error_log($exception);
            $errors[] = 'err_item_delete';
        }
    }

    if (isset($_POST['update_item'])) {
        $errors = InputValidator::getInputErrors($uploadedPhoto, $photoIsRequired, $category, $season_id, $hue, $saturation, $brightness, $rate);

        if (empty($errors)) {
            $season = new Season($season_id);
            $color = new Color($hue, $saturation, $brightness);
            $imgUrl = $item->getImgUrl();

            try {
                // Without a new photo, the item keeps its current one
                if ($uploadedPhoto['error'] !== UPLOAD_ERR_NO_FILE) {
                    $imgUrl = $imageStorage->save($uploadedPhoto, $user->getSecretToken(), $itemId);
                }
                $itemRepo->update(new Item($category, $season, $color, $rate, $imgUrl, $itemId));
                header('Location: wardrobe.php');
                exit;
            } catch (Exception $exception) {
                error_log($exception);
                $errors[] = 'err_item_save';
            }
        }
    }
} elseif ($photoIsRequired) {
    // addItem.php saved the item but could not store its photo
    $errors[] = 'err_item_no_photo';
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['edit_item'], 'description' => $t['edit_item_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'wardrobe.php', 'backLabel' => $t['nav_cancel'], 'backIcon' => 'close']); ?>

    <!-- Figma 06 · Modifier un vêtement (110:2970), same layout as 06 · Ajouter une pièce -->
    <main class="dv-container item-form-page">
        <div class="dv-page-heading">
            <h1><?= htmlspecialchars($t['edit_item']) ?></h1>
        </div>

        <!-- Affichage dynamique des erreurs -->
        <?php if (!empty($errors)) { ?>
            <?php (new Message('error', $errors, 'form_has_errors'))->display(); ?>
        <?php } ?>

        <form method="post" enctype="multipart/form-data" class="item-form" id="item-form">

            <?php render('photo-upload', ['photoUrl' => $item->getImgUrl()]); ?>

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

            <?php render('season-select', ['seasons' => $seasons, 'selectedId' => $season_id, 'required' => true, 'allSeasons' => true]); ?>

            <?php render('item-rating', ['value' => $rate]); ?>

            <div class="item-form-actions">
                <button type="submit" name="update_item" class="dv-button primary md">
                    <?= renderIcon('check') ?>
                    <span><?= htmlspecialchars($t['btn_save']) ?></span>
                </button>
                <button type="submit" name="delete_item" class="dv-button tertiary destructive md" formnovalidate data-dialog="delete-item-dialog">
                    <?= renderIcon('trash') ?>
                    <span><?= htmlspecialchars($t['btn_delete']) ?></span>
                </button>
            </div>
        </form>
    </main>

    <?php render('confirm-dialog', [
        'id' => 'delete-item-dialog',
        'title' => $t['delete_item_title'],
        'text' => $t['delete_item_text'],
        'confirmLabel' => $t['btn_delete'],
        'confirmName' => 'delete_item',
        'destructive' => true,
        'formId' => 'item-form',
        'imageUrl' => $item->getImgUrl(),
    ]); ?>

    <?php render('hint-dialog'); ?>

    <?php render('bottom-navigation', ['active' => 'wardrobe']); ?>
    <?php render('footer'); ?>
    <script src="js/colorPicker.js"></script>
    <script src="js/addItem.js"></script>
    <script src="js/itemRating.js"></script>
    <script src="js/hint.js"></script>
    <script src="js/confirmDialog.js"></script>
</body>

</html>
