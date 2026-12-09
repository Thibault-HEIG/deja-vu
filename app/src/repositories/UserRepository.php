<?php
require_once __DIR__ . '/../utilsFunctions.php';

/**
 * User repository : functions to manage users in the database.
 */
class UserRepository extends Repository implements IDelete {

    public function getTotalCount(): int {
        try {
            $row = $this->pdo->query('SELECT COUNT(*) AS total FROM users')->fetch();
            return (int) $row['total'] ?? 0;
        } catch (PDOException $exception) {
            throw $exception;
        }
    }

    #[Override]
    public function getById(int $userId): ?User {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
            $stmt->execute(['id' => $userId]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        if (!$row) {
            return null;
        }
        return new User(
            $row['name'],
            $row['email'],
            $row['password'],
            (int)$row['id'],
            $row['secret_token'] ?? '',
            $row['role']
        );
    }


    public function getByEmail(string $email): ?User {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        if (!$row) {
            return null;
        }
        return new User(
            $row['name'],
            $row['email'],
            $row['password'],
            (int)$row['id'],
            $row['secret_token'] ?? '',
            $row['role']
        );
    }

    public function insert(User $user): int {
        $secretToken = bin2hex(random_bytes(16)); 
        try {
            $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password, secret_token, role) VALUES (:name, :email, :password, :secret_token, :role)");
            $stmt->execute([
                'name' => $user->getName(),
                'email' => $user->getEmail(),
                'password' => $user->getPassword(),
                'secret_token' => $secretToken,
                'role' => $user->getRole(),
            ]);
        } catch (PDOException $exception) {
            throw $exception;
        }

        return (int) $this->pdo->lastInsertId();
    }

    public function update(User $user): bool {
        if ($user->getId() === null) {
            return false;
        }

        try {
            $stmt = $this->pdo->prepare(
                'UPDATE users SET name = :name, email = :email, password = :password, role = :role WHERE id = :id'
            );
            return $stmt->execute([
                'name' => $user->getName(),
                'email' => $user->getEmail(),
                'password' => $user->getPassword(),
                'role' => $user->getRole(),
                'id' => $user->getId(),
            ]);
        } catch (PDOException $exception) {
            throw $exception;
        }
    }

    #[Override]
    public function deleteById(int $userId): bool {
        return false; // Not implemented yet
    }

    public function getSecretToken(int $userId): ?string {
        try {
            $stmt = $this->pdo->prepare("SELECT secret_token FROM users WHERE id = :id");
            $stmt->execute(['id' => $userId]);
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        if (!$row) {
            return null;
        }
        return $row['secret_token'];
    }

    public function getDemoUserId(): int {
        try {
            $stmt = $this->pdo->query("SELECT id FROM users WHERE role = 'demo' LIMIT 1");
            $row = $stmt->fetch();
        } catch (PDOException $exception) {
            throw $exception;
        }

        if (!$row) {
            throw new Exception("Demo user not found.");
        }
        return (int) $row['id'];
    }
}
