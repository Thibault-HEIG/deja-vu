<?php
require_once __DIR__ . '/../autoLoader.php';

interface IDelete {
    public function deleteById(int $id): bool;
}
