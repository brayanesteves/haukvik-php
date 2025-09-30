<?php

require_once __DIR__ . '/../../Domain/Repository/PostRepository.php';
require_once 'modules/post/Domain/Entity/Post.php';
require_once 'modules/post/models/indexModel.php';

class PostRepositoryAdapter implements \Modules\Post\Domain\Repository\PostRepository
{
    private PostModel $indexModel;

    public function __construct()
    {
        $this->indexModel = new PostModel();
    }

    public function save(mixed $entity): void
    {
        if (!$entity instanceof Post) {
            throw new InvalidArgumentException('Entity must be Post');
        }

        if ($entity->getId() === null) {
            // Insert new post
            $id = $this->indexModel->insertarPost(
                $entity->getTitle()->getValue(),
                $entity->getContent()->getValue(),
                $entity->getImage()?->getPath() ?? ''
            );
            // Set the generated ID back to the entity
            $entity->setId($id);
        } else {
            $this->update($entity);
        }
    }

    public function update(mixed $entity): void
    {
        if (!$entity instanceof Post) {
            throw new InvalidArgumentException('Entity must be Post');
        }

        if ($entity->getId() === null) {
            throw new InvalidArgumentException('Cannot update entity without ID');
        }

        $this->indexModel->editarPost(
            $entity->getId(),
            $entity->getTitle()->getValue(),
            $entity->getContent()->getValue()
        );
        // Note: Image update not handled in editarPost
    }

    public function findById(mixed $id): mixed
    {
        $data = $this->indexModel->getPost($id);
        if (!$data) {
            return null;
        }
        return $this->mapToEntity($data);
    }

    public function findAll(): array
    {
        $data = $this->indexModel->getPosts();
        return array_map([$this, 'mapToEntity'], $data);
    }

    public function delete(mixed $id): void
    {
        $this->indexModel->eliminarPost($id);
    }

    public function findPublished(): array
    {
        // Assuming posts table has a 'published' field, or all posts are published
        // For now, return all posts
        return $this->findAll();
    }

    public function findByTitle(string $title): array
    {
        $stmt = $this->indexModel->_db->prepare("SELECT * FROM posts WHERE titulo LIKE ?");
        $stmt->execute(['%' . $title . '%']);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, 'mapToEntity'], $data);
    }

    public function findRecent(int $limit = 10): array
    {
        $stmt = $this->indexModel->_db->prepare("SELECT * FROM posts ORDER BY id DESC LIMIT ?");
        $stmt->execute([$limit]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, 'mapToEntity'], $data);
    }

    public function count(): int
    {
        $stmt = $this->indexModel->_db->prepare("SELECT COUNT(*) FROM posts");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function findPaginated(int $page, int $limit): array
    {
        $offset = ($page - 1) * $limit;
        $stmt = $this->indexModel->_db->prepare("SELECT * FROM posts LIMIT ? OFFSET ?");
        $stmt->execute([$limit, $offset]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, 'mapToEntity'], $data);
    }

    public function search(string $query): array
    {
        $stmt = $this->indexModel->_db->prepare(
            "SELECT * FROM posts WHERE titulo LIKE ? OR cuerpo LIKE ?"
        );
        $searchTerm = '%' . $query . '%';
        $stmt->execute([$searchTerm, $searchTerm]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, 'mapToEntity'], $data);
    }

    public function findPublishedPaginated(int $page, int $limit): array
    {
        // Assuming published field exists, for now return paginated
        return $this->findPaginated($page, $limit);
    }

    private function mapToEntity(array $data): Post
    {
        return new Post(
            $data['id'],
            new Title($data['titulo']),
            new Content($data['cuerpo']),
            !empty($data['imagen']) ? new Image($data['imagen']) : null,
            isset($data['published']) ? (bool)$data['published'] : false
        );
    }
}