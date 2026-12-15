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

            // E-mail de bienvenue, dans la langue de l'utilisateur
            $subject = sprintf($t['register_email_subject'], $user->getName());
            $greeting = sprintf($t['register_email_greeting'], $user->getName());
            $htmlBody = '<h1>' . htmlspecialchars($greeting) . '</h1>'
                . '<p>' . htmlspecialchars($t['register_email_body']) . '</p>';
            $textBody = $greeting . ' ' . $t['register_email_body'];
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
    <main>
        <h1><?= $t['register_title'] ?></h1>

        <?php (new Message('error', $errors))->display(); ?>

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
