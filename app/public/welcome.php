<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/autoLoader.php';

$t = Translator::setAndGetTranslations();

// "Try the demo" logs the visitor in as the demo account.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userRepo = new UserRepository();
    Auth::login($userRepo->getById($userRepo->getDemoUserId()));
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['welcome_page_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu', ['logoHref' => 'welcome.php']); ?>

    <main class="dv-container welcome">
        <div class="dv-page-heading display">
            <h1><?= htmlspecialchars($t['welcome_title_line_1']) ?><br><?= htmlspecialchars($t['welcome_title_line_2']) ?></h1>
            <p><?= htmlspecialchars($t['welcome_subtitle']) ?></p>
        </div>

        <!-- Example wardrobe (Figma 80:2158): two sample pieces without rating -->
        <div class="welcome-experience">
            <div class="dv-example-wardrobe">
                <?php render('garment-tile', ['imgUrl' => 'img/examples/top.jpg', 'alt' => $t['categories']['top']]); ?>
                <?php render('garment-tile', ['imgUrl' => 'img/examples/jacket.jpg', 'alt' => $t['categories']['jacket']]); ?>
            </div>

            <form action="welcome.php" method="POST">
                <button type="submit" class="dv-button secondary">
                    <?= renderIcon('arrow-right') ?>
                    <span><?= htmlspecialchars($t['welcome_try_demo']) ?></span>
                </button>
            </form>
        </div>

        <div class="welcome-actions">
            <a class="dv-button primary" href="register.php"><?= htmlspecialchars($t['welcome_register']) ?></a>
            <a class="dv-button tertiary" href="login.php"><?= htmlspecialchars($t['welcome_login']) ?></a>
        </div>
    </main>

    <?php render('footer'); ?>
</body>

</html>
