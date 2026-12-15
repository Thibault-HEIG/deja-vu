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

            // Email - TODO : edit translations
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
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['register_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'welcome.php', 'logoHref' => 'welcome.php']); ?>

    <main class="dv-container auth-page">
        <?php (new Message('error', $errors))->display(); ?>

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
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="<?= htmlspecialchars($t['email_placeholder']) ?>" autocomplete="email" required>
                </div>

                <div class="dv-field">
                    <label for="password"><?= htmlspecialchars($t['password']) ?></label>
                    <div class="dv-password-field">
                        <input type="password" id="password" name="password" placeholder="<?= htmlspecialchars($t['password_placeholder']) ?>" autocomplete="new-password" required minlength="8">
                        <button type="button" class="dv-password-toggle" aria-controls="password" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                    </div>
                </div>

                <?php // TODO: Figma (03 · Inscription) has no "confirm password" field; kept because getPasswordInputErrors() checks it. ?>
                <div class="dv-field">
                    <label for="confirm_password"><?= htmlspecialchars($t['confirm_password']) ?></label>
                    <div class="dv-password-field">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="<?= htmlspecialchars($t['password_placeholder']) ?>" autocomplete="new-password" required minlength="8">
                        <button type="button" class="dv-password-toggle" aria-controls="confirm_password" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                    </div>
                </div>
            </div>

            <?php // TODO: consent is not saved (no back-end, no terms/privacy pages yet). "required" only blocks the form in the browser. ?>
            <label class="dv-checkbox">
                <input type="checkbox" name="consent" required>
                <span><?= htmlspecialchars($t['register_consent']) ?></span>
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
</body>

</html>
