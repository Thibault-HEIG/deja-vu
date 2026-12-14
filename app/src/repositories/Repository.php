<?php
require_once __DIR__ . '/../utilsFunctions.php';

abstract class Repository {
    protected PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getPdo();
    }
}
