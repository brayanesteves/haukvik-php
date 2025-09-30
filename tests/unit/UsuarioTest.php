<?php

require_once 'src/Domain/Shared/Event/DomainEvent.php';
require_once 'src/Domain/Shared/Entity/Entity.php';
require_once 'modules/usuarios/Domain/ValueObject/Email.php';
require_once 'modules/usuarios/Domain/ValueObject/Password.php';
require_once 'modules/usuarios/Domain/Event/UsuarioCreated.php';
require_once 'modules/usuarios/Domain/Event/UsuarioPasswordChanged.php';
require_once 'modules/usuarios/Domain/Event/UsuarioProfileUpdated.php';
require_once 'src/Application/Shared/Exception/AppDomainException.php';
require_once 'modules/usuarios/Domain/Entity/Usuario.php';

use PHPUnit\Framework\TestCase;

class UsuarioTest extends TestCase {
    public function testUsuarioCreation() {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $usuario = new Usuario(1, $email, $password, 'John', 'Doe', 1);

        $this->assertEquals(1, $usuario->getId());
        $this->assertEquals('test@example.com', $usuario->getEmail()->getValue());
        $this->assertEquals('John', $usuario->getNombre());
        $this->assertEquals('Doe', $usuario->getApellido());
        $this->assertEquals(1, $usuario->getRolId());
    }


    public function testChangePassword() {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $usuario = new Usuario(1, $email, $password, 'John', 'Doe', 1);

        $usuario->changePassword('newpassword456');
        $this->assertTrue($usuario->verifyPassword('newpassword456'));

        $events = $usuario->getDomainEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(UsuarioPasswordChanged::class, $events[0]);
    }

    public function testChangePasswordEmptyThrowsException() {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $usuario = new Usuario(1, $email, $password, 'John', 'Doe', 1);

        $this->expectException(AppDomainException::class);
        $usuario->changePassword('');
    }

    public function testUpdateProfile() {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $usuario = new Usuario(1, $email, $password, 'John', 'Doe', 1);

        $usuario->updateProfile('Jane', 'Smith');
        $this->assertEquals('Jane', $usuario->getNombre());
        $this->assertEquals('Smith', $usuario->getApellido());

        $events = $usuario->getDomainEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(UsuarioProfileUpdated::class, $events[0]);
    }

    public function testGetFullName() {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $usuario = new Usuario(1, $email, $password, 'John', 'Doe', 1);

        $this->assertEquals('John Doe', $usuario->getFullName());
    }

    public function testIsAdmin() {
        $email = new Email('test@example.com');
        $password = new Password('password123');
        $admin = new Usuario(1, $email, $password, 'John', 'Doe', 1);
        $user = new Usuario(2, $email, $password, 'Jane', 'Smith', 2);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($user->isAdmin());
    }

    public function testEmptyNombreThrowsException() {
        $email = new Email('test@example.com');
        $password = new Password('password123');

        $this->expectException(AppDomainException::class);
        new Usuario(1, $email, $password, '', 'Doe', 1);
    }

    public function testEmptyApellidoThrowsException() {
        $email = new Email('test@example.com');
        $password = new Password('password123');

        $this->expectException(AppDomainException::class);
        new Usuario(1, $email, $password, 'John', '', 1);
    }

    public function testInvalidRolIdThrowsException() {
        $email = new Email('test@example.com');
        $password = new Password('password123');

        $this->expectException(AppDomainException::class);
        new Usuario(1, $email, $password, 'John', 'Doe', 0);
    }
}