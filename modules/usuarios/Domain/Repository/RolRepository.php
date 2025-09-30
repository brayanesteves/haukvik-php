<?php

namespace Modules\Usuarios\Domain\Repository;

require_once __DIR__ . '/BaseRepository.php';
require_once 'modules/usuarios/Domain/Entity/Rol.php';

interface RolRepository extends BaseRepository
{
    // No additional domain-specific methods for Rol
}