<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/repositories/UserRepository.php';
require_once __DIR__ . '/../src/repositories/OutfitRepository.php';
require_once __DIR__ . '/../src/algorithm/OutfitGenerator.php';
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/../src/lang.php';

$userRepo = new UserRepository();
$outfitRepo = new OutfitRepository();

$currentUserId = 4; // ID de l'utilisateur actuel
$user = $userRepo->getById($currentUserId);
$name = $user->getName();

$latestOutfit = $outfitRepo->getLatestOutfitByUserId($user->getId());

$top = $latestOutfit?->getTop();
$bottom = $latestOutfit?->getBottom();
$shoes = $latestOutfit?->getShoes();
$jacket = $latestOutfit?->getJacket();
$accessory = $latestOutfit?->getAccessory();
?>

<!DOCTYPE html>
<html lang="<?= $language ?>">

<?php render('head', ['title' => $translations[$language]['index_title'], 'description' => $translations[$language]['site_description']]); ?>

<body>
    <header>
        <img src="img/logo_light.svg" id="logo">
        <a href="wardrobe.php">
            <img src="img/icons/hanger.svg" id="wardrobe-icon">
            <span><?= $translations[$language]['nav_wardrobe'] ?></span>
        </a>
        <div style="display: flex; flex-direction: row; gap: 0.5rem; align-items: center;"> <!-- Provisoire pour tester-->
            <a href="?lang=fr">FR</a> | <a href="?lang=en">EN</a> | <a href="?lang=de">DE</a>
        </div>
    </header>
    <main>
        <section id="hero">
            <span class="date"><?= $translations[$language]['days'][date('w')] . ' ' . date('j') . ' ' . $translations[$language]['months'][date('n')] ?></span>
            <h1><?= $translations[$language]['hello'] ?> <?= htmlspecialchars($name) ?></h1>
            <h2><?= $translations[$language]['index_title'] ?></h2>
            <p><?= $translations[$language]['index_subtitle'] ?></p>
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
                    <a href="index.php"><button id="reroll"><?= $translations[$language]['btn_new_outfit'] ?></button></a>
                    <a href="generateOutfit.php"><button id="change-param"><?= $translations[$language]['btn_change_params'] ?></button></a>
                </div>
            <?php } else { ?>
                <p><?= $translations[$language]['empty_wardrobe'] ?></p>
            <?php } ?>
        </section>
    </main>
    <?php render('footer'); ?>
</body>

</html>
