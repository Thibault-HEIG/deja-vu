<?php
/**
 * hint-dialog.php — the single dialog that shows the hint of the tapped
 * "?" button (components/hint.php). Render it once per page, outside any form.
 *
 * Same look as the confirm dialog (.dv-confirm-dialog), with one button.
 * The heading and text are empty here: js/hint.js fills them on each opening.
 *
 * "Compris" sits in a <form method="dialog">: submitting such a form closes the
 * dialog natively, without JavaScript and without sending anything to the server.
 *
 * No $data keys.
 */
global $t;
?>
<dialog class="dv-confirm-dialog" id="hint-dialog" aria-labelledby="hint-dialog-title" aria-describedby="hint-dialog-text">
    <form class="content" method="dialog">
        <div class="intro">
            <h2 id="hint-dialog-title"></h2>
            <p id="hint-dialog-text"></p>
        </div>
        <div class="actions">
            <button type="submit" class="dv-button primary"><?= htmlspecialchars($t['hint_close']) ?></button>
        </div>
    </form>
</dialog>
