@php
    // انتخابگر تاریخ و ساعت شمسی داخل پنل سازنده.
    // ⚠️ این markup و استایلها عمداً با نمونهٔ سایت یکی هستند ولی کپی شده‌اند:
    // پکیج صفحه‌ساز حق اشاره به Modules\* را ندارد، پس خودش کامل است.
    $jalValue = (string) ($fieldValue ?? '');
@endphp
<div wire:key="pb-jalali-{{ $selected }}-{{ $key }}-{{ md5($jalValue) }}">
    <div x-data="jalaliPicker({ mode: 'datetime', value: @js($jalValue) })"
         class="jal-root relative w-full" wire:ignore>

        <input type="hidden" x-ref="value" wire:model.live="{{ $fieldPath }}">

        <button type="button" x-ref="trigger" @click="toggle()" class="jal-trigger"
                :aria-expanded="open ? 'true' : 'false'" aria-haspopup="dialog">
            <span x-text="displayValue"
                  :class="rawValue ? 'text-slate-800 dark:text-slate-200' : 'text-slate-400 dark:text-slate-500'"></span>
            <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-300">
                <i class="far fa-calendar-day text-xs" aria-hidden="true"></i>
            </span>
        </button>

        <div x-ref="backdrop" x-show="open && isMobile" x-cloak @click="close()"
             class="jal-backdrop fixed inset-0 z-[2147482000] bg-slate-950/60 backdrop-blur-sm"></div>

        <div x-ref="panel" x-show="open" x-cloak class="jal-panel" role="dialog" aria-label="انتخاب تاریخ شمسی">

            <div class="jal-handle-wrap"><span class="jal-handle"></span></div>

            <div class="jal-head">
                <div class="flex items-center gap-0.5">
                    <button type="button" class="jal-nav" @click="previousYear()" aria-label="سال قبل"><i class="far fa-angles-right"></i></button>
                    <button type="button" class="jal-nav" @click="previousMonth()" aria-label="ماه قبل"><i class="far fa-chevron-right"></i></button>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" class="jal-title-button" @click="showYears()" x-text="fa(year)"></button>
                    <span class="text-slate-300 dark:text-slate-600">|</span>
                    <button type="button" class="jal-title-button" @click="view = 'month'" x-text="monthName"></button>
                </div>
                <div class="flex items-center gap-0.5">
                    <button type="button" class="jal-nav" @click="nextMonth()" aria-label="ماه بعد"><i class="far fa-chevron-left"></i></button>
                    <button type="button" class="jal-nav" @click="nextYear()" aria-label="سال بعد"><i class="far fa-angles-left"></i></button>
                </div>
            </div>

            <div x-show="view === 'day'" class="jal-body" x-cloak>
                <div class="grid grid-cols-7 gap-1">
                    <template x-for="(weekday, index) in weekdays" :key="'w'+index">
                        <span class="jal-weekday" x-text="weekday"></span>
                    </template>
                    <template x-for="index in slots" :key="index">
                        <button type="button" class="jal-day" :disabled="! cells[index] || isDisabled(cells[index])"
                                :class="{
                                    'jal-day-selected': cells[index] && isSelected(cells[index]),
                                    'jal-day-today': cells[index] && isToday(cells[index]) && ! isSelected(cells[index]),
                                    'opacity-25 pointer-events-none': ! cells[index] || isDisabled(cells[index]),
                                }"
                                @click="selectDay(cells[index])">
                            <span x-text="cells[index] ? fa(cells[index]) : ''"></span>
                        </button>
                    </template>
                </div>
                <button type="button" x-show="hasTime" @click="view = 'time'" class="jal-time-summary">
                    <i class="far fa-clock" aria-hidden="true"></i>
                    <span x-text="fa(pad(hour) + ':' + pad(minute))"></span>
                    <i class="far fa-chevron-left text-[10px] opacity-60"></i>
                </button>
            </div>

            <div x-show="view === 'month'" class="jal-body" x-cloak>
                <div class="mb-3 flex items-center justify-between px-1">
                    <button type="button" class="jal-nav" @click="previousYear()" aria-label="سال قبل"><i class="far fa-chevron-right"></i></button>
                    <span class="text-sm font-extrabold text-slate-700 dark:text-slate-100" x-text="fa(year)"></span>
                    <button type="button" class="jal-nav" @click="nextYear()" aria-label="سال بعد"><i class="far fa-chevron-left"></i></button>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <template x-for="(name, index) in months" :key="'m'+index">
                        <button type="button" class="jal-month" :class="{ 'jal-month-selected': (index + 1) === month }"
                                @click="pickMonth(index + 1)" x-text="name"></button>
                    </template>
                </div>
            </div>

            <div x-show="view === 'year'" class="jal-body" x-cloak>
                <p class="mb-2 px-1 text-[11px] font-semibold text-slate-500 dark:text-slate-400">سال را انتخاب کنید</p>
                <div class="jal-years">
                    <template x-for="item in years" :key="'y'+item">
                        <button type="button" class="jal-year" :class="{ 'jal-year-selected': item === year }"
                                :data-selected-year="item === year ? '' : null" @click="pickYear(item)"
                                x-text="fa(item)"></button>
                    </template>
                </div>
            </div>

            <div x-show="view === 'time'" class="jal-body" x-cloak>
                <div class="jal-clock">
                    <div class="flex items-center justify-center gap-2">
                        <button type="button" class="jal-step" @click="setTime(hour + 23, minute)" aria-label="کاهش ساعت">−</button>
                        <div class="text-center">
                            <p class="font-mono text-4xl font-black tabular-nums text-slate-800 dark:text-slate-100" x-text="fa(pad(hour))"></p>
                            <p class="text-[10px] font-semibold text-slate-400">ساعت</p>
                        </div>
                        <button type="button" class="jal-step" @click="setTime(hour + 1, minute)" aria-label="افزایش ساعت">+</button>
                        <span class="mx-1 text-2xl text-brand-500">:</span>
                        <button type="button" class="jal-step" @click="setTime(hour, minute + 59)" aria-label="کاهش دقیقه">−</button>
                        <div class="text-center">
                            <p class="font-mono text-4xl font-black tabular-nums text-slate-800 dark:text-slate-100" x-text="fa(pad(minute))"></p>
                            <p class="text-[10px] font-semibold text-slate-400">دقیقه</p>
                        </div>
                        <button type="button" class="jal-step" @click="setTime(hour, minute + 1)" aria-label="افزایش دقیقه">+</button>
                    </div>
                    <div class="mt-4 grid grid-cols-4 gap-2">
                        <template x-for="clock in ['00:00','08:00','12:00','18:00']" :key="'c'+clock">
                            <button type="button" class="jal-chip" @click="setTime(Number(clock.slice(0,2)), Number(clock.slice(3)))"
                                    x-text="fa(clock)"></button>
                        </template>
                    </div>
                    <button type="button" x-show="hasDate" @click="view = 'day'" class="jal-back-link">
                        <i class="far fa-arrow-right"></i> بازگشت به تقویم
                    </button>
                </div>
            </div>

            <div class="jal-foot">
                <button type="button" class="jal-clear" @click="clear()">پاک کردن</button>
                <div class="flex items-center gap-2">
                    <button type="button" class="jal-today" @click="selectToday()">امروز</button>
                    <button type="button" class="jal-confirm" @click="commit()">تایید</button>
                </div>
            </div>
        </div>

        @once
            <style>
                .jal-trigger {
                    display: flex; width: 100%; align-items: center; justify-content: space-between; gap: .5rem;
                    height: 40px; padding: 0 .7rem; border: 1px solid rgb(203 213 225); border-radius: .5rem;
                    background: #fff; font-size: .78rem; text-align: right; transition: border-color .2s, box-shadow .2s;
                }
                .jal-trigger:hover { border-color: rgb(24 183 165); box-shadow: 0 0 0 3px rgb(24 183 165 / .14); }
                .jal-trigger:focus-visible { outline: 2px solid rgb(24 183 165); outline-offset: 2px; }
                .dark .jal-trigger { border-color: rgb(51 65 85); background: rgb(15 23 42); }

                .jal-panel {
                    position: fixed; z-index: 2147483000; overflow: hidden; border-radius: 1rem;
                    border: 1px solid rgb(226 232 240); background: #fff;
                    box-shadow: 0 28px 70px -18px rgb(24 183 165 / .45), 0 0 0 1px rgb(24 183 165 / .1);
                }
                .dark .jal-panel { border-color: rgb(51 65 85); background: rgb(15 23 42); }
                .jal-handle-wrap { display: none; justify-content: center; padding-top: .5rem; }
                .jal-handle { width: 2.75rem; height: .3rem; border-radius: 999px; background: rgb(203 213 225); }
                .jal-head {
                    display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: .25rem;
                    padding: .8rem 1rem;
                    background: linear-gradient(120deg, rgb(240 253 250), #fff 55%, rgb(240 249 255));
                    border-bottom: 1px solid rgb(226 232 240);
                }
                .dark .jal-head { background: linear-gradient(120deg, rgb(24 183 165 / .18), rgb(15 23 42) 55%, rgb(15 61 110 / .25)); border-color: rgb(51 65 85); }
                .jal-nav, .jal-step {
                    display: grid; place-items: center; width: 2rem; height: 2rem; border-radius: .6rem;
                    color: rgb(100 116 139); transition: background .15s, color .15s, transform .15s;
                }
                .jal-nav:hover, .jal-step:hover { background: rgb(24 183 165 / .16); color: rgb(13 148 136); transform: translateY(-1px); }
                .jal-title-button { padding: .35rem .6rem; border-radius: .55rem; font-size: .82rem; font-weight: 800; color: rgb(15 23 42); transition: background .15s, color .15s; }
                .jal-title-button:hover { background: rgb(24 183 165 / .16); color: rgb(13 148 136); }
                .dark .jal-title-button { color: rgb(241 245 249); }
                .jal-body { padding: 1rem; }
                .jal-weekday { padding-bottom: .35rem; text-align: center; font-size: .65rem; font-weight: 700; color: rgb(148 163 184); }
                .jal-day {
                    display: grid; place-items: center; aspect-ratio: 1; border-radius: .65rem;
                    font-size: .76rem; font-weight: 600; color: rgb(51 65 85);
                    transition: background .15s, color .15s, transform .15s, box-shadow .15s;
                }
                .jal-day:not(:disabled):hover { background: rgb(240 253 250); color: rgb(13 148 136); transform: scale(1.05); }
                .jal-day-today { box-shadow: inset 0 0 0 1.5px rgb(24 183 165 / .7); color: rgb(13 148 136); }
                .jal-day-selected {
                    background: linear-gradient(135deg, rgb(45 212 191), rgb(13 148 136)); color: #fff;
                    box-shadow: 0 8px 18px -6px rgb(24 183 165 / .9); transform: scale(1.04);
                }
                .dark .jal-day { color: rgb(203 213 225); }
                .jal-month, .jal-year {
                    display: grid; place-items: center; border-radius: .65rem; border: 1px solid rgb(226 232 240);
                    background: #fff; padding: .7rem .35rem; font-size: .75rem; font-weight: 600; color: rgb(71 85 105);
                    transition: all .15s;
                }
                .jal-month:hover, .jal-year:hover { border-color: rgb(24 183 165); color: rgb(13 148 136); transform: translateY(-1px); }
                .jal-month-selected, .jal-year-selected {
                    border-color: rgb(24 183 165); background: linear-gradient(135deg, rgb(240 253 250), rgb(204 251 241));
                    color: rgb(13 148 136); box-shadow: 0 6px 14px -8px rgb(24 183 165 / .8);
                }
                .dark .jal-month, .dark .jal-year { border-color: rgb(51 65 85); background: rgb(30 41 59); color: rgb(203 213 225); }
                .jal-years { display: grid; grid-template-columns: repeat(4, 1fr); gap: .5rem; max-height: 17rem; overflow-y: auto; padding: .15rem; }
                .jal-years::-webkit-scrollbar { width: 6px; }
                .jal-years::-webkit-scrollbar-thumb { background: rgb(148 163 184); border-radius: 999px; }
                .jal-time-summary {
                    display: flex; width: 100%; align-items: center; justify-content: center; gap: .5rem;
                    margin-top: .9rem; padding: .65rem; border-radius: .7rem; background: rgb(240 253 250);
                    font-size: .8rem; font-weight: 700; color: rgb(13 148 136);
                }
                .dark .jal-time-summary { background: rgb(24 183 165 / .16); }
                .jal-clock { padding: .5rem .25rem; }
                .jal-chip { padding: .55rem .25rem; border-radius: .6rem; border: 1px solid rgb(226 232 240); font-size: .72rem; font-weight: 700; color: rgb(100 116 139); }
                .jal-chip:hover { border-color: rgb(24 183 165); color: rgb(13 148 136); }
                .jal-back-link { margin-top: 1rem; font-size: .72rem; font-weight: 600; color: rgb(13 148 136); }
                .jal-foot {
                    display: flex; align-items: center; justify-content: space-between; gap: .5rem;
                    padding: .7rem 1rem; border-top: 1px solid rgb(226 232 240); background: rgb(248 250 252);
                }
                .dark .jal-foot { border-color: rgb(51 65 85); background: rgb(30 41 59 / .45); }
                .jal-clear, .jal-today { padding: .45rem .6rem; border-radius: .5rem; font-size: .72rem; font-weight: 700; color: rgb(100 116 139); }
                .jal-clear:hover, .jal-today:hover { background: rgb(24 183 165 / .14); color: rgb(13 148 136); }
                .jal-confirm {
                    padding: .5rem 1.25rem; border-radius: .6rem; font-size: .75rem; font-weight: 800; color: #fff;
                    background: linear-gradient(135deg, rgb(45 212 191), rgb(13 148 136));
                    box-shadow: 0 8px 18px -6px rgb(24 183 165 / .9); transition: transform .15s, filter .15s;
                }
                .jal-confirm:hover { transform: translateY(-1px); filter: brightness(1.07); }
                @media (max-width: 639px) {
                    .jal-handle-wrap { display: flex; }
                    .jal-panel { border-radius: 1.5rem 1.5rem 0 0; border-bottom: 0; padding-bottom: env(safe-area-inset-bottom); }
                    .jal-head { padding: .75rem 1rem; }
                    .jal-body { padding: 1.15rem 1rem; }
                    .jal-day { font-size: .85rem; }
                    .jal-nav, .jal-step { width: 2.5rem; height: 2.5rem; }
                    .jal-foot { padding: .85rem 1rem; }
                    .jal-confirm { padding: .7rem 1.75rem; }
                }
            </style>
        @endonce
    </div>
</div>
