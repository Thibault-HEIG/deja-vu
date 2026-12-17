<?php
/**
 * season-select.php — season radio group (Figma season-select 14:1207).
 *
 * Two Figma modes:
 *   - preference (generateOutfit.php): optional, "Saison de préférence".
 *   - adapted (addItem.php, editItem.php): required, "Saison adaptée", plus a
 *     centred "Toutes saisons" choice. It sends season_id=all, which the page
 *     saves as spring (id 1, the in-between season) without checking the
 *     Printemps card. Its own value lets the page re-check it after a POST.
 *
 * Four season cards (weather icon, name, temperature band) shown in the Figma
 * order Hiver, Printemps, Été, Automne. Only ONE season can be chosen: they are
 * native <input type="radio">, so the keyboard (arrow keys) works for free.
 *
 * $data keys (all optional except `seasons`):
 *   - seasons    (Season[]) List from SeasonRepository::getAll().
 *   - selectedId (int|string|null) Id of the checked season, or 'all' for
 *                           "Toutes saisons". Default: null (none checked).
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
global $t;

$seasons    = $seasons ?? [];
$selectedId = $selectedId ?? null;
$name       = $name ?? 'season_id';
$optional   = $optional ?? false;
$required   = $required ?? false;
$allSeasons = $allSeasons ?? false;
$legend     = $legend ?? ($allSeasons ? $t['season_adapted'] : $t['season_preference']);
$hint       = $hint ?? ($allSeasons ? $t['hint_season_adapted'] : $t['hint_season_preference']);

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

    <?php if ($allSeasons) { ?>
        <?php // Same radio group with value "all": picking it unchecks the cards.
              // The page maps "all" to spring (1). On edit, a spring item shows the
              // Printemps card checked, because the database cannot tell the two apart. ?>
        <div class="all-seasons">
            <input type="radio"
                id="<?= htmlspecialchars($name) ?>-all"
                name="<?= htmlspecialchars($name) ?>"
                value="all"
                <?= $selectedId === 'all' ? 'checked' : '' ?>
                <?= $required ? 'required' : '' ?>>
            <label class="dv-button tertiary" for="<?= htmlspecialchars($name) ?>-all"><?= htmlspecialchars($t['all_seasons']) ?></label>
        </div>
    <?php } ?>
</fieldset>
