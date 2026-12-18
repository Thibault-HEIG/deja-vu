<?php
/**
 * forgotPassword.php — "Mot de passe oublié" (Figma 110:2564) and
 * "Demande envoyée" (Figma 110:2605).
 *
 * GET : form with the e-mail address.
 * POST: shows "Demande envoyée" whenever the address is valid, whether an account
 *       exists or not. Same answer in both cases, so the page never reveals which
 *       addresses have an account.
 */
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$t = setAndGetTranslations();

$errors = [];
$requestSent = false;
$email = $_POST['email'] ?? '';
$user = new UserRepository()->getByEmail($email);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = $t['err_email_invalid'];
    } else {
        // TODO: password reset back-end. If an account has this address:
        //   1. create a random token (bin2hex(random_bytes(32))), store its hash and an
        //      expiry date (e.g. 1 hour) for that user (needs a new table or columns);
        //   2. send it: new EmailManager($user->getEmail())->send(new ResetPasswordEmail($user, $token));
        //      ResetPasswordEmail builds the link to resetPassword.php itself.
        $requestSent = true;
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['forgot_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'login.php', 'logoHref' => 'welcome.php']); ?>

    <main class="dv-container auth-page">
        <?php if ($requestSent) { ?>
            <div class="dv-auth-box">
                <div class="dv-auth-box-intro">
                    <h1><?= htmlspecialchars($t['forgot_sent_title']) ?></h1>
                </div>
                <?php (new Message('success', [$t['forgot_sent_text']], $t['forgot_sent_status']))->display(); ?>
                <div class="dv-auth-box-actions">
                    <a class="dv-auth-box-link" href="login.php"><?= htmlspecialchars($t['back_to_login']) ?></a>
                </div>
            </div>
        <?php } else { ?>
            <form class="dv-auth-box" method="post">
                <div class="dv-auth-box-intro">
                    <h1><?= htmlspecialchars($t['forgot_title']) ?></h1>
                    <p><?= htmlspecialchars($t['forgot_intro']) ?></p>
                </div>

                <div class="dv-field">
                    <label for="email"><?= htmlspecialchars($t['email']) ?></label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>"
                        placeholder="<?= htmlspecialchars($t['email_placeholder']) ?>" autocomplete="email" required autofocus
                        <?= empty($errors) ? '' : 'aria-invalid="true" aria-describedby="email-error"' ?>>
                    <?php if (!empty($errors)) { ?>
                        <p class="dv-field-error" id="email-error"><?= htmlspecialchars($t['err_email_check']) ?></p>
                    <?php } ?>
                </div>

                <div class="dv-auth-box-actions">
                    <button class="dv-button primary" type="submit"><?= htmlspecialchars($t['forgot_submit']) ?></button>
                    <a class="dv-auth-box-link" href="login.php"><?= htmlspecialchars($t['back_to_login']) ?></a>
                </div>
            </form>
        <?php } ?>
    </main>

    <script src="js/buttonLoading.js"></script>
</body>

</html>
