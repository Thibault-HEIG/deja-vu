<?php
// Every page loads this file, so every page gets the safety net of errorHandler.php.
require_once __DIR__ . '/errorHandler.php';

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
