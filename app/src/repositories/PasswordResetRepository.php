<?php
require_once __DIR__ . '/../autoLoader.php';

class PasswordResetRepository extends Repository {
    private int $userId;

    public function __construct(int $userId) {
        parent::__construct();
        $this->userId = $userId;
    }

    public function storeHashedToken(string $hashedToken, int $expireInMinutes = 60): void {
        $stmt = $this->pdo->prepare(
            'INSERT INTO password_resets (hashed_token, expires_at, user_id)
            VALUES (:hashed_token, DATE_ADD(NOW(), INTERVAL :minutes MINUTE), :user_id)'
        );
        $stmt->execute([
            'hashed_token' => $hashedToken,
            'minutes' => $expireInMinutes,
            'user_id' => $this->userId,
        ]);
    }
}
