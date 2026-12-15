<?php
/**
 * Shared <head> partial.
 *
 * Usage: render('head', ['title' => ..., 'description' => ...]);
 *
 * $data keys (all optional):
 * - 'title'       (string) Text of the <title> tag. Default: $t['my_wardrobe'].
 * - 'description' (string) Content of the meta description. Default: $t['site_description'].
 * - 'basePath'    (string) Path from the current page to app/public/, used to
 *                  find the CSS. Default: './'. Pages inside a sub-folder
 *                  (for example demo/) pass '../'.
 */
global $t;

// Pages in app/public/ use './', pages in a sub-folder (demo/) use '../'.
$basePath = $basePath ?? './';
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts (Figma "Typographies" page):
         Cormorant Garamond 500 normal + italic (titles), DM Sans 400/500/600 (interface). -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;1,500&family=DM+Sans:wght@400;500;600&display=swap">

    <link rel="stylesheet" href="<?= htmlspecialchars($basePath) ?>css/styles.css">

    <title><?= htmlspecialchars($title ?? $t['my_wardrobe']) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description ?? $t['site_description']) ?>">
</head>
