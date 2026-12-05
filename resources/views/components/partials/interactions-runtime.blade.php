<style data-page-builder-interactions-style>
    .pb-interaction-hidden { display: none !important; }
</style>
<script data-page-builder-interactions>
(() => {
    'use strict';

    // One delegated listener set for the whole page: Livewire morphs replace
    // block markup constantly, so per-element bindings would silently die.
    if (window.__pbInteractions) return;
    window.__pbInteractions = true;

    const HIDDEN = 'pb-interaction-hidden';
    const inBuilder = () => !! document.querySelector('[data-page-builder-builder]');

    const rulesOf = (host) => {
        try {
            const parsed = JSON.parse(host.getAttribute('data-pb-interactions') || '[]');
            return Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            return [];
        }
    };

    // A target is either an HTML id the owner gave a block ("#cta") or the
    // block's document path ("0.children.2"), both rendered as data-pb-path.
    // Duplicating a block duplicates its id too, so EVERY match is driven —
    // not just the first one in the document.
    const findTargets = (rule) => {
        const raw = String(rule.target || '').trim();
        if (raw === '') return [];
        const selector = raw.charAt(0) === '#'
            ? raw
            : '[data-pb-path="' + raw.replace(/"/g, '\\"') + '"]';
        try {
            return Array.prototype.slice.call(document.querySelectorAll(selector));
        } catch (error) {
            return [];
        }
    };

    const setVisible = (element, visible) => element.classList.toggle(HIDDEN, ! visible);

    const apply = (rule, enter) => {
        const action = String(rule.action || '');
        if (action === 'navigate') {
            // The builder must never navigate away from the canvas.
            if (enter && ! inBuilder() && rule.target) location.href = String(rule.target);
            return;
        }

        findTargets(rule).forEach((element) => {
            if (action === 'show') setVisible(element, enter);
            else if (action === 'hide') setVisible(element, ! enter);
            else if (action === 'toggle') setVisible(element, element.classList.contains(HIDDEN));
            else if (action === 'toggle-class' && rule.class) element.classList.toggle(String(rule.class), enter);
            else if (action === 'scroll' && enter) element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    };

    // A second click on a "show" rule would otherwise do nothing: for a click
    // trigger every visibility action means the same thing — flip it.
    const asClickRule = (rule) => {
        const action = String(rule.action || '');
        return action === 'show' || action === 'hide' ? Object.assign({}, rule, { action: 'toggle' }) : rule;
    };

    const matching = (event, trigger) => {
        const host = event.target && event.target.closest
            ? event.target.closest('[data-pb-interactions]')
            : null;
        return host ? rulesOf(host).filter((rule) => rule.trigger === trigger) : [];
    };

    document.addEventListener('click', (event) => {
        matching(event, 'click').forEach((rule) => apply(asClickRule(rule), true));
    }, true);

    const hover = (event, enter) => {
        const host = event.target && event.target.closest
            ? event.target.closest('[data-pb-interactions]')
            : null;
        if (! host) return;
        // Moving between children of the same element is not a real enter/leave.
        if (event.relatedTarget && host.contains(event.relatedTarget)) return;
        rulesOf(host).filter((rule) => rule.trigger === 'hover').forEach((rule) => apply(rule, enter));
    };

    document.addEventListener('pointerover', (event) => hover(event, true), true);
    document.addEventListener('pointerout', (event) => hover(event, false), true);

    document.addEventListener('focusin', (event) => {
        matching(event, 'focus').forEach((rule) => apply(rule, true));
    }, true);

    document.addEventListener('focusout', (event) => {
        matching(event, 'focus').forEach((rule) => apply(rule, false));
    }, true);
})();
</script>
