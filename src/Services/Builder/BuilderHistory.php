<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\UndoStack;

/**
 * Thin domain facade over the server-side undo stack.
 */
final class BuilderHistory
{
    public function __construct(private readonly UndoStack $stack)
    {
    }

    public function push(EditorState $state): void
    {
        $this->stack->push($state->pageId, $state->document);
    }

    public function restore(EditorState $state, int $delta): bool
    {
        $entry = $this->stack->restore($state->pageId, $delta);

        if ($entry === null) {
            return false;
        }

        $state->document = $entry;

        return true;
    }

    public function commit(int|string|null $pageId, array $document): void
    {
        $this->stack->commit($pageId, $document);
    }
}
