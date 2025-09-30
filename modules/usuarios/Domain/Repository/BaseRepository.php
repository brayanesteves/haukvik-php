<?php

namespace Modules\Usuarios\Domain\Repository;

interface BaseRepository
{
    public function save(mixed $entity): void;
    public function findById(mixed $id): mixed;
    public function findAll(): array;
    public function delete(mixed $id): void;
}