<?php

namespace Elearnac\PageBuilder\Http\Controllers;

use App\Http\Controllers\Controller;
use Elearnac\PageBuilder\Models\FormSubmission;
use Elearnac\PageBuilder\Services\ExcelSubmissionExporter;
use Elearnac\PageBuilder\Services\SubmissionExporter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FormSubmissionExportController extends Controller
{
    private const EXCEL = 'xlsx';

    public function __invoke(Request $request, string $form): Response
    {
        $permission = (string) config('page-builder.submissions.permission', 'page index');

        abort_unless($permission === '' || auth()->user()?->can($permission), 403);

        $page = $request->integer('page_id') ?: ($request->integer('page') ?: null);
        $format = strtolower((string) $request->query('format', 'csv'));

        $submissions = FormSubmission::query()
            ->where('form_id', $form)
            ->when($page, fn ($query) => $query->where('page_id', $page))
            ->latest()
            ->get();

        if ($format === self::EXCEL) {
            return app(ExcelSubmissionExporter::class)->download(
                'form-'.$form.'-'.now()->format('Y-m-d').'.xlsx',
                $submissions
            );
        }

        return app(SubmissionExporter::class)->download(
            'form-'.$form.'-'.now()->format('Y-m-d').'.csv',
            $submissions
        );
    }
}
