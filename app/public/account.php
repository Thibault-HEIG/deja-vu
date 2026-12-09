<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

$t = setAndGetTranslations();
$userRepo = new UserRepository();
$itemRepo = new ItemRepository();
$outfitRepo = new OutfitRepository();

$userId = verifyLogin();
$user = $userRepo->getById($userId);

$errors = [];
$success = '';
$name = $user->getName();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $errors[] = $t['account_name_required'];
        } else {
            $updatedUser = new User($name, $user->getEmail(), $user->getPassword(), $user->getId(), $user->getSecretToken(), $user->getRole());
            if ($userRepo->update($updatedUser)) {
                $success = $t['account_profile_updated'];
                $_SESSION['username'] = $name;
                $user = $updatedUser;
            }
        }
    }

    if (isset($_POST['update_password'])) {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';

        if (!password_verify($currentPassword, $user->getPassword())) {
            $errors[] = $t['account_password_current'];
        } elseif (strlen($newPassword) < 8) {
            $errors[] = $t['err_password_length'];
        } else {
            $updatedUser = new User(
                $user->getName(),
                $user->getEmail(),
                password_hash($newPassword, PASSWORD_DEFAULT),
                $user->getId(),
                $user->getSecretToken(),
                $user->getRole()
            );
            if ($userRepo->update($updatedUser)) {
                $success = $t['account_password_updated'];
                $user = $updatedUser;
            }
        }
    }

    if (isset($_POST['logout'])) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
}

$itemsCount = $itemRepo->getCountByUserId($userId);
$outfitsCount = $outfitRepo->getCountByUserId($userId);

?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['account_title'], 'description' => $t['site_description']]); ?>

<body>
    <header id="account-header">
        <img src="img/logo_light.svg" id="logo">
        <div class="language-links">
            <a href="?lang=fr">FR</a> | <a href="?lang=en">EN</a> | <a href="?lang=de">DE</a>
        </div>
    </header>
    <main id="account">
        <div class="account-heading">
            <h1><?= $t['account_title'] ?></h1>
            <p><?= htmlspecialchars($user->getEmail()) ?></p>
        </div>

        <?php displayErrors($errors); ?>
        <?php if ($success !== '') { ?>
            <p class="account-success" role="status"><?= htmlspecialchars($success) ?></p>
        <?php } ?>

        <form class="account-section" method="post">
            <h2><?= $t['account_profile'] ?></h2>
            <label for="name"><?= $t['name'] ?></label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required>
            <button class="outline-button" type="submit" name="update_profile"><?= $t['account_save'] ?></button>
        </form>

        <form class="account-section" method="post">
            <h2><?= $t['account_security'] ?></h2>

            <label for="current-password"><?= $t['account_current_password'] ?></label>
            <div class="password-field">
                <input type="password" id="current-password" name="current_password" placeholder="<?= htmlspecialchars($t['account_password_placeholder']) ?>" required>
                <button type="button" class="password-toggle" data-target="current-password"><?= $t['account_show'] ?></button>
            </div>

            <label for="new-password"><?= $t['account_new_password'] ?></label>
            <div class="password-field">
                <input type="password" id="new-password" name="new_password" placeholder="<?= htmlspecialchars($t['account_password_placeholder']) ?>" minlength="8" required>
                <button type="button" class="password-toggle" data-target="new-password"><?= $t['account_show'] ?></button>
            </div>

            <button class="outline-button" type="submit" name="update_password"><?= $t['account_change_password'] ?></button>
        </form>

        <section class="account-section account-language" aria-labelledby="language-title">
            <h2 id="language-title"><?= $t['account_language'] ?></h2>
            <div class="language-options">
                <a class="<?= $t['lang'] === 'fr' ? 'active' : '' ?>" href="?lang=fr"><?= $t['account_french'] ?></a>
                <a class="<?= $t['lang'] === 'en' ? 'active' : '' ?>" href="?lang=en"><?= $t['account_english'] ?></a>
                <a class="<?= $t['lang'] === 'de' ? 'active' : '' ?>" href="?lang=de"><?= $t['account_german'] ?></a>
            </div>
        </section>

        <section class="account-stats" aria-label="<?= htmlspecialchars($t['account_stats']) ?>">
            <div>
                <strong><?= $itemsCount ?></strong>
                <span><?= $t['account_items_added'] ?></span>
            </div>
            <div>
                <strong><?= $outfitsCount ?></strong>
                <span><?= $t['account_outfits_created'] ?></span>
            </div>
        </section>

        <a class="wardrobe-button" href="wardrobe.php">
            <img src="img/icons/hanger.svg" alt="">
            <span><?= $t['account_view_wardrobe'] ?></span>
        </a>

        <form class="logout" method="post">
            <!-- TODO : confirmation modal -->
            <button class="logout" type="submit" name="logout"><?= $t['logout'] ?></button>
        </form>
    </main>
    <?php render('footer'); ?>
</body>

</html>
