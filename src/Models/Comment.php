<?php

namespace PiamStudio\Light\Models;

/**
 * Represents a single comment entity and acts as a Data Transfer Object (DTO)
 * capable of holding nested recursive replies for hierarchical structures.
 */
class Comment {
    /** @var int Unique identifier for the comment. */
    public int $id;

    /** @var int Reference to the associated lightning snippet. */
    public int $lightningId;

    /** @var int Reference to the author's user ID. */
    public int $userId;

    /** @var int|null Reference to a parent comment ID, enabling nested threading. */
    public ?int $parentId;

    /** @var string The actual text content of the comment. */
    public string $content;

    /** @var string The author's display name, typically retrieved via a database join. */
    public string $username;

    /** @var string Timestamp of when the comment was posted. */
    public string $createdAt;

    /** @var Comment[] Collection of child comments responding to this instance. */
    public array $replies = [];

    /**
     * Factory method that maps a raw associative database row to a structured
     * Comment instance, ensuring correct type casting for all properties.
     * * @param array $data The raw record set from the database.
     * @return self A hydrated model instance.
     */
    public static function fromArray(array $data): self {
        $instance = new self();
        $instance->id = (int)$data['id'];
        $instance->lightningId = (int)$data['lightning_id'];
        $instance->userId = (int)$data['user_id'];
        $instance->parentId = $data['parent_id'] ? (int)$data['parent_id'] : null;
        $instance->content = $data['content'];
        $instance->username = $data['username'] ?? 'Anonymous';
        $instance->createdAt = $data['created_at'];
        return $instance;
    }

    /**
     * Transforms the object and its entire recursive tree of replies into
     * a nested associative array optimized for JSON API responses.
     * * @return array The formatted data structure including all nested children.
     */
    public function toArray(): array {
        return [
            'id' => $this->id,
            'user' => $this->username,
            'content' => $this->content,
            'created_at' => $this->createdAt,
            'replies' => array_map(fn($reply) => $reply->toArray(), $this->replies)
        ];
    }
}
