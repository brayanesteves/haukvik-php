<?php

require_once __DIR__ . '/../../Domain/Repository/UsuarioRepository.php';
require_once 'modules/usuarios/models/indexModel.php';
require_once 'modules/usuarios/models/loginModel.php';
require_once 'modules/usuarios/models/registroModel.php';

class UsuarioRepositoryAdapter implements \Modules\Usuarios\Domain\Repository\UsuarioRepository
{
    private indexModel $indexModel;
    private loginModel $loginModel;
    private registroModel $registroModel;

    public function __construct()
    {
        $this->indexModel = new indexModel();
        $this->loginModel = new loginModel();
        $this->registroModel = new registroModel();
    }

    public function save(mixed $entity): void
    {
        if (!$entity instanceof Usuario) {
            throw new InvalidArgumentException('Entity must be Usuario');
        }

        if ($entity->getId() === null) {
            // Insert new user - but legacy models expect plain password
            // For now, throw exception as we need to handle password properly
            throw new Exception('Insert not implemented - password handling needed');
        } else {
            $this->update($entity);
        }
    }

    public function update(mixed $entity): void
    {
        if (!$entity instanceof Usuario) {
            throw new InvalidArgumentException('Entity must be Usuario');
        }

        if ($entity->getId() === null) {
            throw new InvalidArgumentException('Cannot update entity without ID');
        }

        // Update user data - assuming we have a method or direct query
        $stmt = $this->registroModel->_db->prepare(
            "UPDATE usuarios SET nombre = ?, apellido = ?, email = ?, role = ? WHERE id = ?"
        );
        $stmt->execute([
            $entity->getNombre(),
            $entity->getApellido(),
            $entity->getEmail()->getValue(),
            $entity->getRolId(),
            $entity->getId()
        ]);
    }

    public function findById(mixed $id): mixed
    {
        $data = $this->indexModel->getUsuario($id);
        if (!$data) {
            return null;
        }
        return $this->mapToEntity($data[0] ?? $data);
    }

    public function findAll(): array
    {
        $data = $this->indexModel->getUsuarios();
        return array_map([$this, 'mapToEntity'], $data);
    }

    public function delete(mixed $id): void
    {
        $stmt = $this->registroModel->_db->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function findByEmail(string $email): ?\Usuario
    {
        $stmt = $this->registroModel->_db->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) {
            return null;
        }
        return $this->mapToEntity($data);
    }

    public function findByRole(int $roleId): array
    {
        $stmt = $this->registroModel->_db->prepare("SELECT * FROM usuarios WHERE role = ?");
        $stmt->execute([$roleId]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, 'mapToEntity'], $data);
    }

    public function findActiveUsers(): array
    {
        // Assuming there's an 'active' field, or all users are active
        return $this->findAll();
    }

    public function existsByEmail(string $email): bool
    {
        $stmt = $this->registroModel->_db->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    public function count(): int
    {
        $stmt = $this->registroModel->_db->prepare("SELECT COUNT(*) FROM usuarios");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    public function findPaginated(int $page, int $limit): array
    {
        $offset = ($page - 1) * $limit;
        $stmt = $this->registroModel->_db->prepare("SELECT * FROM usuarios LIMIT ? OFFSET ?");
        $stmt->execute([$limit, $offset]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, 'mapToEntity'], $data);
    }

    public function searchByName(string $query): array
    {
        $stmt = $this->registroModel->_db->prepare(
            "SELECT * FROM usuarios WHERE nombre LIKE ? OR apellido LIKE ?"
        );
        $searchTerm = '%' . $query . '%';
        $stmt->execute([$searchTerm, $searchTerm]);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return array_map([$this, 'mapToEntity'], $data);
    }

    private function mapToEntity(array $data): Usuario
    {
        return new Usuario(
            $data['id'],
            new Email($data['email']),
            Password::createFromHash($data['pass']),
            $data['nombre'],
            $data['apellido'] ?? '',
            (int)$data['role']
        );
    }
}