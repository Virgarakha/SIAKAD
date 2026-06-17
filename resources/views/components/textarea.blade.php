@props([
    'label' => null,
    'name' => null,
    'value' => null,
    'rows' => 3,
    'placeholder' => '',
    'required' => false,
    'readonly' => false,
    'disabled' => false,
    'id' => null,
    'class' => '',
    'hint' => null,
    'error' => null,
])

@php
    $inputId = $id ?? $name;
    $hasError = $error || (isset($errors) && $errors->has($name));
    $errorMessage = $error ?? (isset($errors) && $errors->has($name) ? $errors->first($name) : null);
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

    <textarea
        name="{{ $name }}"
        id="{{ $inputId }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $readonly ? 'readonly' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        class="form-control {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>

    @if($hasError)
        <div class="invalid-feedback">{{ $errorMessage }}</div>
    @endif

    @if($hint)
        <div class="form-text text-muted">{{ $hint }}</div>
    @endif
</div>
