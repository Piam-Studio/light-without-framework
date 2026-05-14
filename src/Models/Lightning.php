<?php

namespace PiamStudio\Light\Models;

/**
 * Represents a code snippet entity and serves as a Data Transfer Object (DTO)
 * that aggregates associated comments for a unified presentation.
 */
class Lightning {
    /** @var int Unique identifier for the lightning snippet. */
    public int $id;

    /** @var int Reference to the author's user ID. */
    public int $userId;

    /** @var string The descriptive title of the snippet. */
    public string $title;

    /** @var string The raw code or text content. */
    public string $codeContent;

    /** @var string The programming language used for syntax highlighting. */
    public string $language;

    /** @var string Timestamp of when the snippet was created. */
    public string $createdAt;

    /** @var Comment[] Hierarchical collection of comments associated with this snippet. */
    public array $comments = [];

    /**
     * Factory method that hydrations a new Lightning instance using data from
     * a raw database record, ensuring strict type consistency.
     * * @param array $data The raw associative array from the database.
     * @return self A fully populated model instance.
     */
    public static function fromArray(array $data): self {
        $instance = new self();
        $instance->id = (int)$data['id'];
        $instance->userId = (int)$data['user_id'];
        $instance->title = $data['title'];
        $instance->codeContent = $data['code_content'];
        $instance->language = $data['language'] ?? 'plaintext';
        $instance->createdAt = $data['created_at'];
        return $instance;
    }

    /**
     * Serializes the model and its associated comment tree into a nested
     * associative array suitable for standardized JSON API responses.
     * * @return array The formatted data structure including mapped comment entities.
     */
    public function toArray(): array {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'code' => $this->codeContent,
            'language' => $this->language,
            'comments' => array_map(fn($c) => is_array($c) ? $c : $c->toArray(), $this->comments)
        ];
    }

    /**
     * Generates a truncated version of the title for UI components where
     * space is limited, appending an ellipsis if the limit is exceeded.
     * * @return string The shortened title string.
     */
    public function getShortTitle(): string {
        return strlen($this->title) > 20 ? substr($this->title, 0, 17) . '...' : $this->title;
    }
}
