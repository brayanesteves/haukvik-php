<?php

require_once 'src/Domain/Shared/Event/DomainEvent.php';
require_once 'src/Domain/Shared/Entity/Entity.php';
require_once 'modules/post/Domain/ValueObject/Title.php';
require_once 'modules/post/Domain/ValueObject/Content.php';
require_once 'modules/post/Domain/ValueObject/Image.php';
require_once 'modules/post/Domain/Event/PostCreated.php';
require_once 'modules/post/Domain/Event/PostUpdated.php';
require_once 'modules/post/Domain/Event/PostDeleted.php';
require_once 'src/Application/Shared/Exception/AppDomainException.php';
require_once 'modules/post/Domain/Entity/Post.php';

use PHPUnit\Framework\TestCase;

class PostTest extends TestCase {
    public function testPostCreation() {
        $title = new Title('Test Title');
        $content = new Content('Test content');
        $image = new Image('path/to/image.jpg');
        $post = new Post(1, $title, $content, $image, false);

        $this->assertEquals(1, $post->getId());
        $this->assertEquals('Test Title', $post->getTitle()->getValue());
        $this->assertEquals('Test content', $post->getContent()->getValue());
        $this->assertEquals('path/to/image.jpg', $post->getImage()->getPath());
        $this->assertFalse($post->isPublished());
    }


    public function testUpdateContent() {
        $title = new Title('Test Title');
        $content = new Content('Test content');
        $post = new Post(1, $title, $content);

        $newTitle = new Title('New Title');
        $newContent = new Content('New content');
        $post->updateContent($newTitle, $newContent);

        $this->assertEquals('New Title', $post->getTitle()->getValue());
        $this->assertEquals('New content', $post->getContent()->getValue());

        $events = $post->getDomainEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(PostUpdated::class, $events[0]);
    }

    public function testPublish() {
        $title = new Title('Test Title');
        $content = new Content('Test content');
        $post = new Post(1, $title, $content);

        $post->publish();
        $this->assertTrue($post->isPublished());
    }

    public function testPublishAlreadyPublishedThrowsException() {
        $title = new Title('Test Title');
        $content = new Content('Test content');
        $post = new Post(1, $title, $content, null, true);

        $this->expectException(AppDomainException::class);
        $post->publish();
    }

    public function testUnpublish() {
        $title = new Title('Test Title');
        $content = new Content('Test content');
        $post = new Post(1, $title, $content, null, true);

        $post->unpublish();
        $this->assertFalse($post->isPublished());
    }

    public function testDelete() {
        $title = new Title('Test Title');
        $content = new Content('Test content');
        $post = new Post(1, $title, $content);

        $post->delete();
        $events = $post->getDomainEvents();
        $this->assertCount(1, $events);
        $this->assertInstanceOf(PostDeleted::class, $events[0]);
    }

    public function testGetWordCount() {
        $content = new Content('This is a test content with several words');
        $post = new Post(1, new Title('Title'), $content);

        $this->assertEquals(8, $post->getWordCount());
    }

    public function testHasImage() {
        $title = new Title('Test Title');
        $content = new Content('Test content');
        $postWithImage = new Post(1, $title, $content, new Image('path.jpg'));
        $postWithoutImage = new Post(2, $title, $content);

        $this->assertTrue($postWithImage->hasImage());
        $this->assertFalse($postWithoutImage->hasImage());
    }

    public function testGetExcerpt() {
        $longContent = str_repeat('word ', 50);
        $content = new Content($longContent);
        $post = new Post(1, new Title('Title'), $content);

        $excerpt = $post->getExcerpt(20);
        $this->assertStringEndsWith('...', $excerpt);
        $this->assertLessThanOrEqual(23, strlen($excerpt));
    }
}