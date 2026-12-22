<?php
/**
 * 500.php — technical failure. Displayed by src/errorHandler.php in place of the page
 * that failed. It must not use the database, which may be the cause of the failure.
 */
require_once __DIR__ . '/../src/renderer.php';
require_once __DIR__ . '/../src/autoLoader.php';

$t = Translator::setAndGetTranslations();

http_response_code(500);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<?php render('head', ['title' => $t['server_error_page_title'], 'description' => $t['site_description']]); ?>

<body>
    <?php render('top-menu'); ?>

    <main class="dv-container error-page">
        <div class="error-illustration">
            <img src="img/illustrations/lost-sock.svg" alt="" width="302" height="228">
        </div>

        <div class="dv-page-heading display">
            <p class="eyebrow"><?= htmlspecialchars($t['server_error_eyebrow']) ?></p>
            <h1><?= htmlspecialchars($t['server_error_title']) ?></h1>
            <p><?= htmlspecialchars($t['server_error_text']) ?></p>
        </div>

        <div class="error-actions">
            <a class="dv-button secondary" href="index.php"><?= htmlspecialchars($t['error_back_home']) ?></a>
        </div>
    </main>

    <?php render('footer'); ?>
</body>

</html>
