/**
 * Page-builder form date picker.
 * One hidden input is the Livewire value surface (ISO dates); the visible
 * input shows the chosen calendar. Supports Jalali, Gregorian and Hijri,
 * plus single/range/multiple/multiple-range selection and optional time.
 */
import { fromGregorian, toGregorian, monthLength, pad } from './jalali-picker.js';

const HIJRI_MONTHS = ['محرم', 'صفر', 'ربیع الاول', 'ربیع الثانی', 'جمادی الاول', 'جمادی الثانی',
    'رجب', 'شعبان', 'رمضان', 'شوال', 'ذیالقعده', 'ذیالحجه'];
const GREGORIAN_MONTHS = ['ژانویه', 'فوریه', 'مارس', 'آپریل', 'مه', 'ژوئن',
    'ژوئیه', 'اوت', 'سپتامبر', 'اکتبر', 'نوامبر', 'دسامبر'];
const GREGORIAN_MONTHS_EN = ['January', 'February', 'March', 'April', 'May', 'June',
    'July', 'August', 'September', 'October', 'November', 'December'];
const WEEKDAY_ORDER = [6, 0, 1, 2, 3, 4, 5]; // Saturday-first default.
const WEEKDAY_LABELS = { 0: 'ی', 1: 'د', 2: 'س', 3: 'چ', 4: 'پ', 5: 'ج', 6: 'ش' };
// Livewire's morph strips attributes it does not own, so an "already attached" marker
// stored on the element disappears after every round-trip. Track it in memory instead.
const attachedDisplays = new WeakSet();

const iso = (date) => `${date.getUTCFullYear()}-${pad(date.getUTCMonth() + 1)}-${pad(date.getUTCDate())}`;
const parseIso = (value) => {
    const match = String(value ?? '').match(/^(\d{4})-(\d{2})-(\d{2})/);
    return match ? new Date(Date.UTC(+match[1], +match[2] - 1, +match[3])) : null;
};
const dayNumber = (date) => Math.round(Date.UTC(date.getUTCFullYear(), date.getUTCMonth(), date.getUTCDate()) / 86400000);
const fromDayNumber = (value) => new Date(value * 86400000);

function hijriParts(date) {
    const parts = new Intl.DateTimeFormat('en-u-ca-islamic-umalqura-nu-latn', {
        timeZone: 'UTC', year: 'numeric', month: 'numeric', day: 'numeric',
    }).formatToParts(date);
    const get = (type) => Number(parts.find(part => part.type === type)?.value.replace(/[^\d]/g, ''));

    return { year: get('year'), month: get('month'), day: get('day') };
}

function hijriMonthStart(year, month) {
    let cursor = new Date(Date.UTC(622, 6, 19)
        + ((year - 1) * 354.36707 + (month - 1) * 29.5) * 86400000);
    let parts = hijriParts(cursor);
    let direction = parts.year < year || (parts.year === year && parts.month < month) ? 1 : -1;

    while (parts.year !== year || parts.month !== month || parts.day !== 1) {
        cursor.setUTCDate(cursor.getUTCDate() + direction);
        parts = hijriParts(cursor);
        if (parts.year === year && parts.month === month && parts.day === 1) break;
        if (parts.year > year || (parts.year === year && parts.month > month)) direction = -1;
        if (parts.year < year || (parts.year === year && parts.month < month)) direction = 1;
    }

    return cursor;
}

function calendarMonthStart(calendar, year, month) {
    if (calendar === 'gregorian') return new Date(Date.UTC(year, month - 1, 1));
    if (calendar === 'hijri') return hijriMonthStart(year, month);

    return toGregorian(year, month, 1);
}

function calendarFromIso(calendar, date) {
    if (calendar === 'gregorian') {
        return { year: date.getUTCFullYear(), month: date.getUTCMonth() + 1, day: date.getUTCDate() };
    }
    if (calendar === 'hijri') return hijriParts(date);

    return fromGregorian(new Date(date.getUTCFullYear(), date.getUTCMonth(), date.getUTCDate()));
}

function monthCount(calendar, year, month) {
    if (calendar === 'gregorian') return new Date(Date.UTC(year, month, 0)).getUTCDate();
    if (calendar === 'hijri') {
        return Math.round((hijriMonthStart(year + (month === 12 ? 1 : 0), month === 12 ? 1 : month + 1)
            - hijriMonthStart(year, month)) / 86400000);
    }

    return monthLength(year, month);
}

function nextMonth(calendar, year, month) {
    return month === 12 ? { year: year + 1, month: 1 } : { year, month: month + 1 };
}

function previousMonth(calendar, year, month) {
    return month === 1 ? { year: year - 1, month: 12 } : { year, month: month - 1 };
}

function monthLabel(calendar, year, month, locale) {
    if (calendar === 'hijri') return `${HIJRI_MONTHS[month - 1]} ${year}`;
    if (calendar === 'gregorian') {
        return `${(locale === 'en' ? GREGORIAN_MONTHS_EN : GREGORIAN_MONTHS)[month - 1]} ${year}`;
    }

    return `${['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'][month - 1]} ${year}`;
}

function localDigits(value, locale, enabled) {
    if (! enabled) return String(value);
    const map = locale === 'ar' ? '٠١٢٣٤٥٦٧٨٩' : '۰۱۲۳۴۵۶۷۸۹';
    if (locale !== 'fa' && locale !== 'ar') return String(value);

    return String(value).replace(/\d/g, digit => map[Number(digit)]);
}

function calendarFromCursor(calendar, date) {
    const parts = calendarFromIso(calendar, date);

    return { year: parts.year, month: parts.month };
}

function attach(root) {
    const hidden = root.querySelector('[data-pb-date-value]');
    const display = root.querySelector('[data-pb-date-display]');
    // Livewire morphs replace the hidden input but keep the display element, so the
    // "attached" flag must live on the element that actually carries the listener.
    if (! hidden || ! display || attachedDisplays.has(display)) return;
    attachedDisplays.add(display);

    // The hidden input can be swapped by a morph; always resolve it at call time.
    const hiddenField = () => root.querySelector('[data-pb-date-value]') || hidden;

    let config;
    try { config = JSON.parse(root.dataset.pbDate || '{}'); } catch { config = {}; }
    const state = {
        config,
        display,
        panel: null,
        selection: parseSelection(hidden.value, config.mode),
        time: (hidden.value.match(/(\d{2}:\d{2})/) || [''])[0] || '00:00',
        cursor: null,
        anchor: null,
    };

    const first = state.selection[0] ? parseIso(state.selection[0]) : new Date();
    state.cursor = calendarFromCursor(config.calendar || 'jalali', first);

    display.readOnly = true;
    display.addEventListener('click', () => (state.panel ? close() : open()));
    root.addEventListener('pb-date-external', () => {
        const current = hiddenField();
        state.selection = parseSelection(current.value, config.mode);
        state.cursor = calendarFromCursor(config.calendar || 'jalali',
            state.selection[0] ? parseIso(state.selection[0]) : new Date());
        renderDisplay();
    });

    function parseSelection(value, mode) {
        const text = String(value ?? '').trim();
        if (text === '') return [];

        if (mode === 'multiple') return text.split(',').map(item => item.trim()).filter(Boolean);
        if (mode === 'range' || mode === 'multiple_range') {
            return text.split(';').flatMap(segment => segment.split('..')).map(item => item.trim()).filter(Boolean);
        }

        return [text.split(' ')[0]];
    }

    function encodedValue() {
        if (config.mode === 'multiple') return state.selection.join(',');
        if (config.mode === 'range') return state.selection.slice(0, 2).join('..');
        if (config.mode === 'multiple_range') {
            const ranges = [];
            for (let index = 0; index < state.selection.length; index += 2) {
                ranges.push([state.selection[index], state.selection[index + 1]].filter(Boolean).join('..'));
            }

            return ranges.join(';');
        }

        const date = state.selection[0] ?? '';

        return config.showTime && date ? `${date} ${state.time}` : date;
    }

    function formattedDate(isoValue) {
        const date = parseIso(isoValue);
        if (! date) return isoValue;
        const parts = calendarFromIso(config.calendar || 'jalali', date);
        const digits = localDigits(`${parts.year}/${pad(parts.month)}/${pad(parts.day)}`, config.locale, config.digits);

        return config.showTime ? `${digits} ${localDigits(state.time, config.locale, config.digits)}` : digits;
    }

    function renderDisplay() {
        if (config.mode === 'range' || config.mode === 'multiple_range') {
            const separator = config.rangeSeparator || ' تا ';
            const ranges = [];

            for (let index = 0; index < state.selection.length; index += 2) {
                const start = state.selection[index];
                const end = state.selection[index + 1];
                ranges.push(end ? formattedDate(start) + separator + formattedDate(end) : formattedDate(start));
            }

            display.value = ranges.join(' ، ');

            return;
        }

        display.value = state.selection.map(formattedDate).join(' ، ');
    }

    function persist() {
        const field = hiddenField();
        field.value = encodedValue();
        field.dispatchEvent(new Event('input', { bubbles: true }));
        field.dispatchEvent(new Event('change', { bubbles: true }));
        renderDisplay();
    }

    function disabledIso(isoValue) {
        const disabled = String(config.disabledDates ?? '').split(',').map(item => item.trim()).filter(Boolean);

        return disabled.includes(isoValue);
    }

    function disabledDay(date) {
        const days = String(config.disabledDays ?? '').split(',').map(Number).filter(Number.isFinite);

        return days.includes(date.getUTCDay());
    }

    function outsideBounds(date) {
        const value = iso(date);
        if (config.minDate && value < config.minDate) return true;
        if (config.maxDate && value > config.maxDate) return true;

        return false;
    }

    function open() {
        close();
        state.panel = document.createElement('div');
        state.panel.className = 'pb-date-panel';
        state.panel.setAttribute('data-pb-overlay', '1');
        state.panel.dir = 'rtl';
        Object.entries(config.vars || {}).forEach(([name, value]) => {
            if (value !== null && value !== undefined && value !== '') {
                state.panel.style.setProperty(name, String(value));
            }
        });
        document.body.appendChild(state.panel);
        document.addEventListener('mousedown', onOutsideClick, true);
        document.addEventListener('keydown', onEscape, true);
        window.addEventListener('resize', position);
        renderPanel();
        position();
    }

    function close() {
        state.panel?.remove();
        state.panel = null;
        document.removeEventListener('mousedown', onOutsideClick, true);
        document.removeEventListener('keydown', onEscape, true);
        window.removeEventListener('resize', position);
    }

    function onOutsideClick(event) {
        if (! state.panel?.contains(event.target) && ! display.contains(event.target)) close();
    }

    function onEscape(event) {
        if (event.key !== 'Escape') return;
        event.stopPropagation();
        close();
    }

    function position() {
        if (! state.panel) return;
        const rect = display.getBoundingClientRect();
        const width = 320;
        let left = document.documentElement.dir === 'rtl' ? rect.right - width : rect.left;
        left = Math.max(8, Math.min(left, window.innerWidth - width - 8));
        let top = rect.bottom + 8;
        if (top + state.panel.offsetHeight > window.innerHeight - 8) {
            top = Math.max(8, rect.top - state.panel.offsetHeight - 8);
        }
        Object.assign(state.panel.style, { left: `${left}px`, top: `${top}px`, width: `${width}px` });
    }

    function pick(date) {
        const value = iso(date);

        if (config.mode === 'multiple') {
            state.selection = state.selection.includes(value)
                ? state.selection.filter(item => item !== value)
                : [...state.selection, value];
        } else if (config.mode === 'multiple_range') {
            if (! state.anchor) {
                state.anchor = value;
                state.selection = [value];
            } else {
                const pair = [state.anchor, value].sort();
                state.selection = [...state.selection, ...pair];
                state.anchor = null;
            }
        } else if (config.mode === 'range') {
            state.selection = state.selection.length >= 2 ? [value] : [...state.selection, value].sort();
        } else {
            state.selection = [value];
            if (! config.showTime) {
                persist();
                close();

                return;
            }
        }

        persist();
        renderPanel();
    }

    function renderPanel() {
        if (! state.panel) return;
        const { year, month } = state.cursor;
        const start = calendarMonthStart(config.calendar, year, month);
        const offset = (start.getUTCDay() - Number(config.firstDay ?? 6) + 7) % 7;
        const count = monthCount(config.calendar, year, month);
        const weekdays = WEEKDAY_ORDER.slice(Number(config.firstDay ?? 6) % 7)
            .concat(WEEKDAY_ORDER.slice(0, Number(config.firstDay ?? 6) % 7));

        state.panel.innerHTML = `
            <div class="pb-date-head">
                <button type="button" data-action="prev" aria-label="ماه قبل">‹</button>
                <strong>${localDigits(monthLabel(config.calendar, year, month, config.locale), config.locale, config.digits)}</strong>
                <button type="button" data-action="next" aria-label="ماه بعد">›</button>
            </div>
            <div class="pb-date-week">
                ${weekdays.map(day => `<span>${WEEKDAY_LABELS[day]}</span>`).join('')}
            </div>
            <div class="pb-date-days">
                ${Array.from({ length: offset }, () => '<span></span>').join('')}
                ${Array.from({ length: count }, (_, index) => {
                    const date = new Date(start.getTime() + index * 86400000);
                    const value = iso(date);
                    const inactive = outsideBounds(date) || disabledDay(date) || disabledIso(value);
                    const active = state.selection.includes(value) ? ' active' : '';

                    return `<button type="button" data-day="${value}" class="pb-date-day${active}${inactive ? ' disabled' : ''}" ${inactive ? 'disabled' : ''}>${localDigits(index + 1, config.locale, config.digits)}</button>`;
                }).join('')}
            </div>
            ${config.showTime ? `<div class="pb-date-time"><label>ساعت</label><input type="time" step="${(config.timeStep ?? 15) * 60}" value="${state.time}"></div>` : ''}
            <div class="pb-date-foot">
                ${config.todayButton !== false ? '<button type="button" data-action="today">امروز</button>' : ''}
                ${config.clearButton !== false ? '<button type="button" data-action="clear">پاک کردن</button>' : ''}
                <button type="button" data-action="done">تایید</button>
            </div>
        `;

        state.panel.querySelectorAll('[data-day]').forEach(button => {
            button.addEventListener('click', () => pick(parseIso(button.dataset.day)));
        });
        state.panel.querySelectorAll('[data-action]').forEach(button => {
            button.addEventListener('click', () => {
                const action = button.dataset.action;
                if (action === 'prev') state.cursor = previousMonth(config.calendar, state.cursor.year, state.cursor.month);
                if (action === 'next') state.cursor = nextMonth(config.calendar, state.cursor.year, state.cursor.month);
                if (action === 'today') {
                    const today = new Date();
                    state.cursor = calendarFromCursor(config.calendar, today);
                    pick(today);
                }
                if (action === 'clear') {
                    state.selection = [];
                    state.anchor = null;
                    persist();
                }
                if (action === 'done') {
                    persist();
                    close();

                    return;
                }
                renderPanel();
                position();
            });
        });
        state.panel.querySelector('input[type="time"]')?.addEventListener('change', event => {
            state.time = event.target.value || '00:00';
            persist();
        });
    }

    renderDisplay();
}

export function initFormDatePickers(root = document) {
    root.querySelectorAll('[data-pb-date]').forEach(attach);
}

export default function bootFormDatePickers(root = document) {
    initFormDatePickers(root);

    const observer = new MutationObserver(() => initFormDatePickers(root));
    observer.observe(root.body ?? root, { childList: true, subtree: true });
    document.addEventListener('livewire:navigated', () => initFormDatePickers(root));
}
