<?php

/**
 * Safety net: PHP calls this function for every exception that no `catch` caught.
 * The details go to the server log, the visitor only sees 500.php.
 *
 * Throwable is the parent of Exception and of Error
 */
set_exception_handler(function (Throwable $exception): void {
    error_log($exception);

    // The components read the translations with `global $t`. 500.php runs inside this
    // function, so without this line its $t would be a local variable they can't see.
    global $t;
    require __DIR__ . '/../public/500.php';
});
