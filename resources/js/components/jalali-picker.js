/**
 * Standalone Alpine Shamsi (Jalali) date / time picker.
 * No framework dependency: one hidden input is the only value surface.
 * The panel is portaled to <body>, so no parent overflow or stacking context
 * can ever clip it. Works in any Alpine project.
 */

const DIGITS = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
export const jalaliDigits = DIGITS;
const MONTHS = [
    'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور',
    'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند',
];
const WEEKDAYS = ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'];
const BASE_YEAR = 1400;
const BASE_DATE = Date.UTC(2021, 2, 21); // 1400/01/01

export const persianDigits = (value) => String(value ?? '').replace(/\d/g, (digit) => DIGITS[Number(digit)]);

const westernDigits = (value) => String(value ?? '')
    .replace(/[۰-۹]/g, (digit) => String(DIGITS.indexOf(digit)))
    .replace(/[٠-٩]/g, (digit) => String(digit.charCodeAt(0) - 0x0660));

const isLeap = (year) => {
    const cycle = (((year - 474) % 2820) + 2820) % 2820;
    return ((cycle + 474 + 38) * 682) % 2816 < 682;
};

const monthLength = (year, month) => (month <= 6 ? 31 : month <= 11 ? 30 : isLeap(year) ? 30 : 29);

function toGregorian(year, month, day) {
    let days = day - 1;
    for (let current = BASE_YEAR; current < year; current++) days += isLeap(current) ? 366 : 365;
    for (let current = 1; current < month; current++) days += monthLength(year, current);
    return new Date(BASE_DATE + days * 86400000);
}

function fromGregorian(date) {
    let days = Math.floor((Date.UTC(date.getFullYear(), date.getMonth(), date.getDate()) - BASE_DATE) / 86400000);
    let year = BASE_YEAR;
    while (days >= (isLeap(year) ? 366 : 365)) { days -= isLeap(year) ? 366 : 365; year++; }
    while (days < 0) { year--; days += isLeap(year) ? 366 : 365; }
    let month = 1;
    while (days >= monthLength(year, month)) { days -= monthLength(year, month); month++; }
    return { year, month, day: days + 1 };
}

const pad = (value) => String(value).padStart(2, '0');

function parseJalali(value) {
    const match = String(value ?? '').match(/(\d{4})\/(\d{1,2})\/(\d{1,2})/);
    return match ? { year: Number(match[1]), month: Number(match[2]), day: Number(match[3]) } : null;
}

function compareJalali(a, b) {
    return a.year - b.year || a.month - b.month || a.day - b.day;
}

export { toGregorian, fromGregorian, parseJalali, compareJalali, monthLength, isLeap, pad, westernDigits, MONTHS, WEEKDAYS };

export default function registerJalaliPicker(Alpine) {
    Alpine.data('jalaliPicker', (config = {}) => ({
        mode: config.mode || (config.onlyTime ? 'time' : config.showTime ? 'datetime' : 'date'),
        placeholder: config.placeholder || 'انتخاب کنید',
        minYear: config.minYear || 1300,
        maxYear: config.maxYear || 1500,
        open: false,
        view: 'day',
        uid: null,
        minDate: null,
        maxDate: null,
        year: 1400,
        month: 1,
        day: null,
        hour: 12,
        minute: 0,
        months: MONTHS,
        weekdays: WEEKDAYS,
        years: [],
        slots: Array.from({ length: 42 }, (_, index) => index),
        isMobile: false,
        fa: (value) => persianDigits(value),
        pad: (value) => String(value).padStart(2, '0'),

        get hasDate() { return this.mode === 'date' || this.mode === 'datetime'; },
        get hasTime() { return this.mode === 'time' || this.mode === 'datetime'; },
        get monthName() { return MONTHS[this.month - 1] ?? ''; },
        get rawValue() {
            const date = this.hasDate ? `${this.year}/${pad(this.month)}/${pad(this.day ?? 1)}` : '';
            const time = this.hasTime ? `${pad(this.hour)}:${pad(this.minute)}` : '';
            return [date, time].filter(Boolean).join(' ');
        },
        get displayValue() { return this.rawValue ? persianDigits(this.rawValue) : this.placeholder; },
        get cells() {
            if (! this.hasDate) return [];
            const offset = (toGregorian(this.year, this.month, 1).getUTCDay() + 1) % 7;
            const total = monthLength(this.year, this.month);
            const cells = Array(offset).fill(null);
            for (let day = 1; day <= total; day++) cells.push(day);
            while (cells.length < 42) cells.push(null);
            return cells;
        },

        init() {
            if (this.initialized) return;
            this.initialized = true;
            this.minDate = parseJalali(config.minDate);
            this.maxDate = parseJalali(config.maxDate);
            const today = fromGregorian(new Date());
            for (let year = this.minYear; year <= this.maxYear; year++) this.years.push(year);
            this.year = today.year;
            this.month = today.month;
            this.hour = new Date().getHours();
            this.minute = new Date().getMinutes();

            const parsed = this.parse(westernDigits(config.value ?? ''));
            if (parsed) {
                this.year = parsed.year;
                this.month = parsed.month;
                this.day = parsed.day;
                if (parsed.hour !== null) this.hour = parsed.hour;
                if (parsed.minute !== null) this.minute = parsed.minute;
            }
            if (this.$refs.value) this.$refs.value.value = this.rawValue;

            this.onResize = () => { this.isMobile = window.innerWidth < 640; if (this.open) this.position(); };
            this.onScroll = () => { if (this.open) this.position(); };
            this.onKey = (event) => { if (event.key === 'Escape' && this.open) this.close(); };
            this.onReset = () => this.clear(false);
            this.onNavigating = () => {
                this.open = false;
                // Portals live in <body>, which wire:navigate replaces. Mark the
                // next history restoration so the picker can be rebuilt.
                sessionStorage.setItem('jalali-back-reload', '1');
            };
            this.onNavigated = () => { if (this.open) this.$nextTick(() => this.position()); };
            this.onPageShow = () => { if (this.open) this.$nextTick(() => this.position()); };
            this.onOutside = (event) => {
                if (! this.open) return;
                if (this.$refs.panel?.contains(event.target) || this.$refs.trigger?.contains(event.target)) return;
                this.close();
            };
            document.addEventListener('click', this.onOutside);
            window.addEventListener('resize', this.onResize, { passive: true });
            window.addEventListener('scroll', this.onScroll, { passive: true, capture: true });
            window.addEventListener('keydown', this.onKey);
            window.addEventListener('jalali-picker-reset', this.onReset);
            document.addEventListener('livewire:navigating', this.onNavigating);
            document.addEventListener('livewire:navigated', this.onNavigated);
            window.addEventListener('pageshow', this.onPageShow);
            this.onResize();

        },

        destroy() {
            window.removeEventListener('resize', this.onResize);
            window.removeEventListener('scroll', this.onScroll, true);
            window.removeEventListener('keydown', this.onKey);
            window.removeEventListener('jalali-picker-reset', this.onReset);
            document.removeEventListener('click', this.onOutside);
            document.removeEventListener('livewire:navigating', this.onNavigating);
            document.removeEventListener('livewire:navigated', this.onNavigated);
            window.removeEventListener('pageshow', this.onPageShow);
            this.open = false;
            this.$refs.panel?.remove();
            this.$refs.backdrop?.remove();
        },

        parse(value) {
            const match = String(value).match(/^(\d{4})\/(\d{1,2})\/(\d{1,2})(?:\s+(\d{1,2}):(\d{1,2}))?/);
            if (! match) return null;
            return {
                year: Number(match[1]), month: Number(match[2]), day: Number(match[3]),
                hour: match[4] !== undefined ? Number(match[4]) : null,
                minute: match[5] !== undefined ? Number(match[5]) : null,
            };
        },

        toggle() { this.open ? this.close() : this.openPicker(); },
        openPicker() {
            this.view = ! this.hasDate ? 'time' : 'day';
            this.open = true;
            this.$nextTick(() => this.position());
        },
        close() { this.open = false; },
        position() {
            const panel = this.$refs.panel;
            if (! panel || ! this.open) return;
            const trigger = this.$refs.trigger?.getBoundingClientRect();
            if (! trigger) return;

            if (this.isMobile) {
                Object.assign(panel.style, {
                    left: '0px', right: '0px', bottom: '0px', top: 'auto',
                    width: '100%', maxHeight: '86vh',
                });
                return;
            }

            const width = 340;
            const rtl = document.documentElement.dir === 'rtl';
            let left = rtl ? trigger.right - width : trigger.left;
            left = Math.max(8, Math.min(left, window.innerWidth - width - 8));
            let top = trigger.bottom + 10;
            if (top + panel.offsetHeight > window.innerHeight - 10) {
                top = Math.max(10, trigger.top - panel.offsetHeight - 10);
            }
            Object.assign(panel.style, {
                left: `${left}px`, top: `${top}px`, bottom: 'auto', right: 'auto', width: `${width}px`,
            });
        },

        commit(close = true) {
            if (this.$refs.value) {
                this.$refs.value.value = this.rawValue;
                this.$refs.value.dispatchEvent(new Event('input', { bubbles: true }));
                this.$refs.value.dispatchEvent(new Event('change', { bubbles: true }));
            }
            if (close) this.open = false;
        },
        clear(notify = true) {
            this.day = null;
            if (this.$refs.value) {
                this.$refs.value.value = '';
                if (notify) {
                    this.$refs.value.dispatchEvent(new Event('input', { bubbles: true }));
                    this.$refs.value.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
            this.open = false;
        },
        selectToday() {
            const today = fromGregorian(new Date());
            this.year = today.year; this.month = today.month; this.day = today.day;
            this.hour = new Date().getHours(); this.minute = new Date().getMinutes();
            this.commit();
        },
        showYears() {
            this.view = 'year';
            this.$nextTick(() => {
                this.$refs.panel?.querySelector('[data-selected-year]')?.scrollIntoView({ block: 'center' });
            });
        },
        pickYear(year) { this.year = year; this.view = 'month'; },
        pickMonth(month) { this.month = month; this.view = 'day'; },
        selectDay(day) {
            if (! day) return;
            this.day = day;
            if (! this.hasTime) this.commit();
        },
        setTime(hour, minute) { this.hour = hour % 24; this.minute = minute % 60; },
        previousMonth() { this.month--; if (this.month < 1) { this.month = 12; this.year--; } },
        nextMonth() { this.month++; if (this.month > 12) { this.month = 1; this.year++; } },
        previousYear() { this.year = Math.max(this.minYear, this.year - 1); },
        nextYear() { this.year = Math.min(this.maxYear, this.year + 1); },
        isToday(day) {
            const today = fromGregorian(new Date());
            return today.year === this.year && today.month === this.month && today.day === day;
        },
        isSelected(day) { return this.day === day; },
        isDisabled(day) {
            if (! day || ! this.hasDate) return ! day;
            const current = { year: this.year, month: this.month, day };
            if (this.minDate && compareJalali(current, this.minDate) < 0) return true;
            if (this.maxDate && compareJalali(current, this.maxDate) > 0) return true;
            return false;
        },
    }));


    if (! window.__jalaliBackHandlerReady) {
        window.__jalaliBackHandlerReady = true;
        const restoreAfterBack = () => {
            if (! sessionStorage.getItem('jalali-back-reload')) return;
            if (! document.querySelector('.jal-root')) return;
            sessionStorage.removeItem('jalali-back-reload');
            window.location.reload();
        };
        window.addEventListener('pageshow', restoreAfterBack);
        window.addEventListener('popstate', restoreAfterBack);
    }
}
