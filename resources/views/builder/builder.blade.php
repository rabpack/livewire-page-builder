{{-- `overflow-clip` (not `overflow-hidden`): the shell must never be a scroll
     container. `hidden` is still programmatically scrollable, so focusing a
     deeply-positioned field could scroll this root and blank the whole
     builder; `clip` makes that impossible. --}}
<div class="flex h-screen w-full flex-col overflow-clip bg-slate-100 text-slate-800 dark:bg-slate-950 dark:text-slate-100 sm:flex-row"
     data-page-builder-builder
     dir="rtl"
     x-data="{ panelTab: 'add', settingsTab: 'content', toolSearch: '', panelOpen: false, previewDark: false }"
     @pb-drop.window="$wire.call('dropBlock', $event.detail.type, $event.detail.index, $event.detail.parent, $event.detail.position, $event.detail.tab ?? null); panelTab='settings'; panelOpen=false"
     @pb-free-move.window="$wire.call('moveCanvasChild', $event.detail.path, $event.detail.x, $event.detail.y, $event.detail.unit)"
     @pb-free-resize.window="$wire.call('resizeCanvasChild', $event.detail.path, $event.detail.width, $event.detail.height)"
     @pb-select.window="$wire.call('selectBlock', $event.detail.path); panelTab='settings'; settingsTab='content'; panelOpen=window.innerWidth < 640"
     @pb-move.window="$wire.call('moveBlock', $event.detail.path, $event.detail.direction)"
     @pb-duplicate.window="$wire.call('duplicateBlock', $event.detail.path)"
     @pb-remove.window="$wire.call('removeBlock', $event.detail.path)"
     @pb-inline.window="$wire.call('updateInlineValue', $event.detail.path, $event.detail.key, $event.detail.value)"
     @pb-layer-drop.window="$wire.call('moveLayer', $event.detail.from, $event.detail.to, $event.detail.place)"
     @pb-open-add.window="panelTab='add'; panelOpen=true; ($event.detail || {}).path && $wire.call('setAddTarget', $event.detail.path, $event.detail.tab ?? null)"
     @pb-preview-dark.window="previewDark = $event.detail.dark">

    {{-- The preview's own site header is `sticky z-50`, so the overlay and the
         drawer must sit ABOVE z-50 or that header paints over the open panel
         (a white bar floating across the drawer on a phone). --}}
    <div class="fixed inset-0 z-[55] bg-slate-950/50 backdrop-blur-sm sm:hidden" x-show="panelOpen" x-cloak @click="panelOpen=false" aria-hidden="true"></div>

    {{-- Right sidebar --}}
    {{-- `max-sm:` only: a transform turns the element into the containing block
         of `position:fixed` descendants, which would anchor the Jalali date
         panel to this sidebar instead of the viewport. On a phone the drawer
         still slides (and the picker then behaves as a sheet inside it). --}}
    <aside class="fixed inset-y-0 right-0 z-[60] flex h-full w-[min(94vw,400px)] shrink-0 grow-0 flex-col border-e border-slate-200 bg-white shadow-2xl max-sm:transition-transform max-sm:duration-200 dark:border-slate-800 dark:bg-slate-900 sm:static sm:z-auto sm:h-full sm:w-[400px] sm:min-w-[400px] sm:max-w-[400px] sm:shadow-none"
           :class="panelOpen ? 'max-sm:translate-x-0' : 'max-sm:translate-x-full'" x-cloak>

        {{-- On a phone this header folds into two deliberate rows: the first
             carries only the close and the theme buttons (both pinned at a
             tappable size), the second gives the five tabs the full panel
             width so their Persian labels are never truncated. Desktop keeps
             the single row. --}}
        <div class="flex flex-wrap items-center gap-1 border-b border-slate-200 p-2 dark:border-slate-800">
            <button type="button" @click="panelOpen=false" class="order-1 grid size-9 shrink-0 place-items-center rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 sm:hidden" aria-label="بستن پنل المانها">
                <i class="far fa-times"></i>
            </button>
            <div class="order-3 flex w-full min-w-0 gap-1 sm:order-2 sm:w-auto sm:flex-1">
                <button type="button" @click="panelTab='add'" :class="panelTab==='add' ? 'bg-brand-500 text-white' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'"
                    class="min-w-0 flex-auto truncate rounded-lg px-1.5 py-2 text-xs font-extrabold transition-colors">
                <i class="far fa-plus me-1"></i>المانها
                </button>
                <button type="button" @click="panelTab='settings'" :class="panelTab==='settings' ? 'bg-brand-500 text-white' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'"
                    class="min-w-0 flex-auto truncate rounded-lg px-1.5 py-2 text-xs font-extrabold transition-colors">
                <i class="far fa-sliders-h me-1"></i>تنظیمات
                </button>
                <button type="button" @click="panelTab='layers'" :class="panelTab==='layers' ? 'bg-brand-500 text-white' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'"
                    class="min-w-0 flex-auto truncate rounded-lg px-1.5 py-2 text-xs font-extrabold transition-colors" title="لایهها و ساختار صفحه">
                <i class="far fa-sitemap me-1"></i>لایهها
                </button>
                <button type="button" @click="panelTab='page'" :class="panelTab==='page' ? 'bg-brand-500 text-white' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'"
                    class="min-w-0 flex-auto truncate rounded-lg px-1.5 py-2 text-xs font-extrabold transition-colors">
                <i class="far fa-file me-1"></i>صفحه
                </button>
                <button type="button" @click="panelTab='history'" :class="panelTab==='history' ? 'bg-brand-500 text-white' : 'text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800'"
                    class="min-w-0 flex-auto truncate rounded-lg px-1.5 py-2 text-xs font-extrabold transition-colors" title="تاریخچه و نسخهها">
                <i class="far fa-history me-1"></i>تاریخچه
                </button>
            </div>
            <button type="button" @click="toggleTheme()" class="order-2 ms-auto grid size-11 shrink-0 sm:order-3 sm:ms-0 place-items-center rounded-lg border border-slate-200 text-slate-600 hover:border-brand-400 dark:border-slate-700 dark:text-slate-300" aria-label="تغییر پوسته">
                <i class="far fa-moon text-sm" x-show="!darkMode"></i>
                <i class="far fa-sun text-sm" x-show="darkMode" x-cloak></i>
            </button>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto" x-show="panelTab==='add'">
            @include('page-builder::builder.partials.elements')
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto p-3" x-show="panelTab==='layers'">
            @include('page-builder::builder.partials.layers')
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto p-3" x-show="panelTab==='settings'">
            @php($selectedBlock = $selected !== null ? data_get($document, $selected) : null)
            @if (is_array($selectedBlock))
                @include('page-builder::builder.partials.element-settings')
            @else
                <div class="flex flex-col items-center gap-2 rounded-xl border border-dashed border-slate-200 p-8 text-center dark:border-slate-700">
                    <span class="grid size-10 place-items-center rounded-full bg-brand-50 text-brand-500 dark:bg-brand-500/10"><i class="far fa-mouse-pointer"></i></span>
                    <p class="text-xs font-bold text-slate-600 dark:text-slate-300">یک المان را انتخاب کنید</p>
                    <p class="text-[11px] text-slate-400">با کلیک بر روی المان در پیشنمایش، تنظیمات آن درج اینجا نمایش داده میشود.</p>
                </div>
            @endif
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto p-3" x-show="panelTab==='page'">
            @include('page-builder::builder.partials.page-settings')
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto p-3" x-show="panelTab==='history'">
            @include('page-builder::builder.partials.history')
        </div>
    </aside>

    {{-- Preview --}}
    {{-- `min-h-0` is what makes the phone layout scroll: below `sm` the shell is
         a COLUMN, so this flex item would otherwise grow to its content and the
         scroller underneath would have scrollHeight === clientHeight. --}}
    <div class="flex min-h-0 min-w-0 flex-1 flex-col">
        {{-- Two deliberate rows on a phone: line 1 = menu + title + view/edit,
             line 2 = actions + device switcher. On `sm` the three clusters go
             back to `justify-between` exactly as before (all `order`/`w-full`
             reset with `sm:`). The title wrapper needs `min-w-0 flex-1` or it
             collapses to ~110px and wraps the page name over two lines. --}}
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-white px-3 py-2 dark:border-slate-800 dark:bg-slate-900 sm:gap-3 sm:px-4 sm:py-3">
            <div class="order-1 flex w-full min-w-0 items-center gap-2 sm:order-none sm:w-auto">
                <button type="button" @click="panelOpen = true" class="grid size-9 shrink-0 place-items-center rounded-lg border border-brand-500 bg-brand-500 text-xs text-white sm:hidden" aria-label="باز کردن پنل المانها" title="المانها">
                    <i class="far fa-bars"></i>
                </button>
                <button type="button" wire:click="back" class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 hover:border-brand-400 dark:border-slate-700 dark:text-slate-300">
                    <i class="far fa-arrow-right"></i><span class="hidden sm:inline">بازگشت</span>
                </button>
                <div class="flex min-w-0 flex-1 flex-col leading-tight sm:flex-none">
                    <span class="text-[10px] text-slate-400">صفحه</span>
                    <span class="truncate text-sm font-extrabold text-slate-700 dark:text-slate-100 sm:max-w-[220px]" title="{{ $pageTitle }}">{{ $pageTitle }}</span>
                </div>
                @include('page-builder::components.view-page-button', [
                    'url' => $publicUrl,
                    'slug' => $pageSlug,
                ])
                @if ($editUrl)
                    <a href="{{ $editUrl }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-slate-200 px-2.5 py-1.5 text-[11px] font-bold text-slate-500 hover:border-brand-400 dark:border-slate-700 dark:text-slate-300">
                        <i class="far fa-edit"></i><span class="hidden sm:inline">عنوان و نامک</span>
                    </a>
                @endif
            </div>

            <div class="order-3 flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 p-1 dark:border-slate-700 dark:bg-slate-900 sm:order-none">
                @foreach (['wide' => ['عریض', 'far fa-expand'], 'desktop' => ['دسکتاپ', 'far fa-desktop'], 'tablet' => ['تبلت', 'far fa-tablet'], 'mobile' => ['موبایل', 'far fa-mobile-alt']] as $key => $deviceOption)
                    <button type="button" wire:click="setDevice('{{ $key }}')"
                            title="پیشنمایش {{ $deviceOption[0] }}"
                            class="flex items-center gap-1 rounded-md px-3 py-1.5 text-xs font-bold transition-colors {{ $device === $key ? 'bg-brand-500 text-white' : 'text-slate-500 hover:bg-white dark:hover:bg-slate-800' }}">
                        <i class="{{ $deviceOption[1] }} text-[10px]"></i><span class="hidden lg:inline">{{ $deviceOption[0] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="order-2 flex items-center gap-1 sm:order-none">
                <button type="button" @click="previewDark = !previewDark; $wire.call('setStyleMode', previewDark ? 'dark' : 'light')" :class="previewDark ? 'bg-slate-950 text-white' : 'text-slate-500 hover:bg-white dark:hover:bg-slate-800'"
                        :title="previewDark ? 'برگشت به پیش‌نمایش روشن' : 'پیش‌نمایش و ویرایش حالت تاریک — پنل روشن می‌ماند'"
                        class="flex h-9 min-w-9 shrink-0 items-center justify-center gap-1.5 rounded-lg border border-slate-200 px-2 text-sm font-bold transition-colors dark:border-slate-700 lg:px-3">
                    <i class="far fa-moon" :class="previewDark ? 'hidden' : ''"></i>
                    <i class="far fa-sun" :class="previewDark ? '' : 'hidden'"></i>
                    <span class="hidden lg:inline" x-text="previewDark ? 'حالت روشن صفحه' : 'حالت تاریک صفحه'"></span>
                </button>
                <button type="button" wire:click="undo" class="grid size-9 shrink-0 place-items-center rounded-lg border border-slate-200 text-xs font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300" title="واگرد"><i class="far fa-undo"></i></button>
                <button type="button" wire:click="redo" class="grid size-9 shrink-0 place-items-center rounded-lg border border-slate-200 text-xs font-bold text-slate-600 dark:border-slate-700 dark:text-slate-300" title="بازگرد"><i class="far fa-redo"></i></button>
                @if ($savedAt)
                    <span class="hidden items-center gap-1 rounded-lg bg-emerald-50 px-2 py-1 text-[11px] font-bold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300 sm:inline-flex">
                        <i class="far fa-check-circle"></i>ذخیره شد — {{ $savedAt }}
                    </span>
                @endif
                <button type="button" wire:click="save" wire:target="save" wire:loading.attr="disabled"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-brand-500 px-4 py-2 text-xs font-bold text-white hover:bg-brand-600 disabled:opacity-60">
                    <span wire:loading.remove wire:target="save"><i class="far fa-save"></i><span class="hidden sm:inline">ذخیره صفحه</span></span>
                    <span wire:loading wire:target="save"><i class="far fa-spinner fa-spin"></i>در حال ذخیره...</span>
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 border-b border-rose-200 bg-rose-50 px-4 py-2 text-[11px] font-bold text-rose-700 dark:border-rose-900 dark:bg-rose-950/40 dark:text-rose-300">
                <i class="far fa-circle-exclamation"></i>
                @foreach ($errors->all() as $error)
                    <span>{{ $error }}</span>
                @endforeach
            </div>
        @endif

        <div class="min-h-0 min-w-0 flex-1 overflow-y-auto p-2 sm:p-4">
            @include('page-builder::builder.partials.preview')
        </div>
    </div>
</div>
