<?php

/**
 * Affiche les erreurs d'un formulaire.
 */
function errorHandler(array $errors): void {
    global $t;
    if (!empty($errors)) {
        echo "<p>" . htmlspecialchars($t['form_has_errors']) . "</p>";
        echo "<ul>";
        foreach ($errors as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul>";
    }
}


/**
 * Vérifie que l'utilisateur est connecté.
 * Sinon, redirige vers la page de connexion.
 * Retourne l'id de l'utilisateur connecté.
 */
    function verifyLogin(): int {
        // Démarre la session si elle n'est pas déjà démarrée
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Vérifie si l'utilisateur est authentifié
        $userId = $_SESSION['user_id'] ?? null;

        // L'utilisateur n'est pas authentifié
        if (!$userId) {
            header('Location: login.php');
            exit();
        }

        return $userId;
    }

