<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

/**
 * Mutable editor snapshot passed to builder services.
 *
 * Keeping the document, settings and selection together lets every service
 * work on plain PHP data without depending on Livewire's component lifecycle.
 */
final class EditorState
{
    public function __construct(
        public ?int $pageId = null,
        public array $document = [],
        public array $pageSettings = [],
        public ?string $selected = null,
        public string $activeParent = '',
        public ?int $activeTab = null,
        public string $activeTabPath = '',
        public string $fileKey = 'images',
        public string $filePath = 'settings.images',
        public string $device = 'desktop',
        public string $designDevice = 'desktop',
        public string $styleMode = 'light',
        public ?string $savedAt = null,
    ) {
    }
}
