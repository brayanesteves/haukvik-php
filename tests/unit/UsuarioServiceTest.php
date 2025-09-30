<?php

require_once 'modules/usuarios/Domain/Repository/UsuarioRepository.php';
require_once 'modules/usuarios/Domain/Repository/RolRepository.php';
require_once 'modules/usuarios/Application/Service/UsuarioService.php';

use PHPUnit\Framework\TestCase;

class UsuarioServiceTest extends TestCase {
    public function testServiceCreation() {
        $mockUsuarioRepo = $this->createMock(\Modules\Usuarios\Domain\Repository\UsuarioRepository::class);
        $mockRolRepo = $this->createMock(\Modules\Usuarios\Domain\Repository\RolRepository::class);

        $service = new UsuarioService($mockUsuarioRepo, $mockRolRepo);
        $this->assertInstanceOf(UsuarioService::class, $service);
    }
}