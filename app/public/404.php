<?php
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/i18n/translationsLoader.php';

$t = setAndGetTranslations();

// Page introuvable : code 404 Not Found (pas besoin d'être connecté).
// index.php renvoie vers welcome.php si personne n'est connecté.
http_response_code(404);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['not_found_page_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu'); ?>

    <main class="dv-container error-page">
        <div class="error-illustration">
            <img src="img/illustrations/lost-sock.svg" alt="" width="302" height="228">
        </div>

        <div class="dv-page-heading display">
            <p class="eyebrow"><?= htmlspecialchars($t['not_found_eyebrow']) ?></p>
            <h1><?= htmlspecialchars($t['not_found_title']) ?></h1>
            <p><?= htmlspecialchars($t['not_found_text']) ?></p>
        </div>

        <div class="error-actions">
            <a class="dv-button secondary" href="index.php"><?= htmlspecialchars($t['error_back_home']) ?></a>
        </div>
    </main>

    <?php render('footer'); ?>
</body>

</html>
