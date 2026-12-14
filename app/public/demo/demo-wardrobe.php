<?php
require_once __DIR__ . '/../../src/renderer.php';
require_once __DIR__ . '/../../src/i18n/translationsLoader.php';
require_once __DIR__ . '/../../src/utilsFunctions.php';

$itemRepo = new ItemRepository();

$t = setAndGetTranslations();

$user = setAndGetDemoUser();
$currentUserId = $user->getId();

$clothesCount = $itemRepo->getCountByUserId($currentUserId);

$category = $_GET['category'] ?? '';
$items = $itemRepo->getAllByUserIdAndCategory($currentUserId, $category);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['my_wardrobe'], 'description' => $t['site_description']]); ?>

<body>
    <header>
        <img src="../img/logo_light.svg" id="logo">
        <a href="../register.php">
            <img src="../img/icons/settings.svg">
            <span>Créer un compte</span>
        </a>
        <div>
            <a href="?lang=fr">FR</a> | <a href="?lang=en">EN</a> | <a href="?lang=de">DE</a>
        </div>
    </header>
    <section id="wardrobe">
        <div>
            <h2><?= $t['my_wardrobe'] ?></h2>
            <span><?= $clothesCount ?> <?= $t['items_ready'] ?></span>
        </div>
        <div id="wardrobe-container">
            <nav>
                <a href="demo-wardrobe.php#wardrobe" <?= $category === '' ? 'aria-current="true"' : '' ?>><?= $t['filter_all'] ?></a>
                <a href="?category=top#wardrobe" <?= $category === 'top' ? 'aria-current="true"' : '' ?>><?= $t['filter_top'] ?></a>
                <a href="?category=bottom#wardrobe" <?= $category === 'bottom' ? 'aria-current="true"' : '' ?>><?= $t['filter_bottom'] ?></a>
                <a href="?category=jacket#wardrobe" <?= $category === 'jacket' ? 'aria-current="true"' : '' ?>><?= $t['filter_jacket'] ?></a>
                <a href="?category=accessory#wardrobe" <?= $category === 'accessory' ? 'aria-current="true"' : '' ?>><?= $t['filter_accessory'] ?></a>
                <a href="?category=shoes#wardrobe" <?= $category === 'shoes' ? 'aria-current="true"' : '' ?>><?= $t['filter_shoes'] ?></a>
            </nav>
            <div id="wardrobe-items">
                <?php foreach ($items as $item): ?>
                    <div class="wardrobe-item-container">
                        <img src="<?= htmlspecialchars($item->getImgUrl()) ?>" class="wardrobe-item" data-category="<?= htmlspecialchars($item->getCategory()) ?>">
                        <span class="stars" style="--rate:<?= (int) $item->getRate() ?>" role="img"></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php render('footer'); ?>
</body>

</html>
