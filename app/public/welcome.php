<?php
require_once __DIR__ . '/../src/i18n/translationsLoader.php';
require_once __DIR__ . '/../src/renderer.php';

$t = setAndGetTranslations();
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => 'welcome-title', 'description' => 'welcome-description']); ?>

<body>
    <main>
        <h1>welcome_title</h1>
        <p>welcome_subtitle</p>
        <div>
            <a href="demo/demo-index.php" class="button">Démo</a>
            <a href="register.php" class="button">Register</a>
            <a href="login.php" class="button">Login</a>
        </div>
    </main>
</body>

</html>
