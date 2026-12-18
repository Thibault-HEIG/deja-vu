<?php
/**
 * Welcome email, sent once after registration (see WelcomeEmail).
 *
 * Rendered by Email::renderTemplate(). On top of the variables listed in
 * partials/header.php, it expects:
 *   string $ctaUrl  absolute link of the button (add the first item)
 */
include __DIR__ . '/partials/header.php';
?>
<h1 style="margin:0 0 12px;font-family:'Cormorant Garamond',Georgia,serif;font-size:32px;line-height:38px;font-weight:500;color:#282118;">
    <?= htmlspecialchars($title) ?>
</h1>
<p style="margin:0 0 24px;font-size:16px;line-height:24px;color:#71665a;">
    <?= htmlspecialchars($t['welcome_email_intro']) ?>
</p>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 32px;">
    <?php foreach ($t['welcome_email_steps'] as $index => $step) { ?>
        <tr>
            <td width="40" valign="top" style="padding:0 12px 16px 0;">
                <div style="width:32px;height:32px;border:1px solid #282118;border-radius:999px;background-color:#b9caf8;font-size:14px;line-height:32px;font-weight:600;text-align:center;color:#282118;">
                    <?= $index + 1 ?>
                </div>
            </td>
            <td valign="top" style="padding:0 0 16px;">
                <p style="margin:0 0 4px;font-size:16px;line-height:22px;font-weight:600;color:#282118;">
                    <?= htmlspecialchars($step['title']) ?>
                </p>
                <p style="margin:0;font-size:14px;line-height:20px;color:#71665a;">
                    <?= htmlspecialchars($step['text']) ?>
                </p>
            </td>
        </tr>
    <?php } ?>
</table>

<!-- Button: a link styled as the .dv-button.primary of components.css (offset border included) -->
<a href="<?= htmlspecialchars($ctaUrl) ?>" style="display:block;padding:12px 16px;border:1px solid #282118;border-right-width:4px;border-bottom-width:4px;border-radius:999px;background-color:#b9caf8;color:#282118;font-size:16px;line-height:22px;font-weight:600;text-align:center;text-decoration:none;">
    <?= htmlspecialchars($t['welcome_email_button']) ?>
</a>

<p style="margin:32px 0 0;font-size:16px;line-height:24px;color:#282118;">
    <?= htmlspecialchars($t['welcome_email_signoff']) ?><br>
    <span style="font-family:'Cormorant Garamond',Georgia,serif;font-size:22px;line-height:30px;font-style:italic;">
        <?= htmlspecialchars($t['welcome_email_signature']) ?>
    </span>
</p>
<?php include __DIR__ . '/partials/footer.php'; ?>
