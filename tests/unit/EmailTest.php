<?php

require_once 'modules/usuarios/Domain/ValueObject/Email.php';

use PHPUnit\Framework\TestCase;

class EmailTest extends TestCase {
    public function testValidEmail() {
        $email = new Email('test@example.com');
        $this->assertEquals('test@example.com', $email->getValue());
    }

    public function testInvalidEmailThrowsException() {
        $this->expectException(InvalidArgumentException::class);
        new Email('invalid-email');
    }

    public function testEquals() {
        $email1 = new Email('test@example.com');
        $email2 = new Email('test@example.com');
        $email3 = new Email('other@example.com');

        $this->assertTrue($email1->equals($email2));
        $this->assertFalse($email1->equals($email3));
    }
}