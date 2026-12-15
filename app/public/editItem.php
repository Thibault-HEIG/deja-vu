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
$isOwner = $itemRepo->isOwnedBy($itemId, $currentUserId);

if (!$isOwner) {
    // L'action est interdite : code 403 + message d'erreur (pas de redirection)
    http_response_code(403);
    $errors[] = $t['err_item_forbidden'];
}

// ---------------------------------------------------------------------------
// 3. Valeurs du formulaire : celles envoyées, sinon celles du vêtement
// ---------------------------------------------------------------------------
$rawImg = $_FILES['photo'] ?? [];
$tmpFile = $_POST['tmp_file'] ?? $item->getImgUrl();
$category   = $_POST['category'] ?? $item->getCategory();
$season_id  = isset($_POST['season_id']) ? (int) $_POST['season_id'] : $item->getSeason()->getId();
$hue        = isset($_POST['hue']) ? (int) $_POST['hue'] : (int) $item->getColor()->getHue();
$saturation = isset($_POST['saturation']) ? (int) $_POST['saturation'] : (int) $item->getColor()->getSaturation();
$brightness = isset($_POST['brightness']) ? (int) $_POST['brightness'] : (int) $item->getColor()->getBrightness();
$rate       = isset($_POST['rate']) ? (int) $_POST['rate'] : $item->getRate();

// ---------------------------------------------------------------------------
// 4. POST : vérifier puis enregistrer
// ---------------------------------------------------------------------------
if ($isOwner && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_item'])) {
        if ($itemRepo->deleteById($itemId)) {
            header('Location: wardrobe.php');
            exit;
        } else {
            $errors[] = $t['err_item_delete'];
        }
    }

    if (isset($_POST['update_item'])) {
        $color = new Color($hue, $saturation, $brightness);
        $errors = getInputErrors($rawImg, $tmpFile, $category, $season_id, $color, $rate);

        if (empty($errors)) {
            $updatedItem = new Item($category, new Season($season_id), $color, $rate, $item->getImgUrl(), $itemId);

            if ($itemRepo->update($updatedItem)) {
                // Image unchanged : we can skip the move operation.
                $imageChanged = $tmpFile !== $item->getImgUrl();
                if (!$imageChanged) {
                    header('Location: wardrobe.php');
                    exit;
                }

                // Image changed : move the new image to the right folder
                $userToken = $userRepo->getById($currentUserId)->getSecretToken();
                if ($itemRepo->moveToActualImgPath(!empty($tmpFile) ? $tmpFile : $rawImg, $userToken, $itemId)) {
                    header('Location: wardrobe.php');
                    exit;
                }
                $errors[] = $t['error_image_move'];
            } else {
                $errors[] = $t['err_item_update'];
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['edit_item'], 'description' => $t['edit_item_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'wardrobe.php', 'backLabel' => $t['nav_cancel'], 'backIcon' => 'close']); ?>

    <!-- No Figma screen: same layout as 06 · Ajouter une pièce (see information/missing-in-figma.md) -->
    <main class="dv-container item-form-page">
        <div class="dv-page-heading">
            <h1><?= htmlspecialchars($t['edit_item']) ?></h1>
        </div>

        <!-- Affichage dynamique des erreurs (aussi le message 403 si le vêtement n'est pas à l'utilisateur) -->
        <?php if (!empty($errors)) { ?>
            <?php (new Message('error', $errors))->display(); ?>
        <?php } ?>

        <?php if ($isOwner) { ?>
            <form method="post" enctype="multipart/form-data" class="item-form">

                <?php render('photo-upload', ['tmpFile' => $tmpFile, 'required' => false]); ?>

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

                <?php render('season-select', ['seasons' => $seasons, 'selectedId' => $season_id, 'required' => true]); ?>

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
                    <!-- TODO: Figma's colour name + "Choisir cette couleur" confirm action are not wired yet. -->
                </div>

                <?php render('item-rating', ['value' => $rate]); ?>

                <div class="item-form-actions">
                    <!-- The name of the clicked button is sent with the form: the PHP above
                         checks $_POST['update_item'] or $_POST['delete_item']. -->
                    <button type="submit" name="update_item" class="dv-button primary md">
                        <?= renderIcon('check') ?>
                        <span><?= htmlspecialchars($t['btn_save']) ?></span>
                    </button>

                    <!-- formnovalidate: deleting must work even if a field is empty.
                         TODO: no confirmation dialog and no destructive button in Figma. -->
                    <button type="submit" name="delete_item" class="dv-button tertiary md item-delete" formnovalidate>
                        <?= renderIcon('trash') ?>
                        <span><?= htmlspecialchars($t['btn_delete']) ?></span>
                    </button>
                </div>
            </form>
        <?php } ?>
    </main>

    <?php render('bottom-navigation', ['active' => 'wardrobe']); ?>
    <?php render('footer'); ?>
    <?php if ($isOwner) { ?>
        <script src="js/colorPicker.js"></script>
        <script src="js/addItem.js"></script>
        <script src="js/itemRating.js"></script>
    <?php } ?>
</body>

</html>
