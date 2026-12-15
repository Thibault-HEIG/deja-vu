<?php
require_once __DIR__ . '/../utilsFunctions.php';

interface IGet {
    public function getById(int $id): ?object;
    public function getTotalCount(): int;
}
