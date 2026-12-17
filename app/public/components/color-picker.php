<?php
/**
 * color-picker.php — main colour of a piece (Figma color-picker 14:1372, states closed/open),
 * used by addItem.php and editItem.php. Behaviour in js/colorPicker.js.
 *
 * Closed: a tall box filled with the chosen colour (accessible name "Changer la couleur").
 * Tapping it grows the box into the saturation/brightness area, and unfolds the hue
 * slider and the "Choisir cette couleur" button, which folds everything back.
 * The swatch and the area share the same box (stacked in one grid cell), so the
 * colour seems to turn into the picker.
 * Rendered closed: the area is a <canvas> drawn by JavaScript, so without JS
 * there is nothing to pick from anyway.
 *
 * The saturation/brightness limits come from LIMITS (constants.php) and reach
 * colorPicker.js through the data-* attributes below, so PHP validation and
 * the picker always share the same range.
 *
 * $data keys (all required, from the form or the item being edited):
 *   - hue        (int|string) 0–360.
 *   - saturation (int|string) 0–100.
 *   - brightness (int|string) 0–100.
 *
 * Example: render('color-picker', ['hue' => $hue, 'saturation' => $saturation, 'brightness' => $brightness]);
 *
 * The title has a "?" button (components/hint.php): the page must also
 * render('hint-dialog') and load js/hint.js.
 *
 * CSS: .dv-color-picker in css/components.css.
 */
global $t;
?>
<div class="dv-color-picker" id="color-picker"
    data-saturation-min="<?= LIMITS['s'][0] ?>" data-saturation-max="<?= LIMITS['s'][1] ?>"
    data-brightness-min="<?= LIMITS['v'][0] ?>" data-brightness-max="<?= LIMITS['v'][1] ?>">
    <?php // The id sits on the <span>, not the <p>: the swatch's description stays
          // "Couleur principale" and does not also read the "?" button. ?>
    <p class="title">
        <span id="color-title"><?= htmlspecialchars($t['color']) ?></span>
        <?php render('hint', ['title' => $t['color'], 'text' => $t['hint_color']]); ?>
    </p>
    <div class="box">
        <?php // TODO: Figma asks for a human-readable colour name ("Bleu clair") as the accessible
              // name of the button. There is no colour naming yet, so it reads "Changer la couleur". ?>
        <button type="button" class="swatch" id="color-toggle" aria-label="<?= htmlspecialchars($t['color_change']) ?>"
            aria-describedby="color-title" aria-expanded="false" aria-controls="zone color-controls"></button>
        <?php // `inert` keeps the folded parts out of the tab order and screen readers. ?>
        <div class="zone" id="zone" inert>
            <canvas id="carre" width="320" height="160"></canvas>
            <div class="rond" id="rond"></div>
        </div>
    </div>
    <div class="controls" id="color-controls" inert>
        <div>
            <?php // min/max in the HTML: without them the browser caps the value at 100 before colorPicker.js runs. ?>
            <input type="range" class="hue" id="h" name="hue" min="<?= LIMITS['h'][0] ?>" max="<?= LIMITS['h'][1] ?>" value="<?= htmlspecialchars((string) $hue) ?>" aria-label="<?= htmlspecialchars($t['color_hue']) ?>">
            <button type="button" class="dv-button secondary md" id="color-confirm"><?= htmlspecialchars($t['color_confirm']) ?></button>
        </div>
    </div>
    <input type="hidden" id="s" name="saturation" value="<?= htmlspecialchars((string) $saturation) ?>">
    <input type="hidden" id="v" name="brightness" value="<?= htmlspecialchars((string) $brightness) ?>">
</div>
