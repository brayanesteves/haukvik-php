<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';
require_once 'modules/usuarios/Application/DTO/CreateUsuarioRequest.php';

use PHPUnit\Framework\TestCase;

class CreateUsuarioRequestTest extends TestCase {
    public function testCreation() {
        $dto = new CreateUsuarioRequest('test@example.com', 'password123', 'John', 'Doe', 1);

        $this->assertEquals('test@example.com', $dto->email);
        $this->assertEquals('password123', $dto->password);
        $this->assertEquals('John', $dto->nombre);
        $this->assertEquals('Doe', $dto->apellido);
        $this->assertEquals(1, $dto->rolId);
    }

    public function testToArray() {
        $dto = new CreateUsuarioRequest('test@example.com', 'password123', 'John', 'Doe', 1);

        $array = $dto->toArray();
        $expected = [
            'email' => 'test@example.com',
            'password' => 'password123',
            'nombre' => 'John',
            'apellido' => 'Doe',
            'rolId' => 1
        ];

        $this->assertEquals($expected, $array);
    }
}