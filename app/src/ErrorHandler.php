<?php

class ErrorHandler {

    /**
     * Display form errors
     */
    public static function displayErrors(array $errors): void {
        global $language;
        if (!empty($errors)) {
            echo "<p>" . htmlspecialchars(TRANSLATIONS[$language]['form_has_errors']) . "</p>";
            echo "<ul>";
            foreach ($errors as $error) {
                echo "<li>" . htmlspecialchars($error) . "</li>";
            }
            echo "</ul>";
        }
    }
}
