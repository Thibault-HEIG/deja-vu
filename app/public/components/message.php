<?php
/**
 * message.php — status message (Figma "status-message"): a round icon badge,
 * a title and the list of messages. Rendered by Message::display().
 *
 * $data keys (all required):
 *   - type     (string)   'error', 'warning', 'information' or 'success'.
 *   - title    (string)   Translation key of the title.
 *   - messages (string[]) Translation keys of the messages.
 *
 * Example:
 *   (new Message('error', ['err_email_invalid'], 'form_has_errors'))->display();
 *
 * CSS: .dv-status-message in css/components.css.
 */
global $t;

// Icon of each type (files in img/icons/)
$icons = ['error' => 'close', 'success' => 'check', 'warning' => 'warning', 'information' => 'information'];

// role="alert" makes screen readers read errors right away
$role = $type === 'error' ? 'alert' : 'status';
?>
<div class="dv-status-message <?= htmlspecialchars($type) ?>" role="<?= $role ?>">
    <span class="dv-status-message-badge"><?= renderIcon($icons[$type]) ?></span>
    <div class="dv-status-message-copy">
        <p class="dv-status-message-title"><?= htmlspecialchars($t[$title]) ?></p>
        <ul>
            <?php foreach ($messages as $messageKey) { ?>
                <?php
                // Not a key: probably the text of a technical exception (SQL...).
                // It goes to the server log, visitors only see a general message.
                if (!isset($t[$messageKey])) {
                    error_log('Untranslated message: ' . $messageKey);
                    $messageKey = 'err_unknown';
                }
                ?>
                <li><?= htmlspecialchars($t[$messageKey]) ?></li>
            <?php } ?>
        </ul>
    </div>
</div>
