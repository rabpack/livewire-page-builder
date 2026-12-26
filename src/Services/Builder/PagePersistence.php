<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Models\BuilderPage;
use Illuminate\Support\Facades\Schema;

/**
 * Persists the builder document and owns the update authorization check.
 */
final class PagePersistence
{
    public function __construct(private readonly BuilderHistory $history)
    {
    }

    public function authorizeUpdate(): void
    {
        $permission = (string) config('page-builder.update_permission', '');

        abort_unless(
            auth()->check() && ($permission === '' || auth()->user()->can($permission)),
            403
        );
    }

    public function save(EditorState $state): void
    {
        $this->authorizeUpdate();
        $this->history->commit($state->pageId, $state->document);

        if (! $state->pageId) {
            return;
        }

        $modelClass = config('page-builder.model', BuilderPage::class);
        $page = $modelClass::findOrFail($state->pageId);
        $attributes = [config('page-builder.document_column', 'document') => $state->document];
        $settingsColumn = config('page-builder.settings_column', 'settings');

        if (Schema::hasColumn($page->getTable(), $settingsColumn)) {
            $attributes[$settingsColumn] = $state->pageSettings;
        }

        $page->fill($attributes)->save();
        $state->savedAt = now()->format('H:i');
    }
}
