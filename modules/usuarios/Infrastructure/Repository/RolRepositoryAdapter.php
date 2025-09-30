<?php

require_once __DIR__ . '/../../Domain/Repository/RolRepository.php';
require_once 'models/aclModel.php';

class RolRepositoryAdapter implements \Modules\Usuarios\Domain\Repository\RolRepository
{
    private aclModel $aclModel;

    public function __construct()
    {
        $this->aclModel = new aclModel();
    }

    public function save(mixed $entity): void
    {
        if (!$entity instanceof Rol) {
            throw new InvalidArgumentException('Entity must be Rol');
        }
        // Not implemented
        throw new Exception('Save not implemented');
    }

    public function findById(mixed $id): mixed
    {
        $data = $this->aclModel->getRole($id);
        if (!$data) {
            return null;
        }
        return $this->mapToEntity($data);
    }

    public function findAll(): array
    {
        $data = $this->aclModel->getRoles();
        return array_map([$this, 'mapToEntity'], $data);
    }

    public function delete(mixed $id): void
    {
        // Not implemented
        throw new Exception('Delete not implemented');
    }

    private function mapToEntity(array $data): Rol
    {
        return new Rol(
            $data['id_role'],
            $data['role'],
            $data['descripcion'] ?? ''
        );
    }
}