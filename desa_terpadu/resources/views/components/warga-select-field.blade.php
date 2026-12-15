@props([
    'name' => null,
    'id' => null,
    'value' => '',
    'options' => [],
    'placeholder' => 'Pilih dari Data Warga...',
    'customPlaceholder' => 'Ketik nilai sendiri...',
    'class' => 'f-input',
    'required' => false,
    'labelId' => null,
])

@php
    $fieldId = $id ?: ('wf_' . preg_replace('/[^a-zA-Z0-9_]/', '_', (string) ($name ?: uniqid())));
    $val = trim((string) $value);
    $matchedOption = '';
    foreach ($options as $opt) {
        if (mb_strtolower(trim((string) $opt)) === mb_strtolower($val) && $val !== '') {
            $matchedOption = (string) $opt;
            break;
        }
    }
    $isCustom = $val !== '' && $matchedOption === '';
@endphp

<div class="warga-field-combo" data-field-id="{{ $fieldId }}">
    <input type="hidden"
           id="{{ $fieldId }}"
           @if($name) name="{{ $name }}" @endif
           value="{{ $val }}"
           @if($required) required @endif>

    <select id="{{ $fieldId }}_select"
            class="{{ $class }}"
            @if($labelId) aria-labelledby="{{ $labelId }}" @else aria-label="{{ $placeholder }}" @endif
            onchange="window.onWargaComboSelect('{{ $fieldId }}', this.value)">
        <option value="">-- {{ $placeholder }} --</option>
        @foreach($options as $opt)
            <option value="{{ $opt }}" @selected($matchedOption === (string) $opt)>{{ $opt }}</option>
        @endforeach
        <option value="__custom__" @selected($isCustom)>+ Isi Sendiri...</option>
    </select>

    <input type="text"
           id="{{ $fieldId }}_custom"
           class="{{ $class }}"
           @if($labelId) aria-labelledby="{{ $labelId }}" @else aria-label="{{ $customPlaceholder }}" @endif
           value="{{ $isCustom ? $val : '' }}"
           placeholder="{{ $customPlaceholder }}"
           style="margin-top:6px;display:{{ $isCustom ? 'block' : 'none' }}"
           oninput="window.onWargaComboCustomInput('{{ $fieldId }}', this.value)">
</div>
