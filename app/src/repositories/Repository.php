<?php
require_once __DIR__ . '/../autoLoader.php';

abstract class Repository {
    protected PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getPdo();
    }
}
