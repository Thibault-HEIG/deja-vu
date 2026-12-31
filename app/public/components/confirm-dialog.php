<?php
/**
 * confirm-dialog.php — modal confirmation (Figma "confirm-dialog" 110:2867).
 *
 * A native <dialog>: js/confirmDialog.js opens it with showModal() when a button
 * with data-dialog="<id>" is clicked. Without JavaScript, that button keeps its
 * normal behaviour (e.g. it submits the form directly).
 *
 * Figma variants:
 *   - logout (tone default): primary confirm button + "Annuler".
 *   - account-empty / account-ready / account-error (destructive): password field,
 *     the red confirm button stays disabled until a password is typed.
 *   - garment (destructive): 72px photo of the piece.
 *
 * $data keys:
 *   - id           (string)  Required. id of the <dialog> (used by data-dialog="...").
 *   - title        (string)  Required. Heading (h2).
 *   - text         (string)  Required. Short explanation under the heading.
 *   - confirmLabel (string)  Required. Text of the confirm button.
 *   - confirmName  (string)  Required. `name` of the confirm button, read by the PHP page
 *                            ($_POST['logout'], $_POST['delete_item']...).
 *   - destructive  (bool)    Red tertiary confirm button. Default: false (primary button).
 *   - formId       (string)  Submit another form of the page (the dialog then has no
 *                            <form> of its own; the confirm button uses form="..."). Default: ''.
 *   - imageUrl     (string)  Photo of the piece (garment variant). Default: ''.
 *   - password     (bool)    Adds a password field (account variants). Default: false.
 *   - error        (string)  Translation key of the error under the password field (account-error). When set,
 *                            the dialog opens by itself on page load. Default: ''.
 *
 * Example:
 *   render('confirm-dialog', [
 *       'id' => 'logout-dialog', 'title' => $t['logout_dialog_title'], 'text' => $t['logout_dialog_text'],
 *       'confirmLabel' => $t['logout'], 'confirmName' => 'logout',
 *   ]);
 *
 * CSS: .dv-confirm-dialog in css/components.css.
 */
global $t;

$destructive = $destructive ?? false;
$formId      = $formId ?? '';
$imageUrl    = $imageUrl ?? '';
$password    = $password ?? false;
$error       = $error ?? '';

$titleId = $id . '-title';
$passwordId = $id . '-password';
$errorId = $id . '-error';

// The dialog has its own form, unless it confirms another form of the page.
$wrapperTag = $formId === '' ? 'form' : 'div';
?>
<dialog class="dv-confirm-dialog" id="<?= htmlspecialchars($id) ?>" aria-labelledby="<?= htmlspecialchars($titleId) ?>" <?= $error !== '' ? 'data-open-on-load' : '' ?>>
    <<?= $wrapperTag ?> class="content" <?= $formId === '' ? 'method="post"' : '' ?>>
        <div class="intro">
            <h2 id="<?= htmlspecialchars($titleId) ?>"><?= htmlspecialchars($title) ?></h2>
            <p><?= htmlspecialchars($text) ?></p>
        </div>

        <?php if ($imageUrl !== '') { ?>
            <img class="photo" src="<?= htmlspecialchars($imageUrl) ?>" alt="" width="72" height="72">
        <?php } ?>

        <?php if ($password) { ?>
            <div class="dv-field">
                <label for="<?= htmlspecialchars($passwordId) ?>"><?= htmlspecialchars($t['password']) ?></label>
                <div class="dv-password-field">
                    <input type="password" id="<?= htmlspecialchars($passwordId) ?>" name="password"
                        placeholder="<?= htmlspecialchars($t['password']) ?>" autocomplete="current-password" required
                        <?= $error !== '' ? 'aria-invalid="true" aria-describedby="' . htmlspecialchars($errorId) . '"' : '' ?>>
                    <button type="button" class="dv-password-toggle" aria-controls="<?= htmlspecialchars($passwordId) ?>" aria-pressed="false" data-label-show="<?= htmlspecialchars($t['password_show']) ?>" data-label-hide="<?= htmlspecialchars($t['password_hide']) ?>" hidden><?= htmlspecialchars($t['password_show']) ?></button>
                </div>
                <?php if ($error !== '') { ?>
                    <p class="dv-field-error" id="<?= htmlspecialchars($errorId) ?>"><?= htmlspecialchars($t[$error]) ?></p>
                <?php } ?>
            </div>
        <?php } ?>

        <div class="actions">
            <button type="submit" name="<?= htmlspecialchars($confirmName) ?>"
                class="dv-button <?= $destructive ? 'tertiary destructive' : 'primary' ?>"
                <?= $formId !== '' ? 'form="' . htmlspecialchars($formId) . '" formnovalidate' : '' ?>
                <?= $password ? 'disabled data-requires-password' : '' ?>>
                <?= htmlspecialchars($confirmLabel) ?>
            </button>
            <button type="button" class="dv-button tertiary" data-dialog-close><?= htmlspecialchars($t['nav_cancel']) ?></button>
        </div>
    </<?= $wrapperTag ?>>
</dialog>
