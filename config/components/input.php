<?php

use Elearnac\PageBuilder\Livewire\Components\InputBlock;
use Elearnac\PageBuilder\Support\ComponentBlueprint;

// The standalone field reuses the exact field definition of a form field, so a
// dropped input and a built-in one share one set of settings and styles.
$formFields = (require __DIR__.'/form-fields.php')['subfields'];

return [
    'input' => ComponentBlueprint::make(
        'فیلد فرم',
        'فرم',
        'far fa-i-cursor',
        'input',
        $formFields,
        [
            'variant' => 'input',
            'description' => 'یک فیلد فرم مستقل که می‌توان آن را داخل فرم یا هر بخش دیگری صفحه قرار داد.',
            'class' => InputBlock::class,
            'input' => true,
        ]
    ),
];
