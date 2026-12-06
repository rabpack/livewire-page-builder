@php
    /**
     * The line under the glyphs while the element collects scores: the live
     * average and the vote count, the visitor's own score, the sign-in link
     * for a guest, and the editor's own preview note.
     *
     * Every number is rendered through the same Persian-digit formatter the
     * value uses, with trailing zeros trimmed so «۴» never becomes «۴٫۰».
     */
    $showVotes = (bool) $setting('show_votes', true);
    $guestText = trim((string) $setting('guest_text', 'برای امتیاز دادن وارد حساب خود شوید'));
    $loginLabel = trim((string) $setting('login_label', 'ورود / ثبت نام'));
    $votedLabel = trim((string) $setting('voted_label', 'امتیاز شما'));

    $asText = static function (float $value) use ($places, $fa): string {
        $text = number_format($value, $places, '.', '');

        if (str_contains($text, '.')) {
            $text = rtrim(rtrim($text, '0'), '.');
        }

        return $fa($text);
    };

    $hasMeta = ($showVotes && $liveAverage !== null)
        || $myScore !== null
        || $loginUrl !== null
        || $editing;
@endphp
@if ($hasMeta)
    <style>
        .{{ $scope }} .pb-rating-meta{display:flex;flex-wrap:wrap;align-items:center;justify-content:var(--rat-justify);gap:4px calc(var(--rat-gap) + 6px);margin-top:var(--rat-gap);font-size:var(--rat-label-size);color:var(--rat-label);text-align:var(--rat-text-align)}
        .{{ $scope }} .pb-rating-meta span{white-space:nowrap}
        .{{ $scope }} .pb-rating-login{color:var(--rat-fill);font-weight:700;text-decoration:underline;text-underline-offset:3px}
        .dark .{{ $scope }} .pb-rating-meta{color:var(--rat-label-d)}
        .dark .{{ $scope }} .pb-rating-login{color:var(--rat-fill-d)}
    </style>

    <div class="pb-rating-meta">
        @if ($showVotes && $liveAverage !== null)
            <span class="pb-rating-avg" dir="auto">میانگین {{ $asText($liveAverage) }} از {{ $fa((string) $maxStars) }}</span>
            <span class="pb-rating-count" dir="auto">({{ $fa((string) $votes) }} رأی)</span>
        @endif

        @if ($myScore !== null)
            <span class="pb-rating-mine" dir="auto">{{ $votedLabel }}: {{ $asText($myScore) }}</span>
        @endif

        @if ($loginUrl !== null)
            <span class="pb-rating-guest">{{ $guestText }}
                <a class="pb-rating-login" href="{{ $loginUrl }}">{{ $loginLabel }}</a>
            </span>
        @endif

        @if ($editing)
            <span class="pb-rating-preview">پیش‌نمایش — بازدیدکننده واردشده می‌تواند امتیاز دهد.</span>
        @endif
    </div>
@endif
