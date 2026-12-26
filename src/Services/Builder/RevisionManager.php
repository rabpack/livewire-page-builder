<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Services\RevisionService;
use Elearnac\PageBuilder\Support\PageWidth;
use Illuminate\Database\Eloquent\Collection;

/**
 * Named page revisions: snapshot, list, restore and delete.
 */
final class RevisionManager
{
    public function __construct(
        private readonly RevisionService $revisions,
        private readonly PageSettingsManager $settings,
        private readonly DocumentTree $tree,
        private readonly DocumentGrid $grid,
        private readonly PagePersistence $persistence,
    ) {
    }

    public function forPage(EditorState $state): Collection
    {
        return $this->revisions->forPage((int) $state->pageId);
    }

    public function ensureInitialRevision(EditorState $state): void
    {
        if ($state->document === [] || $state->pageId === null || $this->revisions->forPage($state->pageId)->isNotEmpty()) {
            return;
        }

        $this->revisions->create($state->pageId, $state->document, $state->pageSettings, 'نسخه اولیه');
    }

    public function create(EditorState $state, string $label): void
    {
        $this->persistence->authorizeUpdate();
        $this->revisions->create((int) $state->pageId, $state->document, $state->pageSettings, $label);
    }

    public function owned(EditorState $state, string $id): ?object
    {
        return $this->revisions->forPage((int) $state->pageId)->firstWhere('id', (int) $id);
    }

    public function restore(EditorState $state, string $id): bool
    {
        $revision = $this->owned($state, $id);
        if (! $revision) {
            return false;
        }

        $state->document = $revision->document ?? [];
        $revisionSettings = (array) ($revision->settings ?? []);
        $state->pageSettings = array_merge($state->pageSettings, $revisionSettings);
        $this->settings->normalizeWidthUnits($state->pageSettings, $revisionSettings);
        $state->pageSettings = PageWidth::inheritUniformDeviceWidths($state->pageSettings);
        $this->settings->inheritWidthUnits($state->pageSettings);
        $state->selected = count($state->document) ? '0' : null;
        $state->activeParent = '';
        $this->grid->syncAllGrids($state);
        $this->persistence->save($state);

        return true;
    }

    public function delete(EditorState $state, string $id): bool
    {
        $this->persistence->authorizeUpdate();
        $revision = $this->owned($state, $id);
        if (! $revision) {
            return false;
        }

        $this->revisions->delete($revision);

        return true;
    }

    public function prune(array $document): array
    {
        return $this->tree->prune($document);
    }
}
