<?php

require_once 'modules/post/Domain/ValueObject/Content.php';

use PHPUnit\Framework\TestCase;

class ContentTest extends TestCase {
    public function testValidContent() {
        $content = new Content('Test content');
        $this->assertEquals('Test content', $content->getValue());
    }

    public function testEmptyContentThrowsException() {
        $this->expectException(InvalidArgumentException::class);
        new Content('');
    }

    public function testEquals() {
        $content1 = new Content('Test');
        $content2 = new Content('Test');
        $content3 = new Content('Other');

        $this->assertTrue($content1->equals($content2));
        $this->assertFalse($content1->equals($content3));
    }
}