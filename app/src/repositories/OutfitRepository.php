<?php
require_once __DIR__ . '/../utilsFunctions.php';

class OutfitRepository extends Repository implements IGet {
    private ItemRepository $itemRepo;

    public function __construct(?ItemRepository $itemRepo = null) {
        parent::__construct();
        $this->itemRepo = $itemRepo ?? new ItemRepository();
    }

    public function getTotalCount(): int {
        try {
            $row = $this->pdo->query('SELECT COUNT(*) AS total FROM outfits')->fetch();
            return (int) $row['total'] ?? 0;
        } catch (PDOException $exception) {
            throw $exception;
        }
    }

    public function insert(Outfit $outfit): int {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO outfits (id_top, id_bottom, id_shoes, id_jacket, id_accessory, season_harmony, seed_item_id, season_wish_id) ' .
                'VALUES (:id_top, :id_bottom, :id_shoes, :id_jacket, :id_accessory, :season_harmony, :seed_item_id, :season_wish_id)'
            );
            $stmt->execute([
                ':id_top'         => $outfit->getTop()->getId(),
                ':id_bottom'      => $outfit->getBottom()->getId(),
                ':id_shoes'       => $outfit->getShoes()->getId(),
                ':id_jacket'      => $outfit->getJacket()?->getId(),
                ':id_accessory'   => $outfit->getAccessory()?->getId(),
                ':season_harmony' => $outfit->getSeasonHarmony(),
                ':seed_item_id'   => $outfit->getSeedItemId(),
                ':season_wish_id' => $outfit->getSeasonWishId(),
            ]);
            return (int) $this->pdo->lastInsertId();
        } catch (PDOException $exception) {
            throw $exception;
        }
    }

    #[Override]
    public function getById(int $id): ?Outfit {
        try {
            $stmt = $this->pdo->prepare('SELECT * FROM outfits WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        if (!$row) {
            return null;
        }

        return $this->createFromItemIds($row);
    }

    public function getLatestByUserId(int $userId): ?Outfit {
        try {
            $stmt = $this->pdo->prepare('
                SELECT outfits.*
                FROM outfits
                JOIN items ON outfits.id_top = items.id
                WHERE items.user_id = :user_id
                ORDER BY outfits.timestamp DESC, outfits.id DESC
                LIMIT 1
            ');
            $stmt->execute([':user_id' => $userId]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        if (!$row) {
            return null;
        }

        return $this->createFromItemIds($row);
    }

    public function getCountByUserId(int $userId): int {
        try {
            $stmt = $this->pdo->prepare('
                SELECT COUNT(*) AS count
                FROM outfits
                JOIN items ON outfits.id_top = items.id
                WHERE items.user_id = :user_id
            ');
            $stmt->execute([':user_id' => $userId]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        return (int) ($row['count'] ?? 0);
    }

    /**
     * Creates an Outfit entity from an outfits table row.
     */
    private function createFromItemIds(array $row): ?Outfit {
        $top = $this->itemRepo->getById((int)$row['id_top'], true);
        $bottom = $this->itemRepo->getById((int)$row['id_bottom'], true);
        $shoes = $this->itemRepo->getById((int)$row['id_shoes'], true);

        if ($top === null || $bottom === null || $shoes === null) { // constraints
            return null;
        }

        $jacket = $row['id_jacket'] !== null ? $this->itemRepo->getById((int)$row['id_jacket'], true) : null;
        $accessory = $row['id_accessory'] !== null ? $this->itemRepo->getById((int)$row['id_accessory'], true) : null;

        return new Outfit(
            $top,
            $bottom,
            $shoes,
            $accessory,
            $jacket,
            isset($row['season_harmony']) ? (float)$row['season_harmony'] : null,
            isset($row['seed_item_id']) ? (int)$row['seed_item_id'] : null,
            isset($row['season_wish_id']) ? (int)$row['season_wish_id'] : null,
            isset($row['id']) ? (int)$row['id'] : null,
            $row['timestamp'] ?? null
        );
    }
}
