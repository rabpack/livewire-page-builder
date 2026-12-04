{{-- The speed options of the settings gear: one source so the labels can
     never drift from the values the click handler applies. --}}
@foreach ($speeds as $rate)
    <button type="button" role="menuitem" data-pbv-rate="{{ $rate }}"
            class="{{ $rate === 1 ? 'is-active' : '' }}">
        {{ rtrim(rtrim(number_format($rate, 2, '.', ''), '0'), '.') }}x
    </button>
@endforeach
