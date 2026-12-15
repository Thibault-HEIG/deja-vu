<?php
/**
 * Language select partial (Figma "language-select" 72:1547, account screen 09).
 * Three pill links (Français / English / Deutsch); the current language is highlighted.
 * Each link reloads the current page with ?lang=xx (handled by translationsLoader.php).
 *
 * Usage:
 *   render('language-select');
 *
 * $data keys (all optional):
 * - 'current' (string) Selected language code: 'fr' | 'en' | 'de'. Default: $t['lang'].
 */
global $t;

$current = $current ?? $t['lang'];

// Language names are written in their own language (same in the 3 files).
$languages = [
    'fr' => $t['account_french'],
    'en' => $t['account_english'],
    'de' => $t['account_german'],
];
?>
<nav class="dv-language-select" aria-labelledby="language-select-label">
    <p class="dv-language-select-label" id="language-select-label"><?= htmlspecialchars($t['account_language']) ?></p>
    <ul>
        <?php foreach ($languages as $code => $name) { ?>
            <li>
                <a href="?lang=<?= htmlspecialchars($code) ?>" lang="<?= htmlspecialchars($code) ?>" hreflang="<?= htmlspecialchars($code) ?>" <?= $code === $current ? 'aria-current="true"' : '' ?>>
                    <?= htmlspecialchars($name) ?>
                </a>
            </li>
        <?php } ?>
    </ul>
</nav>
