<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/autoLoader.php';

$t = Translator::setAndGetTranslations();
$userRepo = new UserRepository();
$itemRepo = new ItemRepository();
$outfitRepo = new OutfitRepository();

$user = Auth::verifyUser();
$userId = $user->getId();

$errors = [];
$successes = [];
$deleteAccountError = ''; // translation key: wrong password in the "Supprimer mon compte" dialog (JS)
$name = $user->getName();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $errors[] = 'err_name_required';
        } else {
            $updatedUser = new User($name, $user->getEmail(), $user->getPassword(), $user->getId(), $user->getSecretToken(), $user->getRole());
            try {
                $userRepo->update($updatedUser);
                $_SESSION['username'] = $name;
                $user = $updatedUser;
                $successes[] = 'account_profile_updated';
            } catch (Exception $exception) {
                error_log($exception);
                $errors[] = 'err_unknown';
            }
        }
    }

    if (isset($_POST['update_password'])) {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';

        if (!password_verify($currentPassword, $user->getPassword())) {
            $errors[] = 'err_password_current';
        } elseif (strlen($newPassword) < 8) {
            $errors[] = 'err_password_length';
        } else {
            $updatedUser = new User(
                $user->getName(),
                $user->getEmail(),
                password_hash($newPassword, PASSWORD_DEFAULT),
                $user->getId(),
                $user->getSecretToken(),
                $user->getRole()
            );
            try {
                $userRepo->update($updatedUser);
                $user = $updatedUser;
                $successes[] = 'account_password_updated';
            } catch (Exception $exception) {
                error_log($exception);
                $errors[] = 'err_unknown';
            }
        }
    }

    if (isset($_POST['logout'])) {
        Auth::logout('login.php');
    }

    // "Supprimer mon compte" dialog: the password is asked again before deleting.
    if (isset($_POST['delete_account'])) {
        if (!password_verify($_POST['password'] ?? '', $user->getPassword())) {
            // Shown under the field; the dialog reopens by itself (data-open-on-load)
            $deleteAccountError = 'err_password_wrong';
        } else {
            // TODO: UserRepository::deleteById() is not implemented yet (always throws).
            // It must also delete the user's outfits, items and photo folder first,
            // because the foreign keys of schema.sql have no ON DELETE CASCADE.
            try {
                $userRepo->deleteById($userId);
                Auth::logout('welcome.php');
            } catch (Exception $exception) {
                error_log($exception);
                $errors[] = 'err_account_delete';
            }
        }
    }
}

$itemsCount = $itemRepo->getCountByUserId($userId);
$outfitsCount = $outfitRepo->getCountByUserId($userId);

// Admins get a link to the administration page (Figma 09a · Mon compte · Administrateur)
$isAdmin = $user->getRole() === 'admin';

?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['account_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu'); ?>

    <main id="account" class="dv-container">
        <div class="dv-page-heading">
            <h1><?= htmlspecialchars($t['account_title']) ?></h1>
            <p><?= !empty($user->getEmail()) ? htmlspecialchars($user->getEmail()) : '' ?></p>
        </div>

        <?php (new Message('error', $errors, 'form_has_errors'))->display(); ?>
        <?php (new Message('success', $successes))->display(); ?>

        <div class="account-settings">
            <form class="account-section" method="post">
                <h2><?= htmlspecialchars($t['account_profile']) ?></h2>

                <div class="dv-field">
                    <label for="name"><?= htmlspecialchars($t['account_first_name']) ?></label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" autocomplete="given-name" required>
                </div>

                <div class="account-section-actions">
                    <button class="dv-button secondary" type="submit" name="update_profile"><?= htmlspecialchars($t['account_save']) ?></button>
                </div>
            </form>

            <form class="account-section" method="post">
                <h2><?= htmlspecialchars($t['account_security']) ?></h2>

                <div class="dv-field">
                    <label for="current-password"><?= htmlspecialchars($t['account_current_password']) ?></label>
                    <div class="dv-password-field">
                        <input type="password" id="current-password" name="current_password" placeholder="<?= htmlspecialchars($t['account_password_placeholder']) ?>" autocomplete="current-password" required>
                        <button type="button" class="dv-password-toggle" aria-controls="current-password" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                    </div>
                </div>

                <div class="dv-field">
                    <label for="new-password"><?= htmlspecialchars($t['account_new_password']) ?></label>
                    <div class="dv-password-field">
                        <input type="password" id="new-password" name="new_password" placeholder="<?= htmlspecialchars($t['account_password_placeholder']) ?>" minlength="8" autocomplete="new-password" required>
                        <button type="button" class="dv-password-toggle" aria-controls="new-password" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                    </div>
                </div>

                <div class="account-section-actions">
                    <button class="dv-button secondary" type="submit" name="update_password"><?= htmlspecialchars($t['account_change_password']) ?></button>
                </div>
            </form>

            <?php render('language-select'); ?>

            <section class="dv-wardrobe-summary" aria-label="<?= htmlspecialchars($t['account_stats']) ?>">
                <div class="dv-metric-group">
                    <div class="dv-metric-card personal">
                        <p class="label"><?= htmlspecialchars($t['account_items_added']) ?></p>
                        <p class="value"><?= (int) $itemsCount ?></p>
                    </div>
                    <div class="dv-metric-card personal">
                        <p class="label"><?= htmlspecialchars($t['account_outfits_created']) ?></p>
                        <p class="value"><?= (int) $outfitsCount ?></p>
                    </div>
                </div>

                <a class="dv-button" href="wardrobe.php">
                    <?= renderIcon('hanger') ?>
                    <span><?= htmlspecialchars($t['account_view_wardrobe']) ?></span>
                </a>
            </section>
        </div>

        <div class="account-actions">
            <!-- Both buttons open a confirmation dialog (js/confirmDialog.js).
                 Without JavaScript, "Se déconnecter" submits directly. -->
            <form method="post">
                <button class="dv-button tertiary" type="submit" name="logout" data-dialog="logout-dialog"><?= htmlspecialchars($t['logout']) ?></button>
            </form>

            <button class="dv-button tertiary destructive" type="button" data-dialog="delete-account-dialog"><?= htmlspecialchars($t['account_delete']) ?></button>

            <?php if ($isAdmin) { ?>
                <a class="dv-button tertiary" href="admin.php"><?= htmlspecialchars($t['account_admin_link']) ?></a>
            <?php } ?>
        </div>
    </main>

    <?php render('confirm-dialog', [
        'id' => 'logout-dialog',
        'title' => $t['logout_dialog_title'],
        'text' => $t['logout_dialog_text'],
        'confirmLabel' => $t['logout'],
        'confirmName' => 'logout',
    ]); ?>

    <?php render('confirm-dialog', [
        'id' => 'delete-account-dialog',
        'title' => $t['delete_account_title'],
        'text' => $t['delete_account_text'],
        'confirmLabel' => $t['account_delete'],
        'confirmName' => 'delete_account',
        'destructive' => true,
        'password' => true,
        'error' => $deleteAccountError,
    ]); ?>

    <?php render('bottom-navigation', ['active' => 'account']); ?>
    <?php render('footer'); ?>

    <script src="js/passwordToggle.js"></script>
    <script src="js/confirmDialog.js"></script>
</body>

</html>
