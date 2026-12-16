<?php
/**
 * passwordResetEmail.php — e-mail "Réinitialise ton mot de passe"
 * (Figma "E-mail · Réinitialisation du mot de passe" 110:2732).
 *
 * Returns the three parts sendMail() needs: ['subject' => ..., 'html' => ..., 'text' => ...].
 *
 * Why inline styles here (and only here): e-mail clients (Gmail, Outlook...) drop
 * <link> stylesheets and most <style> blocks, so every rule must sit on its element.
 * The colours are the hex values of the --dv-* tokens of theme.css, because CSS
 * variables do not work in e-mails either. Layout uses a <table>, the only layout
 * that Outlook renders reliably.
 *
 * @param string $resetUrl Absolute link to resetPassword.php?token=...
 * @param string $logoUrl  Absolute link to the logo. Must be a PNG: most e-mail
 *                         clients do not show SVG images.
 *
 * Example (TODO: called by forgotPassword.php once the token back-end exists):
 *   $email = getPasswordResetEmail($resetUrl, $logoUrl);
 *   sendMail($user->getEmail(), $email['subject'], $email['html'], $email['text']);
 */
function getPasswordResetEmail(string $resetUrl, string $logoUrl): array {
    global $t;

    $subject = $t['reset_email_subject'];
    $url = htmlspecialchars($resetUrl);
    $logo = htmlspecialchars($logoUrl);

    $html = '<!DOCTYPE html><html lang="' . htmlspecialchars($t['lang']) . '"><body style="margin:0;padding:0;background-color:#fff4e7;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#fff4e7;">'
        . '<tr><td align="center" style="padding:32px 16px;">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background-color:#ffffff;border-radius:24px;">'
        . '<tr><td style="padding:32px 24px;font-family:\'DM Sans\',Arial,sans-serif;color:#282118;">'
        . '<img src="' . $logo . '" alt="Déjà-vu" width="127" height="69" style="display:block;margin-bottom:24px;border:0;">'
        . '<h1 style="margin:0 0 8px;font-family:\'Cormorant Garamond\',Georgia,serif;font-size:32px;line-height:38px;font-weight:500;">' . htmlspecialchars($subject) . '</h1>'
        . '<p style="margin:0 0 24px;font-size:16px;line-height:24px;color:#71665a;">' . htmlspecialchars($t['reset_email_intro']) . '</p>'
        . '<a href="' . $url . '" style="display:block;padding:12px 16px;border:1px solid #282118;border-right-width:4px;border-bottom-width:4px;border-radius:999px;background-color:#b9caf8;color:#282118;font-size:14px;line-height:20px;font-weight:600;text-align:center;text-decoration:none;">'
        . htmlspecialchars($t['reset_email_button']) . '</a>'
        . '<p style="margin:24px 0 0;font-size:12px;line-height:18px;color:#71665a;">' . htmlspecialchars($t['reset_email_ignore']) . '</p>'
        . '</td></tr></table>'
        . '</td></tr></table></body></html>';

    // Plain-text version for clients that do not show HTML
    $text = $subject . "\n\n" . $t['reset_email_intro'] . "\n\n" . $resetUrl . "\n\n" . $t['reset_email_ignore'];

    return ['subject' => $subject, 'html' => $html, 'text' => $text];
}
