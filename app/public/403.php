<?php
require_once __DIR__ . '/../src/utilsFunctions.php';

//TODO à modifier: textes en français écrits en dur, sans head ni footer, titre « Gestion des sessions » repris du cours → utiliser $t[…] et render().

$userId = verifyLogin();

// Refuser l'accès et afficher un message d'erreur avec un code 403 Forbidden
http_response_code(403);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accès refusé | Gestion des sessions</title>
</head>

<body>
    <main class="container">
        <h1>Accès refusé</h1>

        <p>Vous n'avez pas les autorisations nécessaires pour accéder à cette page.</p>

        <p><a href="index.php">Retour à l'accueil</a></p>
    </main>
</body>

</html>
