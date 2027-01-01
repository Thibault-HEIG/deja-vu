<?php
require_once __DIR__ . '/autoLoader.php';
require_once __DIR__ . '/constants.php';

/**
 * Checks the form inputs. Every method returns a list of translation keys
 * (e.g. ['err_rate']), empty when the input is valid.
 */
class InputValidator {

    public static function getItemFormErrors(array $uploadedPhoto, bool $photoIsRequired, string $category, int $season_id, int $hue, int $saturation, int $brightness, int $rate): array {
        $errors = array_merge(
            self::getImgInputErrors($uploadedPhoto, $photoIsRequired),
            self::getCategoryInputErrors($category),
            self::getSeasonInputErrors($season_id),
            self::getColorInputErrors($hue, $saturation, $brightness),
            self::getRateInputErrors($rate)
        );
        return $errors;
    }

    public static function getImgInputErrors(array $uploadedPhoto, bool $photoIsRequired = true): array {
        $errors = [];

        // No photo sent: fine if the item already has one
        if ($uploadedPhoto['error'] === UPLOAD_ERR_NO_FILE && $photoIsRequired) {
            return ['err_no_image_received'];
        }

        // PHP refuses a file above its own limit (upload_max_filesize) before this code runs
        if ($uploadedPhoto['error'] === UPLOAD_ERR_INI_SIZE) {
            return ['err_img_too_large'];
        }

        // Other upload error
        if ($uploadedPhoto['error'] !== UPLOAD_ERR_OK) {
            return ['err_no_image_received'];
        }

        // Type not allowed
        $mime = mime_content_type($uploadedPhoto['tmp_name']);
        if (!array_key_exists($mime, ALLOWED_IMAGE_TYPES)) {
            $errors[] = 'err_img_format';
        }

        // File too large
        if ($uploadedPhoto['size'] > MAX_IMG_SIZE) {
            $errors[] = 'err_img_too_large';
        }

        return $errors;
    }

    private static function getColorInputErrors(int $hue, int $saturation, int $brightness): array {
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

    public static function getOutfitFormErrors(?int $seedItemId, ?int $seasonId, float $colorHarmony, float $seasonHarmony): array {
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

    public static function getRegisterFormErrors(string $name, string $email, string $password, string $confirmPassword): array {
        $errors = [];

        if (empty($name) || empty($email)) {
            $errors[] = 'err_register_empty';
        } else {
            $errors = array_merge($errors, self::getEmailInputError($email));

            if (new UserRepository()->getByEmail($email)) {
                $errors[] = 'err_email_taken';
            }
            $errors = array_merge($errors, self::getPasswordSetErrors($password, $confirmPassword));

            // Mêmes limites que la base de données (users.name et users.email)
            if (mb_strlen($name) > 100 || mb_strlen($email) > 255) {
                $errors[] = 'err_input_too_long';
            }
        }
        return $errors;
    }

    public static function getEmailInputError(string $email): array {
        if ((!filter_var($email, FILTER_VALIDATE_EMAIL))) {
            return ['err_email_invalid'];
        }
        return [];
    }

    public static function getPasswordSetErrors(string $password, string $confirmPassword): array {
        $errors = [];
        if ($password === '' || $confirmPassword === '') {
            $errors[] = 'err_register_empty';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'err_password_match';
        }
        if (strlen($password) < 8) {
            $errors[] = 'err_password_length';
        }
        return $errors;
    }

    public static function getChangePasswordErrors(string $currentPassword, string $newPassword, User $user): array {
        $errors = [];
        if (!password_verify($currentPassword, $user->getPassword())) {
            $errors[] = 'err_password_current';
        }
        $errors = array_merge($errors, self::getPasswordSetErrors($newPassword, $newPassword)); // Give 2x $password because no confirm here
        return $errors;
    }
}
