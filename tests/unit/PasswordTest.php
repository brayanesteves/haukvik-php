<?php

require_once 'modules/usuarios/Domain/ValueObject/Password.php';

use PHPUnit\Framework\TestCase;

class PasswordTest extends TestCase {
    public function testPasswordHashing() {
        $plainPassword = 'password123';
        $password = new Password($plainPassword);

        $this->assertNotEquals($plainPassword, $password->getHashedValue());
        $this->assertTrue(password_verify($plainPassword, $password->getHashedValue()));
    }

    public function testPasswordVerification() {
        $plainPassword = 'password123';
        $password = new Password($plainPassword);

        $this->assertTrue($password->verify($plainPassword));
        $this->assertFalse($password->verify('wrongpassword'));
    }

    public function testCreateFromHash() {
        $hashed = password_hash('password123', PASSWORD_DEFAULT);
        $password = Password::createFromHash($hashed);

        $this->assertEquals($hashed, $password->getHashedValue());
        $this->assertTrue($password->verify('password123'));
    }
}