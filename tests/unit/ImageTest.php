<?php

require_once 'modules/post/Domain/ValueObject/Image.php';

use PHPUnit\Framework\TestCase;

class ImageTest extends TestCase {
    public function testValidImagePath() {
        $image = new Image('path/to/image.jpg');
        $this->assertEquals('path/to/image.jpg', $image->getPath());
        $this->assertFalse($image->isEmpty());
    }

    public function testEmptyImagePath() {
        $image = new Image('');
        $this->assertEquals('', $image->getPath());
        $this->assertTrue($image->isEmpty());
    }

    public function testInvalidImagePathThrowsException() {
        $this->expectException(InvalidArgumentException::class);
        new Image('invalid path!@#');
    }

    public function testEquals() {
        $image1 = new Image('path1.jpg');
        $image2 = new Image('path1.jpg');
        $image3 = new Image('path2.jpg');

        $this->assertTrue($image1->equals($image2));
        $this->assertFalse($image1->equals($image3));
    }
}