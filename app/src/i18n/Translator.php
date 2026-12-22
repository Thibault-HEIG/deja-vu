<?php
require_once __DIR__ . '/../constants.php';

/**
 * Loads the texts of the app in the language of the visitor (?lang= or cookie).
 */
class Translator {

    private static function getTargetLanguage(): string {
        $language = DEFAULT_LANGUAGE;

        if (isset($_GET['lang']) && in_array($_GET['lang'], AVAILABLE_LANGUAGES, true)) {
            $language = $_GET['lang'];
            setcookie('language', $language, time() + 31536000, '/');
        } elseif (isset($_COOKIE['language']) && in_array($_COOKIE['language'], AVAILABLE_LANGUAGES, true)) {
            $language = $_COOKIE['language'];
        }

        return $language;
    }

    // Load translation for the given language, or fallback to default if not found
    public static function setAndGetTranslations(): array {
        $lang = self::getTargetLanguage();
        $lang_file = __DIR__ . "/languages/{$lang}.php";

        // Utilisation de la langue par défaut si la langue/le fichier n'existe pas
        if (!file_exists($lang_file)) {
            $lang_file = __DIR__ . "/languages/fr.php";
        }
        return require $lang_file;
    }
}
