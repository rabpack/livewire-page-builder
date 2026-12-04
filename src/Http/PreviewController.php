<?php

namespace Elearnac\PageBuilder\Http;

use Elearnac\PageBuilder\Services\AccessGate;

class PreviewController
{
    public function __invoke()
    {
        $draft = session('page-builder.draft', []);

        return view('page-builder::preview', [
            'title' => $draft['title'] ?? 'پیشنمایش صفحه',
            // The draft preview shows what a visitor would get: gated content
            // is stripped for a logged-out previewer, exactly like the real page.
            'blocks' => app(AccessGate::class)->filter((array) ($draft['document'] ?? [])),
            'settings' => $draft['settings'] ?? [],
        ]);
    }
}
