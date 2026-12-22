<?php
require_once __DIR__ . '/autoLoader.php';
require_once __DIR__ . '/constants.php';

/**
 * Checks the form inputs. Every method returns a list of translation keys
 * (e.g. ['err_rate']), empty when the input is valid.
 */
class InputValidator {

    public static function getInputErrors(array $upload, string $tmpFile, string $category, int $season_id, Color $color, int $rate): array {
        $errors = array_merge(
            self::getImgInputErrors($upload, $tmpFile),
            self::getCategoryInputErrors($category),
            self::getSeasonInputErrors($season_id),
            self::getColorInputErrors($color),
            self::getRateInputErrors($rate)
        );
        return $errors;
    }

    private static function getImgInputErrors(array $upload, string $tmpFile = ''): array {
        // 1. Photo already stored for this item (editItem.php without a new photo)
        if ($tmpFile !== '') {
            $isStored = str_starts_with($tmpFile, 'img/uploads/') && file_exists(__DIR__ . '/../public/' . $tmpFile);
            return $isStored ? [] : ['err_img_not_found'];
        }

        // 2. New photo sent through the form
        if (empty($upload['tmp_name']) || $upload['error'] !== UPLOAD_ERR_OK) { // Problem
            return ['err_img_format'];
        }

        $mime = mime_content_type($upload['tmp_name']);
        if (!array_key_exists($mime, ALLOWED_IMAGE_TYPES)) { // Type not allowed
            return ['err_img_format'];
        }

        return [];
    }

    private static function getColorInputErrors(Color $color): array {
        $hue = $color->getHue();
        $saturation = $color->getSaturation();
        $brightness = $color->getBrightness();

        // Par défaut, il n'y a pas d'erreurs
        $errors = [];
        if ($hue < LIMITS['h'][0] || $hue > LIMITS['h'][1]) {
            $errors[] = 'err_hue';
        }
        if ($saturation < LIMITS['s'][0] || $saturation > LIMITS['s'][1]) {
            $errors[] = 'err_saturation';
        }
        if ($brightness < LIMITS['v'][0] || $brightness > LIMITS['v'][1]) {
            $errors[] = 'err_brightness';
        }
        return $errors;
    }

    private static function getCategoryInputErrors(string $category): array {
        if (!in_array($category, CATEGORIES, true)) {
            return ['err_category'];
        } else {
            return [];
        }
    }

    private static function getSeasonInputErrors(int $season_id): array {
        if (!in_array($season_id, ALL_SEASON_IDS)) {
            return ['err_season'];
        } else {
            return [];
        }
    }

    private static function getRateInputErrors(int $rate): array {
        if ($rate < 1 || $rate > 5) {
            return ['err_rate'];
        } else {
            return [];
        }
    }

    public static function getOutfitGenErrors(?int $seedItemId, ?int $seasonId, float $colorHarmony, float $seasonHarmony): array {
        $itemRepo = new ItemRepository();
        $seasonRepo = new SeasonRepository();
        $errors = [];
        if (isset($seedItemId) && $itemRepo->getById($seedItemId) === null) {
            $errors[] = 'err_item_not_found';
        }
        if (isset($seasonId) && $seasonRepo->getById($seasonId) === null) {
            $errors[] = 'err_season_invalid';
        }
        if ($colorHarmony > 1 || $colorHarmony < 0) {
            $errors[] = 'err_color_harmony';
        }
        if ($seasonHarmony > 1 || $seasonHarmony < 0) {
            $errors[] = 'err_season_harmony';
        }
        return $errors;
    }

    public static function getPasswordInputErrors(string $name, string $email, string $password, string $confirmPassword): array {
        $errors = [];

        if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
            $errors[] = 'err_register_empty';
        } else {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'err_email_invalid';
            }
            if ($password !== $confirmPassword) {
                $errors[] = 'err_password_match';
            }
            if (strlen($password) < 8) {
                $errors[] = 'err_password_length';
            }
        }
        return $errors;
    }
}
