<?php

namespace Elearnac\PageBuilder\Services;

use Elearnac\PageBuilder\Models\PageRevision;
use Illuminate\Database\Eloquent\Collection;

final class RevisionService
{
    /** @return Collection<int, PageRevision> */
    public function forPage(int|string $pageId): Collection
    {
        return PageRevision::query()
            ->where('page_id', (string) $pageId)
            ->orderByDesc('id')
            ->get();
    }

    public function create(int|string $pageId, array $document, array $settings, string $label): PageRevision
    {
        return PageRevision::query()->create([
            'page_id' => (string) $pageId,
            'label' => $label,
            'user_id' => auth()->id(),
            'block_count' => count($document),
            'document' => $document,
            'settings' => $settings,
        ]);
    }

    public function delete(PageRevision $revision): void
    {
        $revision->delete();
    }
}
