<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';
require_once __DIR__ . '/../src/utilsFunctions.php';


session_start();


$t = setAndGetTranslations();

// Vérifie si l'utilisateur est authentifié
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    // Redirige vers la page de connexion si l'utilisateur n'est pas authentifié
    header('Location: login.php');
    exit();
}

// Vide les données de la session
$_SESSION = [];
// Détruit la session
session_destroy();
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['logout_title'], 'description' => $t['site_description']]); ?>

<body>
    <main>
        <h1><?= $t['logout_title'] ?></h1>

        <p><?= $t['logout_message'] ?></p>

        <p><a href="login.php"><?= $t['login_again'] ?></a></p>
    </main>
    <?php render('footer'); ?>
</body>

</html>
