<?php
require_once __DIR__ . '/../../src/autoLoader.php';
require_once __DIR__ . '/../../src/constants.php';

/**
 * Proxy endpoint: calls ClearBackdrop API to remove the background of an uploaded photo.
 *
 * Endpoint : POST removeBackground.php
 * Params   : multipart/form-data with "photo" (file)
 * Response : JSON { "tmpFile": "img/tmp/tmp_xyz.png" } on success
 *            JSON { "error": "translation_key" } on failure (js/addItem.js shows its own translated message)
 */

header('Content-Type: application/json');

// Seul un utilisateur connecté (pas démo) peut utiliser l'API
Auth::startSession();
if (!isset($_SESSION['user_id']) || Auth::isDemo()) {
    http_response_code(401);
    echo json_encode(['error' => 'err_not_logged_in']);
    exit;
}

const CLEARBACKDROP_API = 'https://clearbackdrop.com/api/v1/remove-background';
$CLEARBACKDROP_KEY = getenv('BG_REMOVER_API') ?: '';

$tmpDir = __DIR__ . '/../img/tmp';

// 1. Basic validation: verify an image was uploaded without errors
if (empty($_FILES['photo']['tmp_name']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'err_no_image_received']);
    exit;
}

if (!is_dir($tmpDir)) {
    mkdir($tmpDir, 0775, true);
}

// Seulement des images de 5 Mo maximum
$mime = mime_content_type($_FILES['photo']['tmp_name']);
if (!array_key_exists($mime, ALLOWED_IMAGE_TYPES) || $_FILES['photo']['size'] > 5 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['error' => 'err_img_format']);
    exit;
}

// This catch exists because js/addItem.js expects JSON: errorHandler.php would answer with a HTML page.
try {
    // 2. Call ClearBackdrop API
    // Forwarding $_FILES['photo']['name'] preserves the original file extension required by the API
    $ch = curl_init(CLEARBACKDROP_API);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['X-API-Key: ' . $CLEARBACKDROP_KEY],
        CURLOPT_POSTFIELDS     => [
            'image' => new CURLFile(
                $_FILES['photo']['tmp_name'],
                $_FILES['photo']['type'] ?: null,
                $_FILES['photo']['name']
            ),
        ],
        CURLOPT_TIMEOUT        => 30,
    ]);

    $response   = curl_exec($ch);
    $httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($response === false) {
        throw new Exception('ClearBackdrop did not answer: ' . curl_error($ch));
    }
    if ($httpStatus !== 200) {
        // The body explains the refusal (invalid key, no credits left...)
        throw new Exception('ClearBackdrop answered HTTP ' . $httpStatus . ': ' . substr($response, 0, 200));
    }

    // 3. Save the returned PNG into the temporary directory for client preview
    $tmpFilename = uniqid('tmp_') . '.png';
    if (file_put_contents($tmpDir . '/' . $tmpFilename, $response) === false) {
        throw new Exception('Could not save the photo in ' . $tmpDir);
    }
} catch (Exception $exception) {
    error_log($exception);
    http_response_code(502);
    echo json_encode(['error' => 'err_remove_bg_api']);
    exit;
}

echo json_encode(['tmpFile' => 'img/tmp/' . $tmpFilename]);
