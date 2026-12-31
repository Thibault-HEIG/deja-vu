<?php
require_once __DIR__ . '/../utilsFunctions.php';
require_once __DIR__ . '/../constants.php';

/**
 * Item repository : functions to manage items in the database.
 */
class ItemRepository extends Repository implements IDelete, IGet {

    #[Override]
    public function getTotalCount(): int {
        try {
            $row = $this->pdo->query('SELECT COUNT(*) AS total FROM items WHERE is_deleted = false')->fetch();
            return (int) $row['total'] ?? 0;
        } catch (PDOException $exception) {
            throw $exception;
        }
    }

    public function getCountByCategory(): array {
        try {
            $stmt = $this->pdo->query(
                'SELECT category, COUNT(*) AS count FROM items WHERE is_deleted = false GROUP BY category'
            );
            $rows = $stmt->fetchAll();
        } catch (PDOException $exception) {
            throw $exception;
        }

        $counts = [];
        foreach ($rows as $row) {
            $counts[$row['category']] = (int) $row['count'];
        }

        return $counts;
    }

    #[Override]
    public function getById(int $id, bool $acceptDeleted = false): ?Item {
        $sql = "SELECT items.*, seasons.name AS season_name, seasons.avg_temperature, seasons.icon_name
                FROM items LEFT JOIN seasons ON items.season_id = seasons.id
                WHERE items.id = :id";
        if (!$acceptDeleted) {
            $sql .= " AND items . is_deleted = false;";
        }

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['id' => $id]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        if (!$row) {
            return null;
        }
        return new Item(
            $row['category'],
            new Season((int)$row['season_id'], $row['season_name'], (int)$row['avg_temperature'], $row['icon_name']),
            new Color($row['hue'], $row['saturation'], $row['brightness']),
            (int)$row['user_rate'],
            $row['img_url'],
            (int)$row['id'],
        );
    }

    /* Vérifie qu'un vêtement appartient bien à un utilisateur. */
    public function isOwnedBy(int $itemId, int $userId): bool {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) AS count FROM items WHERE id = :id AND user_id = :user_id AND is_deleted = false");
            $stmt->execute(['id' => $itemId, 'user_id' => $userId]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        return (int) $row['count'] > 0;
    }

    /**
     * True when the user owns at least one top, one bottom and one pair of shoes:
     * the three slots OutfitGenerator cannot leave empty (jacket and accessory are optional).
     */
    public function hasRequiredOutfitCategories(int $userId): bool {
        $requiredCategories = ['top', 'bottom', 'shoes'];
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(DISTINCT category) AS count FROM items
    WHERE user_id = :user_id AND category IN ('top', 'bottom', 'shoes') AND is_deleted = false");
            $stmt->execute(['user_id' => $userId]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        return (int) $row['count'] === count($requiredCategories);
    }

    public function getCountByUserId(int $userId): int {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM items WHERE user_id = :user_id AND is_deleted = false");
            $stmt->execute(['user_id' => $userId]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        return (int)$row['count'];
    }

    // Category is optional.
    public function getAllByUserIdAndCategory(int $userId, string $category = ''): array {

        try {
            if ($category !== '') {
                $stmt = $this->pdo->prepare("SELECT items.*, seasons.name AS season_name, seasons.avg_temperature, seasons.icon_name
    FROM items
    JOIN seasons ON items.season_id = seasons.id
    WHERE items.category = :category AND items.user_id = :user_id AND items.is_deleted = false");
                $stmt->execute(['category' => $category, 'user_id' => $userId]);
            } else {
                $stmt = $this->pdo->prepare("SELECT items.*, seasons.name AS season_name, seasons.avg_temperature, seasons.icon_name
    FROM items
    JOIN seasons ON items.season_id = seasons.id
    WHERE items.user_id = :user_id AND items.is_deleted = false");
                $stmt->execute(['user_id' => $userId]);
            }
            $rows = $stmt->fetchAll();
        } catch (PDOException $exception) {
            throw $exception;
        }

        $items = [];
        foreach ($rows as $row) {
            $items[] = new Item(
                $row['category'],
                new Season((int)$row['season_id'], $row['season_name'], (int)$row['avg_temperature'], $row['icon_name']),
                new Color($row['hue'], $row['saturation'], $row['brightness']),
                (int)$row['user_rate'],
                $row['img_url'],
                (int)$row['id'],
            );
        }
        return $items;
    }

    /*Ajoute un vêtement en base et retourne son id.*/
    public function insert(Item $item, int $userId): int {

        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO items (img_url, category, season_id, hue, saturation, brightness, user_rate, user_id)
         VALUES (:img_url, :category, :season_id, :hue, :saturation, :brightness, :user_rate, :user_id)'
            );
            $stmt->execute([
                ':img_url'    => $item->getImgUrl(),
                ':category'   => $item->getCategory(),
                ':season_id'  => $item->getSeason()->getId(),
                ':hue'        => $item->getColor()->getHue(),
                ':saturation' => $item->getColor()->getSaturation(),
                ':brightness' => $item->getColor()->getBrightness(),
                ':user_rate'  => $item->getRate(),
                ':user_id'    => $userId,
            ]);
            return (int) $this->pdo->lastInsertId();
        } catch (PDOException $exception) {
            throw $exception;
        }
    }

    /**
     * Modifie un vêtement en base avec de nouvelles données.
     */
    public function update(Item $newItem, array $rawUpload = []): bool {
        try {
            $oldItem = $this->getById($newItem->getId());
            $userToken = basename(dirname($oldItem->getImgUrl())); // "img/uploads/<token>/item_42.png" -> "<token>"

            // If image changed, move it.
            $newImage = $newItem->getImgUrl();
            if ($newImage !== $oldItem->getImgUrl()) {
                $source = $newImage !== '' ? $newImage : $rawUpload; // Use .png from API if available, else raw photo
                if (!$this->moveToActualImgPath($source, $userToken, $newItem->getId())) {
                    return false; // Failed to move the image
                }
            }

            $stmt = $this->pdo->prepare(
                'UPDATE items
                 SET category = :category, season_id = :season_id, hue = :hue,
                     saturation = :saturation, brightness = :brightness, user_rate = :user_rate
                 WHERE id = :id'
            );
            return $stmt->execute([
                ':category'   => $newItem->getCategory(),
                ':season_id'  => $newItem->getSeason()->getId(),
                ':hue'        => $newItem->getColor()->getHue(),
                ':saturation' => $newItem->getColor()->getSaturation(),
                ':brightness' => $newItem->getColor()->getBrightness(),
                ':user_rate'  => $newItem->getRate(),
                ':id'         => $newItem->getId(),
            ]);
        } catch (PDOException $exception) {
            throw $exception;
        }
    }

    /**
     * Soft delete: the row and its image stay, because past outfits still reference them.
     */
    #[Override]
    public function deleteById(int $itemId): bool {
        try {
            $stmt = $this->pdo->prepare('UPDATE items SET is_deleted = true WHERE id = :id');
            return $stmt->execute([':id' => $itemId]);
        } catch (PDOException $exception) {
            throw $exception;
        }
    }

    /**
     * Update the temporary item image path into the user's upload directory.
     * Update the database with the new path.
     */
    public function moveToActualImgPath(string|array $tmpFile, string $userToken, int $itemId): bool {
        $uploadDir = __DIR__ . '/../../public/img/uploads/' . $userToken;

        if (!is_dir($uploadDir)) { // if user folder doesn't exist, we create it
            mkdir($uploadDir, 0775, true);
        }

        $isInRepo = false; // If the image already stands in the repo (img/)
        $sourcePath = '';
        $extension = '';

        // Case 1 : We got a response from the API
        if (is_string($tmpFile)) {
            // basename() strips any path traversal without needing complex prefix checks
            $tmpFilename = basename($tmpFile);
            $candidatePath = __DIR__ . '/../../public/img/tmp/' . $tmpFilename;
            if (file_exists($candidatePath) && $tmpFilename !== '') {
                $sourcePath = $candidatePath;
                $extension = 'png';
                $isInRepo = true;
            }
        }
        // Case 2 : We fallback on the raw file
        else if (empty($sourcePath) && is_array($tmpFile) && is_uploaded_file($tmpFile['tmp_name'])) {
            $mime = mime_content_type($tmpFile['tmp_name']);
            $sourcePath = $tmpFile['tmp_name'];
            $extension = ALLOWED_IMAGE_TYPES[$mime];
        }
        // Case 3 : Unknown Error
        else {
            return false;
        }

        // Relative path for database (ex: img/uploads/user_1/item_42.png)
        $dbPath = 'img/uploads/' . $userToken . '/item_' . $itemId . '.' . $extension;
        $destFullPath = $uploadDir . '/item_' . $itemId . '.' . $extension;

        $moved = $isInRepo ? rename($sourcePath, $destFullPath) : move_uploaded_file($sourcePath, $destFullPath);

        if (!$moved) {
            return false;
        }

        try {
            $stmt = $this->pdo->prepare('UPDATE items SET img_url = :img_url WHERE id = :id');
            return $stmt->execute([
                ':img_url' => $dbPath,
                ':id'      => $itemId,
            ]);
        } catch (PDOException $exception) {
            throw $exception;
        }
    }
}
