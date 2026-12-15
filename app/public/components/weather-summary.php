<?php
/**
 * Weather summary — weather context above the outfit (Figma "weather-summary",
 * node 14:979, used on 04 Accueil and 08 Votre tenue).
 *
 * TODO: Déjà-vu has no weather back-end yet. This partial shows static sample
 * data (6°C, cloudy, today, Yverdon-les-Bains) as in Figma. Pass real values
 * through $data once a weather source exists. No geolocation is requested.
 *
 * Usage:
 *   render('weather-summary');
 *   render('weather-summary', ['temperature' => '19°C', 'condition' => 'sunny', 'variant' => 'card']);
 *
 * $data keys (all optional):
 * - 'temperature' (string) Default: '6°C'.
 * - 'condition'   (string) 'sunny' | 'cloudy' | 'rainy' | 'snowy'. Selects the icon and
 *                          the text (the condition is always written, never icon-only).
 *                          Default: 'cloudy'.
 * - 'day'         (string) Default: $t['weather_today'].
 * - 'location'    (string) Default: 'Yverdon-les-Bains'.
 * - 'variant'     (string) '' (plain row, as on screens 04/08, default) or 'card'
 *                          (boxed version of the Figma component master).
 */
global $t;

// TODO: replace these sample values with real weather data.
$temperature = $temperature ?? '6°C';
$condition = $condition ?? 'cloudy';
$day = $day ?? $t['weather_today'];
$location = $location ?? 'Yverdon-les-Bains';
$variant = $variant ?? '';

// Only the 4 conditions drawn in Figma are allowed.
$allowedConditions = ['sunny', 'cloudy', 'rainy', 'snowy'];
if (!in_array($condition, $allowedConditions, true)) {
    $condition = 'cloudy';
}

$summaryClass = 'dv-weather-summary';
if ($variant === 'card') {
    $summaryClass .= ' card';
}
?>
<section class="<?= $summaryClass ?>" aria-label="<?= htmlspecialchars($t['weather_label']) ?>">
    <?= renderIcon('weather-' . $condition) ?>
    <p class="values">
        <span class="temperature"><?= htmlspecialchars($temperature) ?></span>
        <span class="condition"><?= htmlspecialchars($t['weather_' . $condition]) ?></span>
    </p>
    <p class="forecast">
        <span><?= htmlspecialchars($day) ?></span>
        <span><?= htmlspecialchars($location) ?></span>
    </p>
</section>
