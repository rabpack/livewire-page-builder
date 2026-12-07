@php
    /**
     * جدول — a table the owner builds himself: every column, row and cell is
     * data, and every visual detail is a control (light/dark colour pairs,
     * sizes, borders, striping, hover, alignment).
     *
     * The table keeps a minimum width and scrolls inside its own frame, so a
     * wide grid never pushes a 390px phone sideways — only the frame scrolls.
     *
     * Colours are CSS variables: one rule set, and `.dark .scope` swaps the
     * values. That is why the optional stripe/hover rules are the only
     * conditionals — a second dark copy would fight them on specificity.
     */
    $scope = 'pb-tbl-'.substr(md5((string) $path), 0, 10);

    $hex = static function (mixed $value, string $fallback): string {
        $value = trim((string) $value);

        if ($value === '') {
            return $fallback;
        }

        return preg_match('/^#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $value) === 1 ? $value : $fallback;
    };
    $num = static function (mixed $value, int $fallback, int $min, int $max): int {
        $value = filter_var($value, FILTER_VALIDATE_INT);

        return $value === false ? $fallback : max($min, min($max, (int) $value));
    };
    $oneOf = static fn (mixed $value, array $allowed, string $fallback): string => in_array((string) $value, $allowed, true) ? (string) $value : $fallback;

    $data = \Elearnac\PageBuilder\Support\TableData::normalize($setting('table_data', []));
    $columns = $data['columns'];
    $rows = $data['rows'];

    $caption = trim((string) $setting('caption', ''));
    $captionBottom = $oneOf($setting('caption_position'), ['top', 'bottom'], 'top') === 'bottom';
    $striped = (bool) $setting('striped', true);
    $bordered = (bool) $setting('bordered', true);
    $hover = (bool) $setting('hover_highlight', true);
    $headBold = (bool) $setting('head_bold', true);
    $headAlign = $oneOf($setting('head_align'), ['start', 'center', 'end'], 'start');
    $cellAlign = $oneOf($setting('cell_align'), ['start', 'center', 'end'], 'start');

    $vars = implode(';', [
        '--tab-head-bg:'.$hex($setting('head_bg'), '#0f172a'),
        '--tab-head-text:'.$hex($setting('head_text'), '#ffffff'),
        '--tab-row-bg:'.$hex($setting('row_bg'), '#ffffff'),
        '--tab-row-alt:'.$hex($setting('row_alt_bg'), '#f8fafc'),
        '--tab-text:'.$hex($setting('row_text'), '#0f172a'),
        '--tab-border:'.$hex($setting('border_color'), '#e2e8f0'),
        '--tab-hover:'.$hex($setting('hover_bg'), '#e8f7f5'),
        '--tab-caption:'.$hex($setting('caption_color'), '#475569'),
        '--tab-head-bg-d:'.$hex($setting('head_bg_dark'), '#12233a'),
        '--tab-head-text-d:'.$hex($setting('head_text_dark'), '#ffffff'),
        '--tab-row-bg-d:'.$hex($setting('row_bg_dark'), '#0f172a'),
        '--tab-row-alt-d:'.$hex($setting('row_alt_bg_dark'), '#0b1726'),
        '--tab-text-d:'.$hex($setting('row_text_dark'), '#e2e8f0'),
        '--tab-border-d:'.$hex($setting('border_color_dark'), '#1c3350'),
        '--tab-hover-d:'.$hex($setting('hover_bg_dark'), '#134e4a'),
        '--tab-caption-d:'.$hex($setting('caption_color_dark'), '#94a3b8'),
        '--tab-pad-y:'.$num($setting('cell_padding_y'), 10, 0, 80).'px',
        '--tab-pad-x:'.$num($setting('cell_padding_x'), 14, 0, 80).'px',
        '--tab-font:'.$num($setting('font_size'), 15, 8, 40).'px',
        '--tab-head-font:'.$num($setting('head_font_size'), 15, 8, 40).'px',
        '--tab-caption-font:'.$num($setting('caption_size'), 14, 8, 40).'px',
        '--tab-radius:'.$num($setting('radius'), 10, 0, 60).'px',
        '--tab-bw:'.$num($setting('border_width'), 1, 0, 10).'px',
        '--tab-cell-bw:'.($bordered ? $num($setting('border_width'), 1, 0, 10) : 0).'px',
        '--tab-min:'.$num($setting('min_width'), 480, 0, 4000).'px',
        '--tab-head-weight:'.($headBold ? '700' : '400'),
        '--tab-align:'.$cellAlign,
        '--tab-head-align:'.$headAlign,
    ]);

    $classes = trim('pb-table '.($classes ?? ''));
    // One pre-escaped attribute string: an inline @if inside the tag would
    // leave a stray space when there is no caption.
    $tableAttributes = $caption !== '' ? ' aria-label="'.e($caption).'"' : '';
@endphp
<div class="{{ $classes }} {{ $scope }}" data-pb-table="{{ $scope }}" style="{{ $style ?? '' }}{{ ($style ?? '') !== '' ? ';' : '' }}{{ $vars }};">
    <style>
        .{{ $scope }}{margin:0;box-sizing:border-box}
        .{{ $scope }} .pb-table-figure{margin:0}
        .{{ $scope }} .pb-table-caption{margin:0 0 .6rem;font-size:var(--tab-caption-font);line-height:1.7;font-weight:600;color:var(--tab-caption)}
        .{{ $scope }} .pb-table-caption-bottom{margin:.6rem 0 0}
        .{{ $scope }} .pb-table-frame{overflow:hidden;border:var(--tab-bw) solid var(--tab-border);border-radius:var(--tab-radius);background:var(--tab-row-bg)}
        .{{ $scope }} .pb-table-scroll{overflow-x:auto;scrollbar-width:thin}
        .{{ $scope }} table{width:100%;min-width:var(--tab-min);border-collapse:collapse;table-layout:auto;font-family:var(--pb-font,inherit);font-size:var(--tab-font)}
        .{{ $scope }} th,.{{ $scope }} td{padding:var(--tab-pad-y) var(--tab-pad-x);border:var(--tab-cell-bw) solid var(--tab-border);text-align:var(--tab-align);vertical-align:middle;overflow-wrap:break-word}
        .{{ $scope }} th{background:var(--tab-head-bg);color:var(--tab-head-text);font-size:var(--tab-head-font);font-weight:var(--tab-head-weight);text-align:var(--tab-head-align)}
        .{{ $scope }} tbody tr{background:var(--tab-row-bg)}
        .{{ $scope }} tbody td{color:var(--tab-text)}
        .{{ $scope }} .pb-table-empty{text-align:center;color:var(--tab-caption);opacity:.7}
        @if ($striped)
            .{{ $scope }} tbody tr:nth-child(even){background:var(--tab-row-alt)}
        @endif
        @if ($hover)
            .{{ $scope }} tbody tr:hover{background:var(--tab-hover)}
        @endif
        .dark .{{ $scope }} .pb-table-frame{background:var(--tab-row-bg-d);border-color:var(--tab-border-d)}
        .dark .{{ $scope }} .pb-table-caption{color:var(--tab-caption-d)}
        .dark .{{ $scope }} th{background:var(--tab-head-bg-d);color:var(--tab-head-text-d)}
        .dark .{{ $scope }} th,.dark .{{ $scope }} td{border-color:var(--tab-border-d)}
        .dark .{{ $scope }} tbody tr{background:var(--tab-row-bg-d)}
        .dark .{{ $scope }} tbody td{color:var(--tab-text-d)}
        @if ($striped)
            .dark .{{ $scope }} tbody tr:nth-child(even){background:var(--tab-row-alt-d)}
        @endif
        @if ($hover)
            .dark .{{ $scope }} tbody tr:hover{background:var(--tab-hover-d)}
        @endif
    </style>

    <figure class="pb-table-figure">
        @if ($caption !== '' && ! $captionBottom)
            <figcaption class="pb-table-caption">{{ $caption }}</figcaption>
        @endif

        <div class="pb-table-frame">
            <div class="pb-table-scroll">
                <table{!! $tableAttributes !!}>
                    <thead>
                        <tr>
                            @foreach ($columns as $column)
                                <th scope="col">{{ $column['title'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr>
                                @foreach ($row['cells'] as $cell)
                                    <td>{{ $cell }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td class="pb-table-empty" colspan="{{ count($columns) }}">
                                    {{ $editable ? 'هنوز سطری ندارید؛ از پنل تنظیمات سطر بسازید.' : '—' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($caption !== '' && $captionBottom)
            <figcaption class="pb-table-caption pb-table-caption-bottom">{{ $caption }}</figcaption>
        @endif
    </figure>
</div>
