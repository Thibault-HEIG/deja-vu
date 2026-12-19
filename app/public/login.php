<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

session_start();

// Si l'utilisateur est déjà connecté, le rediriger vers l'accueil
if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? 'demo') !== 'demo') {
    header('Location: index.php');
    exit();
}

$t = setAndGetTranslations();

$errors = [];

$email = $_POST['email'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    // Validation des données
    if (empty($email) || empty($password)) {
        $errors[] = $t['err_login_empty'];
    } else {
        // Récupérer l'utilisateur de la base de données
        $userRepo = new UserRepository();
        $user = $userRepo->getByEmail($email);

        // Vérifier le mot de passe
        if ($user && password_verify($password, $user->getPassword())) {
            // Authentification réussie : stocker les informations dans la session
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['username'] = $user->getName();
            $_SESSION['role'] = $user->getRole();

            // Rediriger vers la page d'accueil
            header('Location: index.php');
            exit();
        } else {
            // Authentification échouée
            $errors[] = $t['err_login_invalid'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['login_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu', ['backHref' => 'welcome.php', 'logoHref' => 'welcome.php']); ?>

    <main class="dv-container auth-page">
        <?php (new Message('error', $errors, $t['form_has_errors']))->display(); ?>

        <form class="dv-auth-box" method="post">
            <div class="dv-auth-box-intro">
                <h1><?= htmlspecialchars($t['login_title']) ?></h1>
            </div>

            <div class="dv-auth-box-fields">
                <div class="dv-field">
                    <label for="email"><?= htmlspecialchars($t['email']) ?></label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="<?= htmlspecialchars($t['email_placeholder']) ?>" autocomplete="email" required autofocus>
                </div>

                <div class="dv-field">
                    <label for="password"><?= htmlspecialchars($t['password']) ?></label>
                    <div class="dv-password-field">
                        <input type="password" id="password" name="password" placeholder="<?= htmlspecialchars($t['password_placeholder']) ?>" autocomplete="current-password" required>
                        <button type="button" class="dv-password-toggle" aria-controls="password" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                    </div>
                </div>
            </div>

            <a class="dv-auth-box-link" href="forgotPassword.php"><?= htmlspecialchars($t['login_forgot_password']) ?></a>

            <div class="dv-auth-box-actions">
                <button class="dv-button primary" type="submit" data-label-loading="<?= htmlspecialchars($t['login_sending']) ?>"><?= htmlspecialchars($t['btn_login']) ?></button>
                <div class="dv-auth-box-secondary">
                    <a class="dv-button tertiary" href="register.php"><?= htmlspecialchars($t['register_link']) ?></a>
                </div>
            </div>
        </form>
    </main>

    <?php render('footer'); ?>

    <script src="js/passwordToggle.js"></script>
    <script src="js/buttonLoading.js"></script>
</body>

</html>
