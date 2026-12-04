<?php

namespace Elearnac\PageBuilder\Services;

use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

/**
 * Page scoped undo/redo stack that lives on the server.
 *
 * The stack used to be a public Livewire property, so every reaction shipped
 * up to thirty full copies of the document to the browser inside wire:snapshot
 * (megabytes per request on a real page). The builder then had to morph a multi
 * megabyte HTML string carrying that payload, which is what emptied the canvas
 * while an upload was running. The stack is therefore stored in the cache,
 * compressed, and never reaches the wire.
 *
 * Losing it (cache flush, expiry) only costs undo history — the document
 * itself is persisted by the builder on every change.
 */
final class UndoStack
{
    private const KEY_PREFIX = 'page-builder:undo:';

    private const MAX_ENTRIES = 30;

    private const TTL_HOURS = 168;

    /**
     * Snapshot the document before a mutation so undo can return to it.
     */
    public function push(int|string|null $pageId, array $document): void
    {
        $this->append($pageId, $this->state($pageId), $document);
    }

    /**
     * Record the document after a mutation, skipping the no-op case where the
     * current entry already holds exactly this state (undo/redo restores).
     */
    public function commit(int|string|null $pageId, array $document): void
    {
        $state = $this->state($pageId);

        if (($state['entries'][$state['index']] ?? null) === $document) {
            return;
        }

        $this->append($pageId, $state, $document);
    }

    /**
     * @param  array{entries: array<int, array>, index: int}  $state
     */
    private function append(int|string|null $pageId, array $state, array $document): void
    {
        $entries = array_slice($state['entries'], 0, $state['index'] + 1);
        $entries[] = $document;

        if (count($entries) > self::MAX_ENTRIES) {
            $entries = array_slice($entries, count($entries) - self::MAX_ENTRIES);
        }

        $this->save($pageId, $entries, count($entries) - 1);
    }

    /**
     * Move the cursor by -1 (undo) or +1 (redo) and return the document it
     * lands on, or null when the cursor cannot move that far.
     */
    public function restore(int|string|null $pageId, int $delta): ?array
    {
        $state = $this->state($pageId);
        $target = $state['index'] + $delta;

        if ($target < 0 || $target >= count($state['entries'])) {
            return null;
        }

        $this->save($pageId, $state['entries'], $target);

        return $state['entries'][$target];
    }

    /** @return array{entries: array<int, array>, index: int} */
    private function state(int|string|null $pageId): array
    {
        $raw = $this->cache()->get($this->key($pageId));

        if (! is_string($raw) || $raw === '') {
            return ['entries' => [], 'index' => -1];
        }

        // A foreign or truncated cache value must degrade to an empty stack
        // instead of raising a gzdecode warning.
        $decoded = json_decode((string) @gzdecode($raw), true);

        if (! is_array($decoded) || ! is_array($decoded['entries'] ?? null)) {
            return ['entries' => [], 'index' => -1];
        }

        return [
            'entries' => array_values($decoded['entries']),
            'index' => (int) ($decoded['index'] ?? -1),
        ];
    }

    private function save(int|string|null $pageId, array $entries, int $index): void
    {
        $payload = json_encode(['entries' => array_values($entries), 'index' => $index]);

        if ($payload === false) {
            return;
        }

        $this->cache()->put(
            $this->key($pageId),
            gzencode($payload, 6),
            now()->addHours(self::TTL_HOURS)
        );
    }

    /**
     * The site's .env runs with CACHE_STORE=null, which silently discards
     * every write — undo would appear to work in tests (array store) and do
     * nothing in production. Fall back to the file store when the configured
     * one is the null driver.
     */
    private function cache(): Repository
    {
        $configured = (string) config('cache.default', 'file');

        if ($configured === '' || $configured === 'null') {
            $configured = 'file';
        }

        return Cache::store($configured);
    }

    private function key(int|string|null $pageId): string
    {
        return self::KEY_PREFIX.(string) $pageId;
    }
}
