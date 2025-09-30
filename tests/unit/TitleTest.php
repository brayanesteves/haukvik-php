<?php

require_once 'modules/post/Domain/ValueObject/Title.php';

use PHPUnit\Framework\TestCase;

class TitleTest extends TestCase {
    public function testValidTitle() {
        $title = new Title('Test Title');
        $this->assertEquals('Test Title', $title->getValue());
    }

    public function testEmptyTitleThrowsException() {
        $this->expectException(InvalidArgumentException::class);
        new Title('');
    }

    public function testTooLongTitleThrowsException() {
        $this->expectException(InvalidArgumentException::class);
        new Title(str_repeat('a', 256));
    }

    public function testEquals() {
        $title1 = new Title('Test');
        $title2 = new Title('Test');
        $title3 = new Title('Other');

        $this->assertTrue($title1->equals($title2));
        $this->assertFalse($title1->equals($title3));
    }
}