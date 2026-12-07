<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/utilsFunctions.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';


session_start();


$t = setAndGetTranslations();


$errors = [];
$success = '';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validation des données
    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $errors[] = $t['err_register_empty'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = $t['err_email_invalid'];
    } elseif ($password !== $confirmPassword) {
        $errors[] = $t['err_password_match'];
    } elseif (strlen($password) < 8) {
        $errors[] = $t['err_password_length'];
    } else {
        $userRepo = new UserRepository();


        if ($userRepo->getByEmail($email)) {
            $errors[] = $t['err_email_taken'];
        } else {
            // Hacher le mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insérer le nouvel utilisateur
            $userId = $userRepo->insert(new User($name, $email, $hashedPassword));
            $user = $userRepo->getById($userId);

            $success = $t['register_success'];
            $name = '';
            $email = '';

            $_SESSION['user_id'] = $user->getId();
            $_SESSION['username'] = $user->getName();
            $_SESSION['role'] = $user->getRole();
            
            verifyLogin(); // Connecte automatiquement l'utilisateur après l'inscription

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
    <main>
        <h1><?= $t['register_title'] ?></h1>

        <?php errorHandler($errors); ?>

        <?php if ($success) { ?>
            <p><?= htmlspecialchars($success) ?> <a href="login.php"><?= $t['register_success_link'] ?></a></p>
        <?php } ?>

        <form method="post">
            <label for="name"><?= $t['name'] ?></label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>" required autofocus>

            <label for="email"><?= $t['email'] ?></label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

            <label for="password"><?= $t['password_hint'] ?></label>
            <input type="password" id="password" name="password" required minlength="8">

            <label for="confirm_password"><?= $t['confirm_password'] ?></label>
            <input type="password" id="confirm_password" name="confirm_password" required minlength="8">

            <button type="submit"><?= $t['btn_register'] ?></button>
        </form>

        <p><?= $t['already_account'] ?> <a href="login.php"><?= $t['login_link'] ?></a></p>
    </main>
    <?php render('footer'); ?>
</body>

</html>
