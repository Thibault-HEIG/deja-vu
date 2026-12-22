<?php
require_once __DIR__ . '/../autoLoader.php';

interface IGet {
    public function getById(int $id): ?object;
    public function getTotalCount(): int;
}
