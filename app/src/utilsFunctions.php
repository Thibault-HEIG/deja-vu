<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Charge les classes automatiquement depuis le dossier src.
 */
spl_autoload_register(function (string $class): void {
    $relativePath = str_replace('\\', '/', $class);
    $file = __DIR__ . '/' . $relativePath . '.php';

    if (file_exists($file)) {
        require_once $file;
        return;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(__DIR__, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $candidate) {
        if ($candidate->isFile() && $candidate->getFilename() === basename($relativePath) . '.php') {
            require_once $candidate->getPathname();
            return;
        }
    }
});

/**
 * Vérifie que l'utilisateur est connecté.
 * Sinon, redirige vers la page de connexion.
 * Retourne l'id de l'utilisateur connecté.
 *
 * $allowDemo: true only on the pages the shared demo account may open
 * (index, wardrobe, generateOutfit). Every other page refuses it server-side,
 * so hiding a button is never the only protection.
 */
function verifyLogin(bool $allowDemo = false): int {
    // Démarre la session si elle n'est pas déjà démarrée
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Vérifie si l'utilisateur est authentifié
    $userId = $_SESSION['user_id'] ?? null;

    // L'utilisateur n'est pas authentifié
    if (!$userId) {
        header('Location: welcome.php');
        exit();
    }

    // Le compte demo est utilisé
    if (!$allowDemo && ($_SESSION['role'] ?? 'demo') === 'demo') {
        header('Location: welcome.php');
        exit();
    }

    return $userId;
}

function verifyAdmin(): void {
    // Démarre la session si elle n'est pas déjà démarrée
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Vérifie si l'utilisateur est authentifié et est un admin
    $userId = $_SESSION['user_id'] ?? null;
    $userRole = $_SESSION['role'] ?? null;

    if (!$userId) {
        header('Location: login.php');
        exit();
    }

    if ($userRole !== 'admin') {
        // Refuse l'accès avec une erreur 403 Forbidden
        header('Location: 403.php');
        exit();
    }
}

/**
 * Logs the current user out completely, including the browser session cookie.
 */
function logoutUser(string $location): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    session_destroy();
    header('Location: ' . $location);
    exit();
}

/**
 * True when the current session is the shared demo account.
 * Reads the role stored in the session at login/register/demo start (no DB query).
 */
function isDemoSession(): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return ($_SESSION['role'] ?? '') === 'demo';
}

function setAndGetDemoUser(): User {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $userRepo = new UserRepository();

    $currentUserId = $userRepo->getDemoUserId();
    $user = $userRepo->getById($currentUserId);

    $_SESSION['user_id'] = $currentUserId;
    $_SESSION['username'] = $user->getName();
    $_SESSION['role'] = $user->getRole();

    return $user;
}

// TODO : put in emails/ with a dedicated class.
function sendMail(string $to, string $subject, string $htmlBody, string $textBody): bool {
    $mail = new PHPMailer(true);

    try {
        // Connexion au serveur SMTP
        $mail->isSMTP();
        $mail->Host = getenv('MAIL_HOST');
        $mail->Port = filter_var(getenv('MAIL_PORT'), FILTER_VALIDATE_INT);
        $mail->SMTPAuth = filter_var(getenv('MAIL_AUTHENTICATION'), FILTER_VALIDATE_BOOLEAN);
        if ($mail->SMTPAuth) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Username = getenv('MAIL_USERNAME');
            $mail->Password = getenv('MAIL_PASSWORD');
        }
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        // Expéditeur et destinataire
        $fromEmail = getenv('MAIL_USERNAME') ?: 'no-reply@mailpit.localhost';
        $mail->setFrom($fromEmail, 'Déjà-vu');
        $mail->addAddress($to);

        // Contenu
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $textBody;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
