<?php

/**
 * Email footer partial: closes the white card opened by partials/header.php,
 * then adds the legal links and the project credit below it.
 *
 * Receives these variables from Email::renderTemplate():
 *   array  $t       translations of the recipient's language
 *   string $appUrl  public URL of the app, with trailing slash (APP_URL)
 */
?>
</td>
</tr>
<tr>
    <td align="center" style="padding:24px 16px 0;font-family:'DM Sans',Arial,Helvetica,sans-serif;font-size:12px;line-height:18px;color:#71665a;">
        <p style="margin:0 0 12px;">
            <?= htmlspecialchars($t['email_footer_reason']) ?>
        </p>
        <p style="margin:0 0 12px;">
            <a href="<?= htmlspecialchars($appUrl . 'privacy.php') ?>" style="color:#71665a;text-decoration:underline;"><?= htmlspecialchars($t['privacy_title']) ?></a>
            &nbsp;·&nbsp;
            <a href="<?= htmlspecialchars($appUrl . 'terms.php') ?>" style="color:#71665a;text-decoration:underline;"><?= htmlspecialchars($t['terms_title']) ?></a>
        </p>
        <p style="margin:0;">© <a href="https://www.linkedin.com/in/loana-babey/">Loana Babey</a> &amp; <a href="https://www.linkedin.com/in/thibault-moret-marketing-communication-ai/">Thibault Moret</a>
            <?= htmlspecialchars($t['footer_project']) ?> HEIG-VD
        </p>
    </td>
</tr>
</table>
</td>
</tr>
</table>
</body>

</html>
