/**
 * One submission path for page-builder forms.
 *
 * The form's own Livewire component owns validation and persistence, but a
 * standalone input block is a separate component whose deferred wire:model
 * values never travel with the form's request. So the values are read from
 * the DOM — the same place the visitor typed them — and handed over in one
 * call.
 */
const SKIPPED_TYPES = ['heading', 'divider', 'recaptcha', 'file', 'image'];

function checkedValues(scope, selector) {
    return Array.from(scope.querySelectorAll(selector)).filter((input) => input.checked).map((input) => input.value);
}

function collectValue(wrapper, type) {
    switch (type) {
        case 'radio': {
            const checked = wrapper.querySelector('input[type="radio"]:checked');
            return checked ? checked.value : '';
        }

        case 'checkbox':
            return checkedValues(wrapper, 'input[type="checkbox"]');

        case 'multiselect':
            return checkedValues(wrapper, '.pb-multi-options input[type="checkbox"]');

        case 'switch': {
            const toggle = wrapper.querySelector('input[type="checkbox"]');
            if (!toggle) return false;
            return toggle.checked ? (toggle.value || true) : false;
        }

        case 'select': {
            const select = wrapper.querySelector('select');
            if (!select) return '';
            return select.multiple
                ? Array.from(select.selectedOptions).map((option) => option.value)
                : select.value;
        }

        case 'slider': {
            const range = wrapper.querySelector('input[type="range"]');
            return range ? Number(range.value) : null;
        }

        case 'dualslider': {
            const [low, high] = wrapper.querySelectorAll('input[type="range"]');
            return low && high ? { min: Number(low.value), max: Number(high.value) } : null;
        }

        case 'date':
        case 'daterange':
        case 'datetimelocal':
        case 'time':
        case 'month':
        case 'week': {
            const hidden = wrapper.querySelector('[data-pb-date-value]');
            return hidden ? hidden.value : '';
        }

        default: {
            const field = wrapper.querySelector('input, textarea, select');
            return field ? field.value : '';
        }
    }
}

export default function registerFormCollector(Alpine) {
    Alpine.data('pbFormCollector', () => ({
        submit() {
            const payload = {};

            this.$root.querySelectorAll('.pb-form-field[data-field-name]').forEach((wrapper) => {
                const name = wrapper.dataset.fieldName;
                const type = wrapper.dataset.fieldType;

                if (!name || SKIPPED_TYPES.includes(type)) {
                    return;
                }

                payload[name] = collectValue(wrapper, type);
            });

            this.$wire.call('submit', payload);
        },
    }));
}
