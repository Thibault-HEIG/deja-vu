<?php
/**
 * Email header partial: opens the document, the cream background and the white card.
 * Always paired with partials/footer.php, which closes what this file opens.
 *
 * Why inline styles here (and only in emails): Gmail, Outlook & co. drop <link>
 * stylesheets and many <style> rules, so each rule must sit on its own element.
 * Colours are the hex values of the --dv-* tokens of theme.css, because email
 * clients do not support CSS variables. Layout uses <table>, the only layout that
 * Outlook desktop renders reliably.
 *
 * Receives these variables from Email::renderTemplate():
 *   array  $t          translations of the recipient's language
 *   string $appUrl     public URL of the app, with trailing slash (APP_URL)
 *   string $title      document title, also shown as heading by the template
 *   string $preheader  preview line shown after the subject in the inbox list
 */
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($t['lang']) ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title><?= htmlspecialchars($title) ?></title>
    <!-- Only Apple Mail and iOS load web fonts; other clients use the fallbacks of each font-family -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500&family=DM+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>

<body style="margin:0;padding:0;background-color:#fff4e7;">
    <!-- Preheader: hidden in the email, but shown by inboxes next to the subject -->
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#fff4e7;">
        <?= htmlspecialchars($preheader) ?>
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#fff4e7;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:480px;">
                    <tr>
                        <td align="center" style="padding:0 0 24px;">
                            <a href="<?= htmlspecialchars($appUrl . 'welcome.php') ?>" style="text-decoration:none;">
                                <!-- PNG and not SVG: most email clients do not display SVG images -->
                                <img src="<?= htmlspecialchars($appUrl . 'img/logo_email.png') ?>" alt="<?= htmlspecialchars($t['email_logo_alt']) ?>"
                                    width="127" height="69" style="display:block;border:0;outline:none;color:#95a3fd;font-family:Georgia,serif;font-size:28px;">
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 24px;background-color:#ffffff;border:1px solid #282118;border-radius:24px;font-family:'DM Sans',Arial,Helvetica,sans-serif;color:#282118;">
