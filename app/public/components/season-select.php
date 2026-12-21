<?php
/**
 * season-select.php — season radio group (Figma season-select 14:1207).
 *
 * Two Figma modes:
 *   - preference (generateOutfit.php): optional, "Saison de préférence".
 *   - adapted (addItem.php, editItem.php): required, "Saison adaptée", plus a
 *     centred "Toutes saisons" button.
 *
 * The seasons come from the database, in their display order (id): one card each
 * (weather icon, name, temperature band), except "Toutes saisons",
 * which is the button below the cards. Only ONE season can be chosen: they are
 * native <input type="radio">, so the keyboard (arrow keys) works for free.
 *
 * $data keys (all optional except `seasons`):
 *   - seasons    (Season[]) List from SeasonRepository::getAll().
 *   - selectedId (int|null) Id of the checked season. Default: null (none checked).
 *   - name       (string)   Name of the radio inputs sent with the form. Default: 'season_id'.
 *   - legend     (string)   Group title. Default: $t['season_preference'].
 *   - optional   (bool)     Shows the "Optionnel" hint under the legend. Default: false.
 *   - required   (bool)     Adds `required` to the radios. Default: false.
 *   - allSeasons (bool)     "adapted" mode: adds the "Toutes saisons" choice and
 *                           uses $t['season_adapted'] as default legend. Default: false.
 *   - hint       (string)   Text of the "?" button next to the legend (components/hint.php).
 *                           Default: $t['hint_season_adapted'] or $t['hint_season_preference'].
 *                           The page must render('hint-dialog') and load js/hint.js.
 *
 * Example:
 *   render('season-select', ['seasons' => $seasons, 'selectedId' => $season_id, 'required' => true, 'allSeasons' => true]);
 *
 * CSS: .dv-season-select / .dv-season-option in css/components.css.
 */
require_once __DIR__ . '/../../src/constants.php';

global $t;

$seasons    = $seasons ?? [];
$selectedId = $selectedId ?? null;
$name       = $name ?? 'season_id';
$optional   = $optional ?? false;
$required   = $required ?? false;
$allSeasons = $allSeasons ?? false;
$legend     = $legend ?? ($allSeasons ? $t['season_adapted'] : $t['season_preference']);
$hint       = $hint ?? ($allSeasons ? $t['hint_season_adapted'] : $t['hint_season_preference']);
?>
<fieldset class="dv-season-select">
    <legend>
        <span class="label">
            <?= htmlspecialchars($legend) ?>
            <?php render('hint', ['title' => $legend, 'text' => $hint]); ?>
        </span>
        <?php if ($optional) { ?>
            <span class="hint"><?= htmlspecialchars($t['optional']) ?></span>
        <?php } ?>
    </legend>

    <div class="options">
        <?php foreach ($seasons as $season) { ?>
            <?php if ($season->getId() === ALL_SEASON_IDS['all']) { continue; } // drawn as a button below ?>
            <?php
            $seasonId = $season->getId();
            $inputId = $name . '-' . $seasonId;
            $minTemperature = $season->getAvgTemperature() - SEASON_TEMPERATURE_MARGIN;
            $maxTemperature = $season->getAvgTemperature() + SEASON_TEMPERATURE_MARGIN;
            ?>
            <div class="dv-season-option">
                <input type="radio"
                    id="<?= htmlspecialchars($inputId) ?>"
                    name="<?= htmlspecialchars($name) ?>"
                    value="<?= $seasonId ?>"
                    <?= $selectedId === $seasonId ? 'checked' : '' ?>
                    <?= $required ? 'required' : '' ?>>
                <label for="<?= htmlspecialchars($inputId) ?>">
                    <?= renderIcon($season->getIconName() ?? '', ['class' => 'icon']) ?>
                    <span class="name"><?= htmlspecialchars($t['season_' . $seasonId]) ?></span>
                    <span class="range"><?= $minTemperature ?>–<?= $maxTemperature ?>°C</span>
                </label>
            </div>
        <?php } ?>
    </div>

    <?php if ($allSeasons) { ?>
        <?php // Same radio group: picking it unchecks the cards. ?>
        <div class="all-seasons">
            <input type="radio"
                id="<?= htmlspecialchars($name) ?>-all"
                name="<?= htmlspecialchars($name) ?>"
                value="<?= ALL_SEASON_IDS['all'] ?>"
                <?= $selectedId === ALL_SEASON_IDS['all'] ? 'checked' : '' ?>
                <?= $required ? 'required' : '' ?>>
            <label class="dv-button tertiary" for="<?= htmlspecialchars($name) ?>-all"><?= htmlspecialchars($t['all_seasons']) ?></label>
        </div>
    <?php } ?>
</fieldset>
