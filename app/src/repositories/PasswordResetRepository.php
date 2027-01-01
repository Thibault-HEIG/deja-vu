<?php
require_once __DIR__ . '/../autoLoader.php';

class PasswordResetRepository extends Repository {

    public function __construct() {
        parent::__construct();
    }

    public function storeToken(string $token, int $userId, int $expireInMinutes = 60): void {
        $hashedToken = hash('sha256', $token);
        $stmt = $this->pdo->prepare(
            'INSERT INTO password_resets (hashed_token, expires_at, user_id)
            VALUES (:hashed_token, DATE_ADD(NOW(), INTERVAL :minutes MINUTE), :user_id)'
        );
        $stmt->execute([
            'hashed_token' => $hashedToken,
            'minutes' => $expireInMinutes,
            'user_id' => $userId,
        ]);
    }

    public function verifyToken(string $token): ?int {
        $hashedToken = hash('sha256', $token);

        $sql = "SELECT * FROM password_resets WHERE hashed_token = :hashed_token AND expires_at > NOW();";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['hashed_token' => $hashedToken]);
        $row = $stmt->fetch();

        if ($row) {
            return $row['user_id'];
        }
        return null;
    }

    public function updatePassword(string $password, int $userId): void {
        $userRepo = new UserRepository();

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $user = $userRepo->getById($userId);
        $user->setPassword($hashedPassword);
        $userRepo->update($user);
    }

    public function deleteUserTokens(int $userId): void {
        $sql = "DELETE FROM password_resets WHERE user_id = :user_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
    }
}
