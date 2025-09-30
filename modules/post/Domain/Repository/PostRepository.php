<?php

namespace Modules\Post\Domain\Repository;

use Modules\Usuarios\Domain\Repository\BaseRepository;

require_once 'modules/usuarios/Domain/Repository/BaseRepository.php';
require_once 'modules/post/Domain/Entity/Post.php';

interface PostRepository extends BaseRepository
{
    public function findPublished(): array;
    public function findByTitle(string $title): array;
    public function findRecent(int $limit = 10): array;
    public function update(mixed $entity): void;
    public function count(): int;
    public function findPaginated(int $page, int $limit): array;
    public function search(string $query): array;
    public function findPublishedPaginated(int $page, int $limit): array;
}