<?php
require_once __DIR__ . '/../utilsFunctions.php';

interface IDelete {
    public function deleteById(int $id): bool;
}
