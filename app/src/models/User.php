<?php

/**
 * User class representing a user.
 */

class User {
    private ?int $id;
    private string $name;
    private string $secretToken;
    private string $email;
    private string $password;

    public function __construct(string $name, ?int $id = null, string $secretToken = '', string $email = '', string $password = '') {        $this->id = $id;
        $this->name = $name;
        $this->secretToken = $secretToken;
        $this->email = $email;
        $this->password = $password;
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
}
