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
    <link rel="stylesheet" href="css/colorPicker.css">
    <header id="addItem-header">
        <a href="wardrobe.php">
            <span><?= htmlspecialchars($t['back']) ?></span>
        </a>
        <div>
            <a href="?id=<?= $itemId ?>&lang=fr">FR</a> | <a href="?id=<?= $itemId ?>&lang=en">EN</a> | <a href="?id=<?= $itemId ?>&lang=de">DE</a>
        </div>
    </header>
    <section id="hero">
        <h1><?= htmlspecialchars($t['edit_item']) ?></h1>

        <!-- Affichage dynamique des erreurs -->
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php (new Message('error', $errors))->display(); ?>
        <?php } ?>
    </section>

    <?php if ($isOwner): ?>
        <form method="post">
            <button type="submit" name="delete_item"><?= htmlspecialchars($t['btn_delete']) ?></button>
        </form>

        <form method="post" enctype="multipart/form-data" name="update_item">

            <div class="photo-upload">
                <label for="photo"><?= htmlspecialchars($t['edit']) . " " . htmlspecialchars($t['photo']) ?></label> <!-- TODO: make translations robust (different words order in German) -->
                <input type="file" id="photo" name="photo" accept="image/*">
                <!-- Filled by addItem.js once the API returns the processed PNG path -->
                <input type="hidden" id="tmp_file" name="tmp_file" value="<?= htmlspecialchars($tmpFile) ?>">

                <!-- Preview + status shown after file selection -->
                <p id="photo-status" data-state="<?= (!empty($tmpFile)) ? 'done' : 'idle' ?>"
                    data-error="<?= htmlspecialchars($t['remove_background_error']) ?>"
                    data-done="<?= htmlspecialchars($t['bg_removed']) ?>"
                    data-loading="<?= htmlspecialchars($t['removing_background']) ?>"><?= ($tmpFile !== $item->getImgUrl()) ? htmlspecialchars($t['bg_removed']) : '' ?></p>
                <img id="photo-preview" src="<?= htmlspecialchars($tmpFile) ?>" alt="<?= htmlspecialchars($t['preview']) ?>">
            </div>

            <div class="category-select">
                <label for="category"><?= htmlspecialchars($t['type']) ?></label>
                <select id="category" name="category" required>
                    <option value=""><?= htmlspecialchars($t['choose']) ?></option>
                    <?php foreach ($t['categories'] as $value => $label): ?>
                        <option value="<?= htmlspecialchars($value) ?>" <?= $category === $value ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="season-select">
                <legend><?= htmlspecialchars($t['season']) ?></legend>
                <?php foreach ($seasons as $season): ?>
                    <input type="radio" name="season_id" value="<?= $season->getId() ?>" required <?= $season_id === $season->getId() ? "checked" : "" ?>>
                    <label for="season_id"><?= htmlspecialchars($t['season_' . $season->getId()]) ?></label>
                <?php endforeach; ?>
            </div>

            <div class="color-select">
                <label><?= htmlspecialchars($t['color']) ?></label>
                <div class="hsv-picker">
                    <div class="zone" id="zone">
                        <canvas id="carre" width="260" height="200"></canvas>
                        <div class="rond" id="rond"></div>
                    </div>

                    <input type="range" id="h" name="hue" value="<?= htmlspecialchars($hue) ?>">
                    <input type="hidden" id="s" name="saturation" value="<?= htmlspecialchars($saturation) ?>">
                    <input type="hidden" id="v" name="brightness" value="<?= htmlspecialchars($brightness) ?>">

                    <div class="apercu" id="apercu">
                    </div>
                </div>
            </div>

            <div class="rate-select">
                <label><?= htmlspecialchars($t['rating']) ?></label>
                <p class="tip"><?= htmlspecialchars($t['rating_tip']) ?></p>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <input type="radio" name="rate" value="<?= $i ?>" required <?= $rate === $i ? "checked" : "" ?>><span><?= $i ?>★</span>
                <?php endfor; ?>
            </div>

            <button type="submit"><?= htmlspecialchars($t['btn_save']) ?></button>
        </form>
    <?php endif; ?>
    <?php render('footer'); ?>
    <script src="js/colorPicker.js"></script>
    <script src="js/addItem.js"></script>
</body>

</html>
