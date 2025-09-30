<?php

namespace Modules\Usuarios\Domain\Repository;

require_once __DIR__ . '/BaseRepository.php';
require_once 'modules/usuarios/Domain/Entity/Usuario.php';

interface UsuarioRepository extends BaseRepository
{
    public function findByEmail(string $email): ?\Usuario;
    public function findByRole(int $roleId): array;
    public function findActiveUsers(): array;
    public function update(mixed $entity): void;
    public function existsByEmail(string $email): bool;
    public function count(): int;
    public function findPaginated(int $page, int $limit): array;
    public function searchByName(string $query): array;
}