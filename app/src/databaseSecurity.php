<?php
require_once __DIR__ . '/../src/constants.php';
require_once __DIR__ . '/repositories/ItemRepository.php';
require_once __DIR__ . '/repositories/SeasonRepository.php';

function getInputErrors(array $upload, string $tmpFile, string $category, int $season_id, Color $color, int $rate): array {
    $errors = array_merge(
        getImgInputErrors($upload, $tmpFile),
        getCategoryInputErrors($category),
        getSeasonInputErrors($season_id),
        getColorInputErrors($color),
        getRateInputErrors($rate)
    );
    return $errors;
}

function getImgInputErrors(array $upload, string $tmpFile = ''): array {
    global $t;
    // 1. Image already stored for this item
    if (str_starts_with($tmpFile, 'img/uploads/') && file_exists(__DIR__ . '/../public/' . $tmpFile)) {
        return [];
    }

    // 2. Image processed by ClearBackdrop API
    $tmpFilename = basename($tmpFile);
    $tmpPath     = __DIR__ . '/../public/img/tmp/' . $tmpFilename;

    if ($tmpFilename !== '' && file_exists($tmpPath)) { // The PNG lives in /public/img/tmp/
        return []; // return early and don't even analyse raw image
    } else if ($tmpFilename !== '' && !file_exists($tmpPath)) { // The PNG was supposed to be in /public/img/tmp/ but it's not there
        return [$t['err_img_not_found']];
    }

    // 3. Fallback: raw image uploaded through form
    if (empty($upload['tmp_name']) || $upload['error'] !== UPLOAD_ERR_OK) { // Problem
        return [$t['err_img_format']];
    }

    $mime = mime_content_type($upload['tmp_name']);
    if (!array_key_exists($mime, ALLOWED_IMAGE_TYPES)) { // Type not allowed
        return [$t['err_img_format']];
    }

    return [];
}

function getColorInputErrors(Color $color): array {
    global $t;
    $hue = $color->getHue();
    $saturation = $color->getSaturation();
    $brightness = $color->getBrightness();

    // Par défaut, il n'y a pas d'erreurs
    $errors = [];
    if ($hue < LIMITS['h'][0] || $hue > LIMITS['h'][1]) {
        $errors[] = $t['err_hue'];
    }
    if ($saturation < LIMITS['s'][0] || $saturation > LIMITS['s'][1]) {
        $errors[] = $t['err_saturation'];
    }
    if ($brightness < LIMITS['v'][0] || $brightness > LIMITS['v'][1]) {
        $errors[] = $t['err_brightness'];
    }
    return $errors;
}

function getCategoryInputErrors(string $category): array {
    global $t;
    if (!array_key_exists($category, $t['categories'])) {
        return [$t['err_category']];
    } else {
        return [];
    }
}

function getSeasonInputErrors(int $season_id): array {
    global $t;
    if (!in_array($season_id, ALL_SEASON_IDS)) {
        return [$t['err_season']];
    } else {
        return [];
    }
}

function getRateInputErrors(int $rate): array {
    global $t;
    if ($rate < 1 || $rate > 5) {
        return [$t['err_rate']];
    } else {
        return [];
    }
}

function getOutfitGenErrors(?int $seedItemId, ?int $seasonId, float $colorHarmony, float $seasonHarmony): array {
    global $t;
    $itemRepo = new ItemRepository();
    $seasonRepo = new SeasonRepository();
    $errors = [];
    if (isset($seedItemId) && $itemRepo->getById($seedItemId) === null) {
        $errors[] = $t['err_item_not_found'];
    }
    if (isset($seasonId) && $seasonRepo->getById($seasonId) === null) {
        $errors[] = $t['err_season_invalid'];
    }
    if ($colorHarmony > 1 || $colorHarmony < 0) {
        $errors[] = $t['err_color_harmony'];
    }
    if ($seasonHarmony > 1 || $seasonHarmony < 0) {
        $errors[] = $t['err_season_harmony'];
    }
    return $errors;
}

function getPasswordInputErrors(string $name, string $email, string $password, string $confirmPassword): array {
    global $t;
    $errors = [];

    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $errors[] = $t['err_register_empty'];
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = $t['err_email_invalid'];
        }
        if ($password !== $confirmPassword) {
            $errors[] = $t['err_password_match'];
        }
        if (strlen($password) < 8) {
            $errors[] = $t['err_password_length'];
        }
    }
    return $errors;
}
