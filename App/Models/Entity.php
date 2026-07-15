<?php

namespace App\Models;

abstract class Entity
{
    
    abstract function find(int|string $id): array|false;
    abstract function count(): int;
    abstract function where(string $column, int|string $value): array;
    // các convention khác nếu cần
}
