<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/repositories/UserRepository.php';
require_once __DIR__ . '/../src/repositories/OutfitRepository.php';
require_once __DIR__ . '/../src/repositories/ItemRepository.php';
require_once __DIR__ . '/../src/algorithm/OutfitGenerator.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/databaseSecurity.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

$userRepo = new UserRepository();
$outfitRepo = new OutfitRepository();
$itemRepo = new ItemRepository();

$currentUserId = 1; // ID de l'utilisateur actuel
$t = getTranslations();
$user = $userRepo->getById($currentUserId);
$name = $user->getName();

$errors = [];

$latestOutfit = $outfitRepo->getLatestOutfitByUserId($user->getId());

$top = $latestOutfit?->getTop();
$bottom = $latestOutfit?->getBottom();
$shoes = $latestOutfit?->getShoes();
$jacket = $latestOutfit?->getJacket();
$accessory = $latestOutfit?->getAccessory();

// Reroll
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($latestOutfit)) {
        $errors[] = "Aucun paramètre défini."; // TODO : Translate at merge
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
                header('Location: index.php');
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

<?php render('head', ['title' => $t['index_title'], 'description' => $t['site_description']]); ?>

<body>
    <header>
        <img src="img/logo_light.svg" id="logo">
        <a href="wardrobe.php">
            <img src="img/icons/hanger.svg" id="wardrobe-icon">
            <span><?= $t['nav_wardrobe'] ?></span>
        </a>
        <div style="display: flex; flex-direction: row; gap: 0.5rem; align-items: center;"> <!-- TO-DO remove inline CSS -->
            <a href="?lang=fr">FR</a> | <a href="?lang=en">EN</a> | <a href="?lang=de">DE</a>
        </div>
    </header>
    <main>
        <section id="hero">
            <span class="date"><?= $t['days'][date('N') - 1] . ' ' . date('j') . ' ' . $t['months'][date('n')] ?></span>
            <h1><?= $t['hello'] ?> <?= htmlspecialchars($name) ?></h1>
            <h2><?= $t['index_title'] ?></h2>
            <p><?= $t['index_subtitle'] ?></p>
        </section>
        <section id="outfit">
            <?php if (isset($latestOutfit)) { ?>
                <div id="outfit-container">
                    <div class="items-top">
                        <img src="<?= htmlspecialchars($top->getImgUrl()) ?>" id="top" class="outfit-item">
                        <?php if (isset($jacket)) { ?>
                            <img src="<?= htmlspecialchars($jacket->getImgUrl()) ?>" id="jacket" class="outfit-item">
                        <?php } ?>
                    </div>
                    <div class="items-bottom">
                        <img src="<?= htmlspecialchars($bottom->getImgUrl()) ?>" id="bottom" class="outfit-item">
                        <?php if (isset($accessory)) { ?>
                            <img src="<?= htmlspecialchars($accessory->getImgUrl()) ?>" id="accessory" class="outfit-item">
                        <?php } ?>
                    </div>
                    <div class="items-shoes">
                        <img src="<?= htmlspecialchars($shoes->getImgUrl()) ?>" id="shoes" class="outfit-item">
                    </div>
                </div>
                <div class="buttons">
                    <form action="index.php" method="POST" class="reroll-form">
                        <button type="submit" id="reroll"><?= $t['btn_new_outfit'] ?></button>
                    </form>
                    <a href="generateOutfit.php"><button id="change-param"><?= $t['btn_change_params'] ?></button></a>
                </div>
            <?php } else { ?>
                <p><?= $t['empty_wardrobe'] ?></p>
            <?php } ?>
        </section>
    </main>
    <?php render('footer'); ?>
</body>

</html>
