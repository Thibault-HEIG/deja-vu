<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/repositories/ItemRepository.php';
require_once __DIR__ . '/../src/models/Item.php';
require_once __DIR__ . '/../src/lang.php';


$itemRepo = new ItemRepository();

$currentUserId = 4; // ID de l'utilisateur actuel

$clothesCount = $itemRepo->getItemsCountByUserId($currentUserId);

$category = $_GET['category'] ?? '';
?>

<!DOCTYPE html>
<html lang="<?= $language ?>">

<?php render('head', ['title' => $translations[$language]['my_wardrobe'], 'description' => $translations[$language]['site_description']]); ?>

<body>
    <header id="wardrobe-header">
        <a href="index.php">
            <span><?= $translations[$language]['back'] ?></span>
        </a>
        <div style="display: flex; flex-direction: row; gap: 0.5rem; align-items: center;"> <!-- Provisoire pour tester-->
            <a href="?lang=fr">FR</a> | <a href="?lang=en">EN</a> | <a href="?lang=de">DE</a>
        </div>
    </header>
    <section id="wardrobe">
        <div>
            <h2><?= $translations[$language]['my_wardrobe'] ?></h2>
            <span><?= $clothesCount ?> <?= $translations[$language]['items_ready'] ?></span>
        </div>
        <div id="wardrobe-container">
            <nav>
                <a href="wardrobe.php#wardrobe" <?= $category === '' ? 'aria-current="true"' : '' ?>><?= $translations[$language]['filter_all'] ?></a>
                <a href="?category=top#wardrobe" <?= $category === 'top' ? 'aria-current="true"' : '' ?>><?= $translations[$language]['filter_top'] ?></a>
                <a href="?category=bottom#wardrobe" <?= $category === 'bottom' ? 'aria-current="true"' : '' ?>><?= $translations[$language]['filter_bottom'] ?></a>
                <a href="?category=jacket#wardrobe" <?= $category === 'jacket' ? 'aria-current="true"' : '' ?>><?= $translations[$language]['filter_jacket'] ?></a>
                <a href="?category=accessory#wardrobe" <?= $category === 'accessory' ? 'aria-current="true"' : '' ?>><?= $translations[$language]['filter_accessory'] ?></a>
                <a href="?category=shoes#wardrobe" <?= $category === 'shoes' ? 'aria-current="true"' : '' ?>><?= $translations[$language]['filter_shoes'] ?></a>
            </nav>
            <div id="wardrobe-items">
                <div class="wardrobe-item-container">
                    <a href="addItem.php" id="add-item" class="wardrobe-item">
                        <img src="img/icons/add.svg" alt="<?= $translations[$language]['add_item'] ?>">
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
