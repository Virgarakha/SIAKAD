@props([
    'label' => null,
    'name' => null,
    'options' => [],
    'value' => null,
    'placeholder' => 'Pilih...',
    'required' => false,
    'disabled' => false,
    'multiple' => false,
    'id' => null,
    'class' => '',
    'hint' => null,
    'error' => null,
    'useSelect2' => false,
    'select2Url' => null,
])

@php
    $inputId = $id ?? $name;
    $hasError = $error || (isset($errors) && $errors->has($name));
    $errorMessage = $error ?? (isset($errors) && $errors->has($name) ? $errors->first($name) : null);
    $selectedValue = old($name, $value);
@endphp

<div class="mb-3">
    @if($label)
        <label for="{{ $inputId }}" class="form-label">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif

    <select
        name="{{ $name }}"
        id="{{ $inputId }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        {{ $multiple ? 'multiple' : '' }}
        class="form-select {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
        @if($useSelect2)
            data-plugin="select-2"
            @if($select2Url) data-source="{{ $select2Url }}" @endif
        @endif
        {{ $attributes }}
    >
        @if($placeholder && !$multiple)
            <option value="">{{ $placeholder }}</option>
        @endif

        @foreach($options as $optValue => $optLabel)
            @if(is_array($optLabel))
                <optgroup label="{{ $optValue }}">
                    @foreach($optLabel as $subValue => $subLabel)
                        <option value="{{ $subValue }}" {{ (is_array($selectedValue) ? in_array($subValue, $selectedValue) : $selectedValue == $subValue) ? 'selected' : '' }}>
                            {{ $subLabel }}
                        </option>
                    @endforeach
                </optgroup>
            @else
                <option value="{{ $optValue }}" {{ (is_array($selectedValue) ? in_array($optValue, $selectedValue) : $selectedValue == $optValue) ? 'selected' : '' }}>
                    {{ $optLabel }}
                </option>
            @endif
        @endforeach
    </select>

    @if($hasError)
        <div class="invalid-feedback">{{ $errorMessage }}</div>
    @endif

    @if($hint)
        <div class="form-text text-muted">{{ $hint }}</div>
    @endif
</div>
