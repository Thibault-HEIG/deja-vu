<?php
/**
 * Renderer : renders a component with the given data.
 *
 * @param string $component The name of the component to render (without the .php extension).
 * @param array $data An associative array of data to be extracted into variables for the component.
 */
function render(string $component, array $data = []): void {

    $componentPath = __DIR__ . '/../public/components/' . $component . '.php';

    // `extract()` transforme les clés du tableau en variables locales à la
    // fonction. `EXTR_SKIP` empêche d'écraser les variables qui existent déjà
    // ici (`$component`, `$data` et `$componentPath`).
    extract($data, EXTR_SKIP);

    require $componentPath;
}

/**
 * Returns the inline SVG markup of an icon from app/public/img/icons/.
 *
 * Why inline and not <img src="...svg">? The icons use `currentColor`, so an
 * inline <svg> takes the CSS `color` of its parent (hover, active tab, error...).
 * An <img> cannot inherit CSS colours.
 *
 * Usage in a page or a component:
 *   <?= renderIcon('hanger') ?>                                  // decorative
 *   <?= renderIcon('close', ['class' => 'dv-icon sm']) ?>        // with a class
 *   <?= renderIcon('trash', ['aria-label' => $t['delete']]) ?>   // meaningful icon
 *
 * @param string $name  File name without ".svg" (e.g. 'arrow-left', 'weather-sunny').
 * @param array  $attrs Extra attributes for the <svg> tag. 'aria-label' makes the
 *                      icon readable by screen readers (role="img"); without it,
 *                      the icon is hidden from them (aria-hidden="true").
 * @return string The <svg> markup, or an empty string if the icon does not exist.
 */
function renderIcon(string $name, array $attrs = []): string {

    // basename() keeps only the file name, so "../../secret" cannot escape the folder.
    $iconPath = __DIR__ . '/../public/img/icons/' . basename($name) . '.svg';

    // Logged instead of thrown: a missing icon must not replace the whole page with 500.php.
    if (!is_file($iconPath)) {
        error_log('Missing icon: ' . $name);
        return '';
    }

    $svg = file_get_contents($iconPath);

    // Accessibility: an icon with a label is an image, otherwise it is decoration.
    if (isset($attrs['aria-label'])) {
        $attrs['role'] = 'img';
        unset($attrs['aria-hidden']);
    } elseif (!isset($attrs['aria-hidden'])) {
        $attrs['aria-hidden'] = 'true';
    }

    // The icon is never focusable on its own (the button or link around it is).
    $attrs['focusable'] = 'false';

    // Build the extra attributes: ` class="..." aria-hidden="true"`.
    $attributesHtml = '';
    foreach ($attrs as $attributeName => $value) {
        $attributesHtml .= ' ' . htmlspecialchars($attributeName) . '="' . htmlspecialchars((string)$value) . '"';
    }

    // Insert them right after "<svg" (only the first occurrence).
    $position = strpos($svg, '<svg');
    if ($position === false) {
        error_log('Icon without <svg> tag: ' . $name);
        return '';
    }

    return substr_replace($svg, '<svg' . $attributesHtml, $position, strlen('<svg'));
}
