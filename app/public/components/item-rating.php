<?php
/**
 * Item rating — interactive five-heart score for forms (Figma "item-rating",
 * node 10:952, used on 06 Ajouter une pièce · "Préférence").
 *
 * Five native radio buttons (value 1..5), each with a 44px <label> showing a
 * heart. Keyboard works natively (Tab, then arrow keys). js/itemRating.js adds
 * "slide your finger across the hearts" on touch screens: load it at the bottom
 * of the page with <script src="js/itemRating.js"></script>.
 *
 * Usage:
 *   render('item-rating', ['value' => $rate]);
 *
 * $data keys (all optional):
 * - 'name'     (string) Name of the radio group sent with the form. Default: 'rate'.
 * - 'value'    (int)    Checked score 1..5; 0 means "not rated yet". Default: 0.
 * - 'legend'   (string) Visible group label. Default: $t['rating_legend'].
 * - 'required' (bool)   Adds `required` to the radios. Default: true.
 * - 'disabled' (bool)   Disables the whole group. Default: false.
 *
 * The legend has a "?" button (components/hint.php): the page must also
 * render('hint-dialog') and load js/hint.js.
 */
global $t;

$name = $name ?? 'rate';
$value = (int) ($value ?? 0);
$legend = $legend ?? $t['rating_legend'];
$required = $required ?? true;
$disabled = $disabled ?? false;
?>
<fieldset class="dv-item-rating"<?= $disabled ? ' disabled' : '' ?>>
    <legend>
        <?= htmlspecialchars($legend) ?>
        <?php render('hint', ['title' => $legend, 'text' => $t['hint_rating']]); ?>
    </legend>
    <div class="hearts">
        <?php for ($i = 1; $i <= 5; $i++) { ?>
            <?php $inputId = $name . '-' . $i; ?>
            <input type="radio" id="<?= htmlspecialchars($inputId) ?>" name="<?= htmlspecialchars($name) ?>" value="<?= $i ?>"<?= $value === $i ? ' checked' : '' ?><?= $required ? ' required' : '' ?>>
            <label for="<?= htmlspecialchars($inputId) ?>">
                <?= renderIcon('heart') ?>
                <span class="sr-only"><?= htmlspecialchars(sprintf($t['rating_option'], $i)) ?></span>
            </label>
        <?php } ?>
    </div>
</fieldset>
