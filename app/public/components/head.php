<?php global $t; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/styles.css">

    <title><?= htmlspecialchars($title ?? $t['my_wardrobe']) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description ?? $t['site_description']) ?>">
</head>
