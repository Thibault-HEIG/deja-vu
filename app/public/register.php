<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';
require_once __DIR__ . '/../src/databaseSecurity.php';

session_start();

$t = setAndGetTranslations();

$errors = [];

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $errors = getPasswordInputErrors($name, $email, $password, $confirmPassword);
    if (empty($errors)) {
        $userRepo = new UserRepository();

        if ($userRepo->getByEmail($email)) {
            $errors[] = $t['err_email_taken'];
        } else {
            // Hacher le mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insérer le nouvel utilisateur
            $userId = $userRepo->insert(new User($name, $email, $hashedPassword));
            $user = $userRepo->getById($userId);

            $name = '';
            $email = '';

            $_SESSION['user_id'] = $user->getId();
            $_SESSION['username'] = $user->getName();
            $_SESSION['role'] = $user->getRole();

            // Email - TODO : edit email and translations
            $subject = "Welcome" . $user->getName();
            $htmlBody = "<h1>Coucou !</h1><p>Bienvenue sur l'app.</p>";
            $textBody = "Coucou ! Bienvenue sur l'app.";
            sendMail($user->getEmail(), $subject, $htmlBody, $textBody);

            // Rediriger vers la page d'accueil
            header('Location: index.php');
            exit();
        }
    }
}

// Inline field errors (Figma "Inscription · Erreurs de validation" 110:4940): the
// list at the top keeps every message, the fields concerned get aria-invalid + a caption.
$emailIsInvalid = in_array($t['err_email_invalid'], $errors, true) || in_array($t['err_email_taken'], $errors, true);
$passwordsDiffer = in_array($t['err_password_match'], $errors, true);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['register_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'welcome.php', 'logoHref' => 'welcome.php']); ?>

    <main class="dv-container auth-page">
        <?php (new Message('error', $errors, $t['form_has_errors']))->display(); ?>

        <form class="dv-auth-box" method="post">
            <div class="dv-auth-box-intro">
                <h1><?= htmlspecialchars($t['register_title']) ?></h1>
            </div>

            <div class="dv-auth-box-fields">
                <div class="dv-field">
                    <label for="name"><?= htmlspecialchars($t['name']) ?></label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="<?= htmlspecialchars($t['name_placeholder']) ?>" autocomplete="given-name" required autofocus>
                </div>

                <div class="dv-field">
                    <label for="email"><?= htmlspecialchars($t['email']) ?></label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="<?= htmlspecialchars($t['email_placeholder']) ?>" autocomplete="email" required
                        <?= $emailIsInvalid ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>>
                    <?php if ($emailIsInvalid) { ?>
                        <p class="dv-field-error" id="email-error"><?= htmlspecialchars($t['err_email_check']) ?></p>
                    <?php } ?>
                </div>

                <div class="dv-field">
                    <label for="password"><?= htmlspecialchars($t['password']) ?></label>
                    <div class="dv-password-field">
                        <input type="password" id="password" name="password" placeholder="<?= htmlspecialchars($t['password_placeholder']) ?>" autocomplete="new-password" required minlength="8">
                        <button type="button" class="dv-password-toggle" aria-controls="password" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                    </div>
                </div>

                <div class="dv-field">
                    <label for="confirm_password"><?= htmlspecialchars($t['confirm_password']) ?></label>
                    <div class="dv-password-field">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="<?= htmlspecialchars($t['password_placeholder']) ?>" autocomplete="new-password" required minlength="8"
                            <?= $passwordsDiffer ? 'aria-invalid="true" aria-describedby="confirm-password-error"' : '' ?>>
                        <button type="button" class="dv-password-toggle" aria-controls="confirm_password" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                    </div>
                    <?php if ($passwordsDiffer) { ?>
                        <p class="dv-field-error" id="confirm-password-error"><?= htmlspecialchars($t['err_password_match']) ?></p>
                    <?php } ?>
                </div>
            </div>

            <?php // TODO: consent is not saved (no back-end). "required" only blocks the form in the browser. ?>
            <?php
            // The two links are inserted into the translated sentence (%1$s, %2$s) because their position changes between languages.
            $termsLink = '<a href="terms.php" target="_blank" rel="noopener">' . htmlspecialchars($t['terms_link']) . '</a>';
            $privacyLink = '<a href="privacy.php" target="_blank" rel="noopener">' . htmlspecialchars($t['privacy_link']) . '</a>';
            ?>
            <label class="dv-checkbox">
                <input type="checkbox" name="consent" required <?= isset($_POST['consent']) ? 'checked' : '' ?>>
                <span><?= sprintf(htmlspecialchars($t['register_consent']), $termsLink, $privacyLink) ?></span>
            </label>

            <div class="dv-auth-box-actions">
                <button class="dv-button primary" type="submit"><?= htmlspecialchars($t['btn_register']) ?></button>
                <div class="dv-auth-box-secondary">
                    <a class="dv-button tertiary" href="login.php"><?= htmlspecialchars($t['login_link']) ?></a>
                </div>
            </div>
        </form>
    </main>

    <?php render('footer'); ?>

    <script src="js/passwordToggle.js"></script>
    <script src="js/buttonLoading.js"></script>
</body>

</html>
