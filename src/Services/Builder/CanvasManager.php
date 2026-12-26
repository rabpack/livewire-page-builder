<?php

declare(strict_types=1);

namespace Elearnac\PageBuilder\Services\Builder;

use Elearnac\PageBuilder\Services\DocumentTree;
use Elearnac\PageBuilder\Support\FreeCanvas;

/**
 * Moves, resizes and places children of the free canvas board.
 */
final class CanvasManager
{
    public function __construct(
        private readonly DocumentTree $tree,
        private readonly BuilderHistory $history,
        private readonly PagePersistence $persistence,
        private readonly MediaManager $media,
    ) {
    }

    public function isCanvasChild(EditorState $state, ?string $path): bool
    {
        if ($path === null || $path === '') {
            return false;
        }

        $parent = $this->tree->parent($path);

        return $parent !== null && $this->tree->value($state->document, $parent.'.type') === 'canvas';
    }

    public function placeCanvasChild(EditorState $state, string $path, array $position): void
    {
        if (! $this->isCanvasChild($state, $path)) {
            return;
        }

        $point = FreeCanvas::fromDrop($position['unit'] ?? FreeCanvas::DEFAULT_UNIT, $position['x'] ?? 0, $position['y'] ?? 0);

        $this->tree->setValue($state->document, $path.'.settings.canvas_unit', $point['unit']);
        $this->tree->setValue($state->document, $path.'.settings.canvas_x', $point['x']);
        $this->tree->setValue($state->document, $path.'.settings.canvas_y', $point['y']);
    }

    public function nudgeCanvasPosition(EditorState $state, string $axis, float $delta): void
    {
        if (! $this->isCanvasChild($state, $state->selected) || ! in_array($axis, ['x', 'y'], true)) {
            return;
        }

        $position = FreeCanvas::position((array) $this->tree->value($state->document, $state->selected.'.settings', []));
        $position[$axis] += $delta;
        $point = FreeCanvas::fromDrop($position['unit'], $position['x'], $position['y']);

        $this->history->push($state);
        $this->tree->setValue($state->document, $state->selected.'.settings.canvas_x', $point['x']);
        $this->tree->setValue($state->document, $state->selected.'.settings.canvas_y', $point['y']);
        $this->persistence->save($state);
    }

    public function setCanvasPlacement(EditorState $state, string $placement): void
    {
        $presets = [
            'above' => ['canvas_y' => -100],
            'below' => ['canvas_y' => 100],
            'start' => ['canvas_x' => -100, 'canvas_y' => 0],
            'end' => ['canvas_x' => 100, 'canvas_y' => 0],
        ];

        if (! isset($presets[$placement]) || ! $this->isCanvasChild($state, $state->selected)) {
            return;
        }

        $this->history->push($state);
        $this->tree->setValue($state->document, $state->selected.'.settings.canvas_unit', FreeCanvas::DEFAULT_UNIT);

        foreach ($presets[$placement] as $key => $value) {
            $this->tree->setValue($state->document, $state->selected.'.settings.'.$key, $value);
        }

        $this->persistence->save($state);
    }

    public function moveCanvasChild(EditorState $state, string $path, float $x, float $y, string $unit = '%'): bool
    {
        if (! $this->isCanvasChild($state, $path)) {
            return false;
        }

        $point = FreeCanvas::fromDrop($unit, $x, $y);
        $current = FreeCanvas::position((array) $this->tree->value($state->document, $path.'.settings', []));

        if ($current['unit'] === $point['unit'] && $current['x'] === $point['x'] && $current['y'] === $point['y']) {
            return false;
        }

        $this->history->push($state);
        $this->placeCanvasChild($state, $path, $point);
        $state->selected = $path;
        $state->activeParent = (string) ($this->tree->parent($path) ?? '');
        $this->media->syncSelection($state);
        $this->persistence->save($state);

        return true;
    }

    public function resizeCanvasChild(EditorState $state, string $path, float $width, float $height): bool
    {
        if (! $this->isCanvasChild($state, $path)) {
            return false;
        }

        $box = FreeCanvas::fromResize($width, $height);
        $current = FreeCanvas::position((array) $this->tree->value($state->document, $path.'.settings', []));

        if ($current['width'] === $box['width'] && $current['height'] === $box['height']) {
            return false;
        }

        $this->history->push($state);
        $this->tree->setValue($state->document, $path.'.settings.canvas_w', $box['width']);
        $this->tree->setValue($state->document, $path.'.settings.canvas_h', $box['height']);
        $state->selected = $path;
        $state->activeParent = (string) ($this->tree->parent($path) ?? '');
        $this->media->syncSelection($state);
        $this->persistence->save($state);

        return true;
    }

    public function resetCanvasPosition(EditorState $state): void
    {
        if (! $this->isCanvasChild($state, $state->selected)) {
            return;
        }

        $this->history->push($state);

        foreach (FreeCanvas::DEFAULTS as $key => $value) {
            $this->tree->setValue($state->document, $state->selected.'.settings.'.$key, $value);
        }

        $this->persistence->save($state);
    }
}
