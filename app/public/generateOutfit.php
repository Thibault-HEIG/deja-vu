<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/repositories/ItemRepository.php';
require_once __DIR__ . '/../src/repositories/SeasonRepository.php';
require_once __DIR__ . '/../src/repositories/OutfitRepository.php';
require_once __DIR__ . '/../src/repositories/UserRepository.php';
require_once __DIR__ . '/../src/models/User.php';
require_once __DIR__ . '/../src/databaseSecurity.php';
require_once __DIR__ . '/../src/algorithm/OutfitGenerator.php';
require_once __DIR__ . '/../src/ErrorHandler.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

$seasonRepo = new SeasonRepository();
$itemRepo = new ItemRepository();
$outfitRepo = new OutfitRepository();
$userRepo = new UserRepository();

$seasons = $seasonRepo->getAll();

    // Démarre la session
    session_start();

    // Vérifie si l'utilisateur est authentifié
    $currentUserId = $_SESSION['user_id'] ?? null;

    // L'utilisateur n'est pas authentifié
    if (!$currentUserId) {
        // Redirige vers la page de connexion
        header('Location: login.php');
        exit();
    }
$t = getTranslations();
$user = $userRepo->getById($currentUserId);

$latestOutfit = $outfitRepo->getLatestOutfitByUserId($user->getId());
$errors   = [];

$allItems = $itemRepo->getAllByUserIdAndCategory($user->getId());

// Default values
$seedItemId = isset($_POST['seed_item_id']) && $_POST['seed_item_id'] !== '' ? (int) $_POST['seed_item_id'] : null;
$seasonHarmony = isset($_POST['harmony']) ? (float) $_POST['harmony'] : ($latestOutfit?->getSeasonHarmony() ?? 0.5);
$colorHarmony = (float) 1.0 - $seasonHarmony;
$seasonId = isset($_POST['season_id']) ? (int) $_POST['season_id'] : ($latestOutfit?->getSeasonWishId() ?? null);

function getErrors(?int $seedItemId, ?int $seasonId, float $colorHarmony, float $seasonHarmony): array {
    global $t;
    $itemRepo = new ItemRepository();
    $seasonRepo = new SeasonRepository();
    $errors = [];
    if (isset($seedItemId) && $itemRepo->getById($seedItemId) === null) {
        $errors[] = $t['err_item_not_found'];
    }
    if (isset($seasonId) && $seasonRepo->getById($seasonId) === null) {
        $errors[] = $t['err_season_invalid'];
    }
    if ($colorHarmony > 1 || $colorHarmony < 0) {
        $errors[] = $t['err_color_harmony'];
    }
    if ($seasonHarmony > 1 || $seasonHarmony < 0) {
        $errors[] = $t['err_season_harmony'];
    }
    return $errors;
}

// Gestion de la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $seedItem = isset($seedItemId) ? $itemRepo->getById($seedItemId) : null;
    $seasonWish = isset($seasonId) ? $seasonRepo->getById($seasonId)->getAvgTemperature() : null;

    $errors = getErrors($seedItemId, $seasonId, $colorHarmony, $seasonHarmony);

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
            header('Location: index.php');
            exit;
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['generate_title'], 'description' => $t['site_description']]); ?>

<body>
    <header id="generateOutfit-header">
        <a href="index.php">
            <span><?= $t['back'] ?></span>
        </a>
        <div style="display: flex; flex-direction: row; gap: 0.5rem; align-items: center;"> <!-- Provisoire pour tester-->
            <a href="?lang=fr">FR</a> | <a href="?lang=en">EN</a> | <a href="?lang=de">DE</a>
        </div>
        </div>
    </header>
    <section id="hero">
        <h1><?= $t['generate_h1'] ?></h1>

        <!-- Affichage dynamique des erreurs -->
        <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
            <?php ErrorHandler::displayErrors($errors) ?>
        <?php } ?>

        <form action="./generateOutfit.php" method="POST">
            <div class="seed-item">
                <span><?= $t['optional'] ?></span>
                <label><?= $t['seed_item'] ?></label>
                <!-- Hidden input carrying the selected item ID -->
                <input type="hidden" id="seed-item-id" name="seed_item_id" value="">
                <!-- Button that opens the wardrobe popup -->
                <div class="seed-trigger" data-label-empty="<?= $t['select'] ?>" data-label-selected="<?= $t['change_item'] ?>>
                    <img src="" alt=" <?= $t['preview'] ?>">
                    <span><?= $t['select'] ?></span>
                </div>
            </div>
            <div class="harmony-slider">
                <label for="harmony"><?= $t['harmony'] ?></label>
                <span><?= $t['harmony_color'] ?></span>
                <input type="range" id="harmony" name="harmony" min="0" max="1" step="0.01" value="<?= htmlspecialchars($seasonHarmony) ?>">
                <span><?= $t['harmony_season'] ?></span>
            </div>
            <div class="season-select">
                <legend><?= $t['season_preference'] ?></legend>
                <?php foreach ($seasons as $season): ?>
                    <input type="radio" name="season_id" value="<?= $season->getId() ?>" required <?= $seasonId === $season->getId() ? "checked" : "" ?>>
                    <label for="season_id"><?= htmlspecialchars($t['season_' . $season->getId()]) ?></label>
                <?php endforeach; ?>
            </div>
            <button type="submit"><?= $t['btn_new_outfit'] ?></button>
        </form>
    </section>

    <!-- Wardrobe picker popup (hidden by default, toggled by JS) -->
    <div class="popup-overlay">
        <div class="popup-panel">
            <header>
                <h3><?= $t['my_wardrobe'] ?></h3>
                <button class="popup-close" type="button">✕</button>
            </header>
            <div class="popup-grid">
                <?php foreach ($allItems as $item): ?>
                    <img
                        src="<?= htmlspecialchars($item->getImgUrl()) ?>"
                        alt="<?= htmlspecialchars($t['categories'][$item->getCategory()]) ?>"
                        data-id="<?= $item->getId() ?>">
                <?php endforeach; ?>
            </div>
            <div class="popup-footer">
                <button class="popup-clear" type="button"><?= $t['no_selection'] ?></button>
            </div>
        </div>
    </div>
    <?php render('footer'); ?>
    <script src="js/generateOutfit.js"></script>
</body>

</html>
