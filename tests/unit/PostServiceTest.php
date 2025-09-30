<?php

require_once 'modules/post/Domain/Repository/PostRepository.php';
require_once 'modules/post/Application/Service/PostService.php';

use PHPUnit\Framework\TestCase;

class PostServiceTest extends TestCase {
    public function testServiceCreation() {
        $mockPostRepo = $this->createMock(\Modules\Post\Domain\Repository\PostRepository::class);

        $service = new PostService($mockPostRepo);
        $this->assertInstanceOf(PostService::class, $service);
    }
}