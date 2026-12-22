<?php
require_once __DIR__ . '/autoLoader.php';

/**
 * Session and access control: who is logged in, and which pages they may open.
 */
class Auth {

    /**
     * Opens the session of a user (login, register and demo).
     */
    public static function login(User $user): void {
        self::startSession();

        // A new session id at each login: an id that someone else knew or planted
        // in the browser before the login gives no access to the account.
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user->getId();
        $_SESSION['username'] = $user->getName();
        $_SESSION['role'] = $user->getRole();
    }

    /**
     * Closes the session, then redirects to $location.
     */
    public static function logout(string $location): void {
        self::startSession();

        $_SESSION = [];
        session_destroy();
        header('Location: ' . $location);
        exit();
    }

    /**
     * Returns the logged-in user, or redirects to the welcome page.
     *
     * $allowDemo: true only on the pages the shared demo account may open
     * (index, wardrobe, generateOutfit). Every other page refuses it server-side,
     * so hiding a button is never the only protection.
     */
    public static function verifyUser(bool $allowDemo = false): User {
        $user = self::getSessionUser();

        if ($user === null) {
            self::logout('welcome.php');
        }

        if (!$allowDemo && $user->getRole() === 'demo') {
            header('Location: welcome.php');
            exit();
        }

        return $user;
    }

    /**
     * Returns the logged-in admin, or redirects: to the login page without a user,
     * to the 403 page for any other role.
     */
    public static function verifyAdmin(): User {
        $user = self::getSessionUser();

        if ($user === null) {
            self::logout('login.php');
        }

        if ($user->getRole() !== 'admin') {
            header('Location: 403.php');
            exit();
        }

        return $user;
    }

    /**
     * True when the current session is the shared demo account.
     * Reads the role stored in the session by login() (no DB query).
     */
    public static function isDemo(): bool {
        self::startSession();
        return ($_SESSION['role'] ?? '') === 'demo';
    }

    /**
     * Reads the user of the session from the database at each request, because the
     * session can outlive the account. Null: nobody is logged in, or the account
     * no longer exists.
     */
    private static function getSessionUser(): ?User {
        self::startSession();

        if (!isset($_SESSION['user_id'])) {
            return null;
        }

        $userRepo = new UserRepository();
        return $userRepo->getById($_SESSION['user_id']);
    }

    private static function startSession(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
}
