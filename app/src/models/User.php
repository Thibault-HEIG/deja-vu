<?php
require_once __DIR__ . '/../autoLoader.php';

/**
 * User class representing a user.
 */

class User {
    private ?int $id;
    private string $name;
    private string $secretToken;
    private string $email;
    private string $password;
    private string $role;

    public function __construct(
        string $name,
        string $email = '',
        string $hashedPassword = '',
        ?int $id = null,
        string $secretToken = '',
        string $role = 'user'
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->secretToken = $secretToken;
        $this->email = $email;
        $this->password = $hashedPassword;
        $this->role = $role;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getSecretToken(): string {
        return $this->secretToken;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function setPassword(string $hashedPassword): void {
        $this->password = $hashedPassword;
    }

    public function getRole(): string {
        return $this->role;
    }
}
