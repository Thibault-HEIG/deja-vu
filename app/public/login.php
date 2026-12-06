<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/repositories/UserRepository.php';
require_once __DIR__ . '/../src/ErrorHandler.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

session_start();

// Si l'utilisateur est déjà connecté, le rediriger vers l'accueil
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}


$t = getTranslations();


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
    <main>
        <h1><?= $t['login_title'] ?></h1>

        <?php ErrorHandler::displayErrors($errors); ?>

        <form method="post">
            <label for="email"><?= $t['email'] ?></label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required autofocus>

            <label for="password"><?= $t['password'] ?></label>
            <input type="password" id="password" name="password" required>

            <button type="submit"><?= $t['btn_login'] ?></button>
        </form>

        <p><?= $t['no_account'] ?> <a href="register.php"><?= $t['register_link'] ?></a></p>
    </main>
    <?php render('footer'); ?>
</body>

</html>
