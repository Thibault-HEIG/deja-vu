<?php
/**
 * demo-banner.php — "Mode démo" banner shown on the pages open to the demo account (Figma demo-banner 110:2235).
 * Explains that the clothes are examples and links to the sign-up page.
 *
 * $data keys (all optional):
 *   - basePath (string) Path from the current page to app/public/. Default: './'.
 *
 * Example: render('demo-banner');
 *
 * CSS: .dv-demo-banner in css/components.css.
 */
global $t;

$basePath = $basePath ?? './';

// The bold "Mode démo" label is inserted into the translated sentence (%s),
// because its position and punctuation differ between languages.
$label = '<strong>' . htmlspecialchars($t['demo_banner_label']) . '</strong>';
?>
<aside class="dv-demo-banner">
    <p><?= sprintf(htmlspecialchars($t['demo_banner']), $label) ?></p>
    <a class="dv-button secondary" href="<?= htmlspecialchars($basePath) ?>register.php"><?= htmlspecialchars($t['register_link']) ?></a>
</aside>
