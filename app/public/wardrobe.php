<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/repositories/ItemRepository.php';
require_once __DIR__ . '/../src/models/Item.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

$itemRepo = new ItemRepository();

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

$clothesCount = $itemRepo->getItemsCountByUserId($currentUserId);

$category = $_GET['category'] ?? '';
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['my_wardrobe'], 'description' => $t['site_description']]); ?>

<body>
    <header id="wardrobe-header">
        <a href="index.php">
            <span><?= $t['back'] ?></span>
        </a>
        <div style="display: flex; flex-direction: row; gap: 0.5rem; align-items: center;"> <!-- Provisoire pour tester-->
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
                <a href="wardrobe.php#wardrobe" <?= $category === '' ? 'aria-current="true"' : '' ?>><?= $t['filter_all'] ?></a>
                <a href="?category=top#wardrobe" <?= $category === 'top' ? 'aria-current="true"' : '' ?>><?= $t['filter_top'] ?></a>
                <a href="?category=bottom#wardrobe" <?= $category === 'bottom' ? 'aria-current="true"' : '' ?>><?= $t['filter_bottom'] ?></a>
                <a href="?category=jacket#wardrobe" <?= $category === 'jacket' ? 'aria-current="true"' : '' ?>><?= $t['filter_jacket'] ?></a>
                <a href="?category=accessory#wardrobe" <?= $category === 'accessory' ? 'aria-current="true"' : '' ?>><?= $t['filter_accessory'] ?></a>
                <a href="?category=shoes#wardrobe" <?= $category === 'shoes' ? 'aria-current="true"' : '' ?>><?= $t['filter_shoes'] ?></a>
            </nav>
            <div id="wardrobe-items">
                <div class="wardrobe-item-container">
                    <a href="addItem.php" id="add-item" class="wardrobe-item">
                        <img src="img/icons/add.svg" alt="<?= $t['add_item'] ?>">
                    </a>
                </div>
                <?php
                $items = $itemRepo->getAllByUserIdAndCategory($currentUserId, $category);
                foreach ($items as $item) {
                    echo '<div class="wardrobe-item-container">';
                    echo '<img src="' . htmlspecialchars($item->getImgUrl()) . '" class="wardrobe-item" data-category="' . htmlspecialchars($item->getCategory()) . '">';
                    $rate = (int) $item->getRate();
                    echo '<span class="stars" style="--rate:' . htmlspecialchars($rate) . '" role="img"></span>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>
    <?php render('footer'); ?>
</body>

</html>
