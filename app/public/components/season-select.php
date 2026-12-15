<?php
/**
 * season-select.php — "Saison de préférence" radio group (Figma 14:351 + 14:353).
 *
 * Four season cards (weather icon, name, temperature band) shown in the Figma
 * order Hiver, Printemps, Été, Automne. Only ONE season can be chosen: they are
 * native <input type="radio">, so the keyboard (arrow keys) works for free.
 *
 * $data keys (all optional except `seasons`):
 *   - seasons    (Season[]) List from SeasonRepository::getAll().
 *   - selectedId (?int)     Id of the checked season. Default: null (none checked).
 *   - name       (string)   Name of the radio inputs sent with the form. Default: 'season_id'.
 *   - legend     (string)   Group title. Default: $t['season_preference'].
 *   - optional   (bool)     Shows the "Optionnel" hint under the legend. Default: false.
 *   - required   (bool)     Adds `required` to the radios. Default: false.
 *
 * Example:
 *   render('season-select', ['seasons' => $seasons, 'selectedId' => $season_id, 'required' => true]);
 *
 * CSS: .dv-season-select / .dv-season-option in css/components.css.
 */
global $t;

$seasons    = $seasons ?? [];
$selectedId = $selectedId ?? null;
$name       = $name ?? 'season_id';
$legend     = $legend ?? $t['season_preference'];
$optional   = $optional ?? false;
$required   = $required ?? false;

// Figma order: winter (4), spring (1), summer (2), autumn (3).
$seasonOrder = [4, 1, 2, 3];

// Weather icon of each season id (files in img/icons/).
$seasonIcons = [
    1 => 'weather-cloudy',
    2 => 'weather-sunny',
    3 => 'weather-rainy',
    4 => 'weather-snowy',
];

// Temperature bands written in the Figma design (same in every language).
$temperatureBands = [
    1 => '15–25°C',
    2 => '25–35°C',
    3 => '10–20°C',
    4 => '0–10°C',
];

// Index the seasons by id so we can show them in the Figma order.
$seasonsById = [];
foreach ($seasons as $season) {
    $seasonsById[$season->getId()] = $season;
}

// TODO: an optional radio group cannot be emptied again once a season is checked.
// Figma's "adapted" mode (14:1091) adds a "Toute saison" button for that; not built yet.
?>
<fieldset class="dv-season-select">
    <legend>
        <span class="label"><?= htmlspecialchars($legend) ?></span>
        <?php if ($optional) { ?>
            <span class="hint"><?= htmlspecialchars($t['optional']) ?></span>
        <?php } ?>
    </legend>

    <div class="options">
        <?php foreach ($seasonOrder as $seasonId) { ?>
            <?php if (!isset($seasonsById[$seasonId])) { continue; } ?>
            <?php $inputId = $name . '-' . $seasonId; ?>
            <div class="dv-season-option">
                <input type="radio"
                    id="<?= htmlspecialchars($inputId) ?>"
                    name="<?= htmlspecialchars($name) ?>"
                    value="<?= $seasonId ?>"
                    <?= $selectedId === $seasonId ? 'checked' : '' ?>
                    <?= $required ? 'required' : '' ?>>
                <label for="<?= htmlspecialchars($inputId) ?>">
                    <?= renderIcon($seasonIcons[$seasonId], ['class' => 'icon']) ?>
                    <span class="name"><?= htmlspecialchars($t['season_' . $seasonId]) ?></span>
                    <span class="range"><?= htmlspecialchars($temperatureBands[$seasonId]) ?></span>
                </label>
            </div>
        <?php } ?>
    </div>
</fieldset>
