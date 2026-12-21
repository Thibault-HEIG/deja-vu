<?php
/**
 * Password reset email, sent from forgotPassword.php (see ResetPasswordEmail).
 *
 * Rendered by Email::renderTemplate(). On top of the variables listed in
 * partials/header.php, it expects:
 *   string $greeting  "Hi <name>," in the recipient's language
 *   string $resetUrl  absolute link to resetPassword.php?token=...
 */
include __DIR__ . '/partials/header.php';
?>
<h1 style="margin:0 0 12px;font-family:'Cormorant Garamond',Georgia,serif;font-size:32px;line-height:38px;font-weight:500;color:#282118;">
    <?= htmlspecialchars($title) ?>
</h1>
<p style="margin:0 0 8px;font-size:16px;line-height:24px;color:#282118;">
    <?= htmlspecialchars($greeting) ?>
</p>
<p style="margin:0 0 24px;font-size:16px;line-height:24px;color:#71665a;">
    <?= htmlspecialchars($t['reset_email_intro']) ?>
</p>

<!-- Button: a link styled as the .dv-button.primary of components.css (offset border included) -->
<a href="<?= htmlspecialchars($resetUrl) ?>" style="display:block;padding:12px 16px;border:1px solid #282118;border-right-width:4px;border-bottom-width:4px;border-radius:999px;background-color:#b9caf8;color:#282118;font-size:16px;line-height:22px;font-weight:600;text-align:center;text-decoration:none;">
    <?= htmlspecialchars($t['reset_email_button']) ?>
</a>

<p style="margin:24px 0;padding:12px 16px;border-radius:16px;background-color:#edf2ff;font-size:14px;line-height:20px;color:#282118;">
    <?= htmlspecialchars($t['reset_email_expiry']) ?>
</p>

<p style="margin:0 0 4px;font-size:12px;line-height:18px;color:#71665a;">
    <?= htmlspecialchars($t['reset_email_fallback']) ?>
</p>
<!-- word-break: a long token would otherwise widen the card on mobile -->
<p style="margin:0 0 24px;font-size:12px;line-height:18px;word-break:break-all;">
    <a href="<?= htmlspecialchars($resetUrl) ?>" style="color:#282118;text-decoration:underline;"><?= htmlspecialchars($resetUrl) ?></a>
</p>

<p style="margin:0;padding:16px 0 0;border-top:1px solid #fff4e7;font-size:12px;line-height:18px;color:#71665a;">
    <?= htmlspecialchars($t['reset_email_ignore']) ?>
</p>
<?php include __DIR__ . '/partials/footer.php'; ?>
