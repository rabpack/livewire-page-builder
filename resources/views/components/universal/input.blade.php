@php
    // One draggable form field: it reuses the exact markup of a form field and
    // binds to this component's own $value / $uploads / $fieldErrors.
    $catalog = app(\Elearnac\PageBuilder\Support\TailwindCatalog::class);
    $field = \Elearnac\PageBuilder\Support\FormSchema::normalize([$settings])[0];
    $fieldId = 'pb-f-'.preg_replace('/[^a-zA-Z0-9_-]/', '-', (string) $path);
    $recaptchaSettings = ['recaptcha_site_key' => (string) ($settings['recaptcha_site_key'] ?? '')];
@endphp
<div class="pb-block pb-input {{ $catalog->classes($settings) }}" style="{{ $style }}">
    @include('page-builder::components.partials.form-field', [
        'field' => $field,
        'fieldId' => $fieldId,
        'childMode' => true,
        'childValue' => $value,
        'settings' => $settings + $recaptchaSettings,
        'preview' => (bool) $editable,
    ])
</div>
