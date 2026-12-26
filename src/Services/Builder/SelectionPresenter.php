<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\ComponentRegistry;
use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Support\SliderCardElements;

/**
 * Breadcrumb and active-parent labels shown above the preview.
 */
final class SelectionPresenter
{
    public function __construct(
        private readonly ComponentRegistry $registry,
        private readonly DocumentTree $tree,
        private readonly SliderAppearanceManager $sliders,
    ) {
    }

    public function selectedTrail(EditorState $state): array
    {
        $trail = [['path' => '', 'label' => 'صفحه']];
        $cardRoot = $state->selected === null ? null : $this->sliders->sliderRootForCardPath($state, $state->selected);
        if ($cardRoot !== null) {
            $trail[] = ['path' => $cardRoot, 'label' => 'اسلایدر پیشرفته داینامیک'];
            $remainder = substr($state->selected, strlen($cardRoot.'.settings.card.'));
            $path = $cardRoot.'.settings.card';
            foreach (explode('.children.', $remainder) as $segment) {
                $path .= ($path === $cardRoot.'.settings.card' ? '.' : '.children.').$segment;
                $settings = (array) $this->tree->value($state->document, $path.'.settings', []);
                $type = (string) $this->tree->value($state->document, $path.'.type');
                $trail[] = ['path' => $path, 'label' => SliderCardElements::label($type, $settings)];
            }

            return $trail;
        }

        $segments = $state->selected === null ? [] : explode('.children.', $state->selected);
        $path = '';

        foreach ($segments as $segment) {
            $path = $path === '' ? $segment : $path.'.children.'.$segment;
            $type = (string) $this->tree->value($state->document, $path.'.type');
            $trail[] = [
                'path' => $path,
                'label' => (string) data_get($this->registry->get($type), 'label', $type),
            ];
        }

        return $trail;
    }

    public function activeParentLabel(EditorState $state): string
    {
        if ($state->activeParent === '') {
            return 'صفحه';
        }

        if (str_ends_with($state->activeParent, '.settings.card')) {
            return 'قالب کارت اسلایدر';
        }

        $type = (string) $this->tree->value($state->document, $state->activeParent.'.type');
        if ($this->sliders->sliderRootForCardPath($state, $state->activeParent) !== null) {
            return SliderCardElements::label($type, (array) $this->tree->value($state->document, $state->activeParent.'.settings', []));
        }

        return (string) data_get($this->registry->get($type), 'label', $type);
    }
}
