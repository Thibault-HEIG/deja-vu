<?php
require_once __DIR__ . '/../constants.php';

/**
 * Stores the photos of the items in app/public/img/uploads/<user token>/
 */
class ImageStorage {
    private const PUBLIC_DIR = __DIR__ . '/../../public/';
    private const UPLOADS_DIR = 'img/uploads/';

    /**
     * Moves an uploaded photo ($_FILES['photo']) into the folder of its owner.
     * js/addItem.js has already removed the background and cropped the photo, or
     * left the raw one if that failed: in both cases it arrives as a normal upload.
     *
     * @return string Path relative to app/public/, e.g. "img/uploads/<token>/item_42.png".
     */
    public function save(array $upload, string $userToken, int $itemId): string {
        if (empty($upload['tmp_name']) || !is_uploaded_file($upload['tmp_name'])) {
            throw new Exception('No uploaded photo received.');
        }

        // The extension comes from the real content of the file, never from its name:
        // a script renamed "photo.png" must not land in a public folder.
        $mime = mime_content_type($upload['tmp_name']);
        if (!array_key_exists($mime, ALLOWED_IMAGE_TYPES)) {
            throw new Exception('Photo type not allowed: ' . $mime);
        }

        $userFolder = self::UPLOADS_DIR . $userToken;
        if (!is_dir(self::PUBLIC_DIR . $userFolder)) {
            mkdir(self::PUBLIC_DIR . $userFolder, 0775, true);
        }

        $imgUrl = $userFolder . '/item_' . $itemId . '.' . ALLOWED_IMAGE_TYPES[$mime];
        if (!move_uploaded_file($upload['tmp_name'], self::PUBLIC_DIR . $imgUrl)) {
            throw new Exception('Could not move the photo to ' . $imgUrl);
        }

        return $imgUrl;
    }

    /**
     * Deletes every photo of a user, then their folder.
     */
    public function deleteUserFolder(string $userToken): void {
        // Without a token, the path would be the folder that holds the photos of all users
        if ($userToken === '') {
            throw new InvalidArgumentException('Cannot delete a folder without a user token.');
        }

        $userFolder = self::PUBLIC_DIR . self::UPLOADS_DIR . $userToken;
        if (!is_dir($userFolder)) {
            throw new Exception("User folder not found.");
        }

        // rmdir() only deletes empty folders
        foreach (glob($userFolder . '/*') as $file) {
            unlink($file);
        }
        if (!rmdir($userFolder)) {
            throw new Exception("User folder failed to be deleted.");
        }
    }
}
