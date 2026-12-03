<?php

class ErrorHandler {

    /**
     * Display form errors
     */
    public static function displayErrors(array $errors): void {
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
}
