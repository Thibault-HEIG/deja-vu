<?php
require_once __DIR__ . '/../utilsFunctions.php';

class SeasonRepository extends Repository implements IGet {

    public function getAll(): array {
        try {
            $stmt = $this->pdo->query("SELECT * FROM seasons ORDER BY id;");
            $rows = $stmt->fetchAll();
        } catch (PDOException $exception) {
            throw $exception;
        }

        $seasons = [];
        foreach ($rows as $row) {
            $seasons[] = new Season(
                (int)$row['id'],
                $row['name'],
                (int)$row['avg_temperature'],
                $row['icon_url']
            );
        }
        return $seasons;
    }

    #[Override]
    public function getById(int $seasonId): ?Season {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM seasons WHERE id = :id");
            $stmt->execute(['id' => $seasonId]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }
        if (!$row) {
            return null;
        }
        return new Season((int)$row['id'], $row['name'], (int)$row['avg_temperature'], $row['icon_url']);
    }

    public function getSeasonsIds(): array {
        return ['spring' => 1, 'summer' => 2, 'autumn' => 3, 'winter' => 4]; // As stored in the database
    }

    public function getMaxTemperatureDifference(): int {
        try {
            $stmt = $this->pdo->query("SELECT MAX(avg_temperature) AS max, MIN(avg_temperature) AS min FROM seasons;");
            $results = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }
        return (int) $results['max'] - (int) $results['min'];
    }

    #[Override]
    public function getTotalCount(): int {
        try {
            $row = $this->pdo->query('SELECT COUNT(*) AS total FROM seasons')->fetch();
            return (int) $row['total'] ?? 0;
        } catch (PDOException $exception) {
            throw $exception;
        }
    }
}
