<?php
/**
 * color-picker.php — colour of a piece (Figma color-picker 14:1372, states closed/open),
 * used by addItem.php and editItem.php. Behaviour in js/colorPicker.js.
 *
 * Closed: only the large swatch. Tapping it opens the saturation/brightness area,
 * the hue slider and "Choisir cette couleur", which closes it again.
 * The page renders it open: colorPicker.js closes it on load, so the picker
 * still works without JavaScript.
 *
 * $data keys (all required, from the form or the item being edited):
 *   - hue        (int|string) 0–360.
 *   - saturation (int|string) 0–100.
 *   - brightness (int|string) 0–100.
 *
 * Example: render('color-picker', ['hue' => $hue, 'saturation' => $saturation, 'brightness' => $brightness]);
 *
 * CSS: .dv-color-picker in css/components.css.
 */
global $t;
?>
<div class="dv-color-picker">
    <p class="title" id="color-title"><?= htmlspecialchars($t['color']) ?></p>
    <?php // TODO: Figma asks for a human-readable colour name ("Bleu clair") as the accessible
          // name of the swatch. There is no colour naming yet, so it reads "Changer la couleur". ?>
    <button type="button" class="swatch" id="apercu" aria-label="<?= htmlspecialchars($t['color_change']) ?>"
        aria-expanded="true" aria-controls="color-controls"></button>
    <div class="controls" id="color-controls">
        <div class="zone" id="zone">
            <canvas id="carre" width="260" height="260"></canvas>
            <div class="rond" id="rond"></div>
        </div>
        <?php // min/max in the HTML: without them the browser caps the value at 100 before colorPicker.js runs. ?>
        <input type="range" class="hue" id="h" name="hue" min="0" max="360" value="<?= htmlspecialchars((string) $hue) ?>" aria-label="<?= htmlspecialchars($t['color_hue']) ?>">
        <button type="button" class="dv-button primary" id="color-confirm"><?= htmlspecialchars($t['color_confirm']) ?></button>
    </div>
    <input type="hidden" id="s" name="saturation" value="<?= htmlspecialchars((string) $saturation) ?>">
    <input type="hidden" id="v" name="brightness" value="<?= htmlspecialchars((string) $brightness) ?>">
</div>
