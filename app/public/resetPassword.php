<?php
/**
 * resetPassword.php — "Nouveau mot de passe" (Figma 110:2642) and
 * "Lien expiré" (Figma 110:2689). Opened from the link of the reset e-mail:
 * resetPassword.php?token=...
 *
 * GET : the form when the token is valid, otherwise the "Lien expiré" message
 *       with a link to ask for a new one (forgotPassword.php).
 * POST: checks the two passwords, then saves the new one (TODO) and opens login.php.
 */
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

session_start();

$t = setAndGetTranslations();

$token = $_GET['token'] ?? '';

// TODO: password reset back-end. Look up the stored hash of $token and check that
// it is not expired. Until tokens exist, any non-empty token shows the form.
$tokenIsValid = $token !== '';

$errors = [];
$passwordsMatch = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenIsValid) {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($password === '' || $confirmPassword === '') {
        $errors[] = $t['err_register_empty'];
    } else {
        if ($password !== $confirmPassword) {
            $errors[] = $t['err_password_match'];
            $passwordsMatch = false;
        }
        if (strlen($password) < 8) {
            $errors[] = $t['err_password_length'];
        }
    }

    if (empty($errors)) {
        // TODO: password reset back-end. Save password_hash($password, PASSWORD_DEFAULT)
        // for the user of the token, then delete the token so the link works only once.
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['reset_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'login.php', 'logoHref' => 'welcome.php']); ?>

    <main class="dv-container auth-page">
        <?php if (!$tokenIsValid) { ?>
            <div class="dv-auth-box">
                <div class="dv-auth-box-intro">
                    <h1><?= htmlspecialchars($t['reset_title']) ?></h1>
                </div>
                <?php (new Message('error', [$t['reset_expired_text']], $t['reset_expired_status']))->display(); ?>
                <div class="dv-auth-box-actions">
                    <a class="dv-button primary" href="forgotPassword.php"><?= htmlspecialchars($t['reset_request_new']) ?></a>
                    <a class="dv-auth-box-link" href="login.php"><?= htmlspecialchars($t['back_to_login']) ?></a>
                </div>
            </div>
        <?php } else { ?>
            <?php (new Message('error', $errors, $t['form_has_errors']))->display(); ?>

            <form class="dv-auth-box" method="post" action="resetPassword.php?token=<?= urlencode($token) ?>">
                <div class="dv-auth-box-intro">
                    <h1><?= htmlspecialchars($t['reset_title']) ?></h1>
                    <p><?= htmlspecialchars($t['reset_intro']) ?></p>
                </div>

                <div class="dv-auth-box-fields">
                    <div class="dv-field">
                        <label for="password"><?= htmlspecialchars($t['account_new_password']) ?></label>
                        <div class="dv-password-field">
                            <input type="password" id="password" name="password" placeholder="<?= htmlspecialchars($t['password_placeholder']) ?>" autocomplete="new-password" required minlength="8" autofocus>
                            <button type="button" class="dv-password-toggle" aria-controls="password" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                        </div>
                    </div>

                    <div class="dv-field">
                        <label for="confirm_password"><?= htmlspecialchars($t['confirm_password']) ?></label>
                        <div class="dv-password-field">
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="<?= htmlspecialchars($t['password_placeholder']) ?>" autocomplete="new-password" required minlength="8"
                                <?= $passwordsMatch ? '' : 'aria-invalid="true" aria-describedby="confirm-password-error"' ?>>
                            <button type="button" class="dv-password-toggle" aria-controls="confirm_password" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                        </div>
                        <?php if (!$passwordsMatch) { ?>
                            <p class="dv-field-error" id="confirm-password-error"><?= htmlspecialchars($t['err_password_match']) ?></p>
                        <?php } ?>
                    </div>
                </div>

                <div class="dv-auth-box-actions">
                    <button class="dv-button primary" type="submit"><?= htmlspecialchars($t['btn_save']) ?></button>
                    <a class="dv-auth-box-link" href="login.php"><?= htmlspecialchars($t['back_to_login']) ?></a>
                </div>
            </form>
        <?php } ?>
    </main>

    <script src="js/passwordToggle.js"></script>
    <script src="js/buttonLoading.js"></script>
</body>

</html>
