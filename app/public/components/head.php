<?php global $language; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">

    <title><?= htmlspecialchars($title ?? TRANSLATIONS[$language]['my_wardrobe']) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description ?? TRANSLATIONS[$language]['site_description']) ?>">
</head>
