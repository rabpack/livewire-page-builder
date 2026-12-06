<?php

namespace Elearnac\PageBuilder\Livewire\Components;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Livewire\Attributes\On;

/**
 * امتیاز ستاره‌ای — the rating element, including its collecting variant.
 *
 * The display variant is pure UniversalBlock behaviour. In `input` mode this
 * class additionally resolves the configured target, reads the live tally and
 * stores one score per signed-in visitor.
 *
 * Everything the site owns lives in config: `page-builder.rating.score_model`
 * is the model behind the score table and `page-builder.rating.targets` maps
 * the dropdown choices to their model classes — so the package never names a
 * site module.
 */
class RatingBlock extends UniversalBlock
{
    /** One visitor may save this many scores per minute. */
    private const RATE_LIMIT = 60;

    public function render()
    {
        $view = parent::render();

        $inputMode = (string) $this->setting('input_mode', 'display') === 'input';
        $ready = $this->scoreModel() !== null && $this->target() !== null;
        $collecting = $inputMode && $ready;

        // The builder preview never reads or writes real scores: it must show
        // the element's own static value and must not leave a row behind.
        $tally = $collecting && ! $this->editable
            ? $this->tally()
            : ['average' => null, 'votes' => 0, 'mine' => null];

        $signedIn = auth()->check();
        $locked = $tally['mine'] !== null && ! (bool) $this->setting('allow_change', true);

        return $view->with([
            'inputMode' => $collecting,
            'liveAverage' => $tally['average'],
            'votes' => $tally['votes'],
            'myScore' => $tally['mine'],
            'canRate' => $collecting && $signedIn && ! $locked && ! $this->editable,
            'editing' => $collecting && $this->editable,
            'loginUrl' => $collecting && ! $signedIn && ! $this->editable ? $this->loginUrl() : null,
        ]);
    }

    /**
     * Store the visitor's score. The target is read from the server-side
     * settings, so a crafted request can only ever write to the record the
     * element was configured for, and only ever one row per visitor.
     */
    public function rate(int $score): void
    {
        if ($this->editable || ! auth()->check()) {
            return;
        }

        if ((string) $this->setting('input_mode', 'display') !== 'input') {
            return;
        }

        $target = $this->target();
        $model = $this->scoreModel();

        if ($target === null || $model === null) {
            return;
        }

        $limit = 'page-builder:rating:'.auth()->id();
        if (RateLimiter::tooManyAttempts($limit, self::RATE_LIMIT)) {
            return;
        }
        RateLimiter::hit($limit, self::RATE_LIMIT);

        $score = max(1, min($this->maxStars(), $score));

        if (! $this->persist($score, $target, $model)) {
            return;
        }

        // Another element on the same page may be showing this very target's
        // tally — Livewire only re-renders the component that was clicked, so
        // every rating block must be told to read the score again.
        $this->dispatch('pb-rating-changed');
    }

    /**
     * Write the visitor's score: update the row they already own, or create
     * their only one. Returns false when the vote was refused (locked).
     *
     * @param  array{model: class-string, id: int}  $target
     */
    private function persist(int $score, array $target, string $model): bool
    {
        $existing = $model::query()
            ->where('user_id', auth()->id())
            ->where('star_scorable_id', $target['id'])
            ->where('star_scorable_type', $target['model'])
            ->first();

        if ($existing !== null) {
            if (! (bool) $this->setting('allow_change', true)) {
                return false;
            }

            $existing->forceFill(['score' => $score])->save();

            return true;
        }

        (new $model())->forceFill([
            'user_id' => auth()->id(),
            'star_scorable_id' => $target['id'],
            'star_scorable_type' => $target['model'],
            'score' => $score,
        ])->save();

        return true;
    }

    /** Re-read the tally when any rating element on the page recorded a vote. */
    #[On('pb-rating-changed')]
    public function refreshTally(): void
    {
        // The render pass does the reading; this method only has to exist so
        // Livewire re-renders the element when the event arrives.
    }

    /** @return array{average: float|null, votes: int, mine: float|null} */
    private function tally(): array
    {
        $model = $this->scoreModel();
        $target = $this->target();

        if ($model === null || $target === null) {
            return ['average' => null, 'votes' => 0, 'mine' => null];
        }

        $base = $model::query()
            ->where('star_scorable_id', $target['id'])
            ->where('star_scorable_type', $target['model']);

        $votes = (int) (clone $base)->count();
        $average = $votes > 0 ? (float) (clone $base)->avg('score') : null;

        $mine = null;
        if (auth()->check()) {
            $value = (clone $base)->where('user_id', auth()->id())->value('score');
            $mine = $value === null ? null : (float) $value;
        }

        return ['average' => $average, 'votes' => $votes, 'mine' => $mine];
    }

    /**
     * The configured record: the model class plus its primary key. An unknown
     * target key, a model that no longer exists or a missing id all collapse
     * to null, which turns the element back into a plain display.
     *
     * @return array{model: class-string, id: int}|null
     */
    private function target(): ?array
    {
        $key = (string) $this->setting('target', 'page');
        $targets = (array) config('page-builder.rating.targets', []);
        $definition = $targets[$key] ?? null;

        if (! is_array($definition)) {
            return null;
        }

        $model = $definition['model'] ?? null;
        if (! is_string($model) || $model === '' || ! class_exists($model)) {
            return null;
        }

        $id = $this->setting('target_id');
        $id = is_numeric($id) ? (int) $id : 0;

        // The page target needs no id typed by hand: the renderer injects the
        // id of the page the element is standing on.
        if ($id <= 0 && $key === 'page') {
            $id = (int) ($this->settings['page_id'] ?? 0);
        }

        return $id > 0 ? ['model' => $model, 'id' => $id] : null;
    }

    private function scoreModel(): ?string
    {
        $model = config('page-builder.rating.score_model');

        return is_string($model) && $model !== '' && class_exists($model) ? $model : null;
    }

    private function maxStars(): int
    {
        $value = $this->setting('max_stars');

        return is_numeric($value) ? max(1, min(50, (int) $value)) : 5;
    }

    private function loginUrl(): string
    {
        return Route::has('login') ? route('login') : '/login';
    }
}
