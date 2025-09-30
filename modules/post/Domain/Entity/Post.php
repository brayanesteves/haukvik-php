<?php

require_once 'src/Domain/Shared/Entity/Entity.php';
require_once 'modules/post/Domain/ValueObject/Title.php';
require_once 'modules/post/Domain/ValueObject/Content.php';
require_once 'modules/post/Domain/ValueObject/Image.php';
require_once 'modules/post/Domain/Event/PostCreated.php';
require_once 'modules/post/Domain/Event/PostUpdated.php';
require_once 'modules/post/Domain/Event/PostDeleted.php';
require_once 'src/Application/Shared/Exception/AppDomainException.php';

class Post extends Entity {
    private Title $title;
    private Content $content;
    private ?Image $image;
    private bool $published = false;

    public function __construct($id, Title $title, Content $content, ?Image $image = null, bool $published = false) {
        parent::__construct($id);
        $this->title = $title;
        $this->content = $content;
        $this->image = $image;
        $this->published = $published;

        $this->ensureInvariants();

        if ($id === null) {
            $this->addDomainEvent(new PostCreated($this->id, $this->title->getValue()));
        }
    }

    public function getTitle(): Title { return $this->title; }
    public function getContent(): Content { return $this->content; }
    public function getImage(): ?Image { return $this->image; }
    public function isPublished(): bool { return $this->published; }

    public function updateContent(Title $title, Content $content, ?Image $image = null): void {
        $changes = [];

        if (!$this->title->equals($title)) {
            $changes['title'] = ['old' => $this->title->getValue(), 'new' => $title->getValue()];
            $this->title = $title;
        }

        if (!$this->content->equals($content)) {
            $changes['content'] = ['old' => $this->content->getValue(), 'new' => $content->getValue()];
            $this->content = $content;
        }

        if (($this->image === null && $image !== null) ||
            ($this->image !== null && $image === null) ||
            ($this->image !== null && $image !== null && !$this->image->equals($image))) {
            $changes['image'] = ['old' => $this->image?->getPath(), 'new' => $image?->getPath()];
            $this->image = $image;
        }

        if (!empty($changes)) {
            $this->markAsModified();
            $this->addDomainEvent(new PostUpdated($this->id, $changes));
        }
    }

    public function publish(): void {
        if ($this->published) {
            throw new AppDomainException('Post is already published');
        }
        $this->published = true;
        $this->markAsModified();
        // Could add PostPublished event if needed
    }

    public function unpublish(): void {
        if (!$this->published) {
            throw new AppDomainException('Post is not published');
        }
        $this->published = false;
        $this->markAsModified();
    }

    public function delete(): void {
        $this->addDomainEvent(new PostDeleted($this->id));
    }

    public function getWordCount(): int {
        return str_word_count($this->content->getValue());
    }

    public function hasImage(): bool {
        return $this->image !== null && !$this->image->isEmpty();
    }

    public function getExcerpt(int $length = 150): string {
        $content = $this->content->getValue();
        if (strlen($content) <= $length) {
            return $content;
        }
        return substr($content, 0, $length) . '...';
    }

    private function ensureInvariants(): void {
        // Invariants are enforced by value objects, but we can add more
        if ($this->published && empty($this->content->getValue())) {
            throw new AppDomainException('Cannot publish post with empty content');
        }
    }
}