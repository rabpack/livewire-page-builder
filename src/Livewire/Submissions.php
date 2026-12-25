<?php

namespace Elearnac\PageBuilder\Livewire;

use Elearnac\PageBuilder\Models\BuilderPage;
use Elearnac\PageBuilder\Models\FormSubmission;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Livewire\Component;

/**
 * Lists form submissions. When a page is given (from the pages list action)
 * the list is scoped to that page and grouped per form so it is obvious which
 * form on the page produced which answers.
 */
class Submissions extends Component
{
    public string $formId = '';

    public ?int $pageId = null;

    public function mount(Request $request): void
    {
        $permission = config('page-builder.submissions.permission');

        if ($permission) {
            abort_unless(auth()->user()?->can($permission), 403);
        }

        $this->pageId = $request->integer('page_id') ?: ($request->integer('page') ?: null);
    }

    public function render(): View
    {
        $query = FormSubmission::query()
            ->when($this->pageId, fn ($scoped) => $scoped->where('page_id', $this->pageId));

        $formCounts = (clone $query)
            ->selectRaw('form_id, count(*) as total')
            ->groupBy('form_id')
            ->orderBy('form_id')
            ->pluck('total', 'form_id');

        $submissions = (clone $query)
            ->when($this->formId, fn ($scoped) => $scoped->where('form_id', $this->formId))
            ->latest()
            ->paginate(20);

        return view('page-builder::components.submissions', [
            'submissions' => $submissions,
            'formCounts' => $formCounts,
            'groups' => $submissions->getCollection()->groupBy('form_id'),
            'pageTitle' => $this->pageTitle(),
        ]);
    }

    private function pageTitle(): ?string
    {
        if (! $this->pageId) {
            return null;
        }

        $model = config('page-builder.model') ?: BuilderPage::class;

        if (! class_exists($model)) {
            return null;
        }

        return $model::query()->whereKey($this->pageId)->value('title');
    }
}
