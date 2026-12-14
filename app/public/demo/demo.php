<?php
require_once __DIR__ . '/../../src/renderer.php';
require_once __DIR__ . '/../../src/constants.php';
require_once __DIR__ . '/../../src/databaseSecurity.php';
require_once __DIR__ . '/../../src/i18n/translationsLoader.php';
require_once __DIR__ . '/../../src/utilsFunctions.php';

$userRepo = new UserRepository();
$outfitRepo = new OutfitRepository();
$itemRepo = new ItemRepository();

$currentUserId = $userRepo->getDemoUserId();
$t = setAndGetTranslations();
$user = $userRepo->getById($currentUserId);
$name = $user->getName();
if ($user->getRole() !== 'demo') {
    header('Location: welcome.php');
    exit();
}
$_SESSION['user_id'] = $currentUserId;
$_SESSION['username'] = $name;
$_SESSION['role'] = $user->getRole();

$latestOutfit = $outfitRepo->getLatestByUserId($user->getId());
$errors = [];

$top = $latestOutfit?->getTop();
$bottom = $latestOutfit?->getBottom();
$shoes = $latestOutfit?->getShoes();
$jacket = $latestOutfit?->getJacket();
$accessory = $latestOutfit?->getAccessory();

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
                header('Location: demo.php');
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

<?php render('head', ['title' => '', 'Page de démo' => 'Cette page permet de tester l\'application sans créer de compte.']); ?>

<body>
    <header>
        <img src="img/logo_light.svg" id="logo">
        <a href="register.php">
            <img src="img/icons/settings.svg">
            <span>Créer un compte</span>
        </a>
        <div>
            <a href="?lang=fr">FR</a> | <a href="?lang=en">EN</a> | <a href="?lang=de">DE</a>
        </div>
    </header>
    <main>
        <section id="hero">
            <span class="date"><?= $t['days'][date('N') - 1] . ' ' . date('j') . ' ' . $t['months'][date('n')] ?></span>
            <h1><?= $t['hello'] ?> <?= htmlspecialchars($name) ?></h1>
            <h2><?= $t['index_title'] ?></h2>
            <p><?= $t['index_subtitle'] ?></p>
            <?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
                <?php (new Message('error', $errors))->display(); ?>
            <?php } ?>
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
