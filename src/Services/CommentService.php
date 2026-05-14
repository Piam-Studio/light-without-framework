<?php

namespace PiamStudio\Light\Services;

/**
 * Domain service dedicated to processing comment structures, specifically
 * handling the transformation of flat data into hierarchical representations.
 */
class CommentService {

    /**
     * Transforms a flat list of comment objects into a nested recursive tree
     * structure by matching parent identifiers with child records across
     * multiple depth levels.
     * * @param \PiamStudio\Light\Models\Comment[] $comments The full collection of comments retrieved from the database.
     * @param int|null $parentId The current level's parent identifier used for recursion (defaults to null for root level).
     * @return \PiamStudio\Light\Models\Comment[] A hierarchical array of comment models with populated reply chains.
     */
    public function buildTree(array $comments, ?int $parentId = null): array {
        $branch = [];

        foreach ($comments as $comment) {
            if ($comment->parentId === $parentId) {
                $comment->replies = $this->buildTree($comments, $comment->id);
                $branch[] = $comment;
            }
        }

        return $branch;
    }
}
