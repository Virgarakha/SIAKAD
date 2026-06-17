@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'readonly' => false,
    'disabled' => false,
    'id' => null,
    'class' => '',
    'hint' => null,
    'error' => null,
    'prepend' => null,
    'append' => null,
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

    @if($prepend || $append)
        <div class="input-group">
            @if($prepend)
                <span class="input-group-text">{!! $prepend !!}</span>
            @endif

            <input
                type="{{ $type }}"
                name="{{ $name }}"
                id="{{ $inputId }}"
                value="{{ old($name, $value) }}"
                placeholder="{{ $placeholder }}"
                {{ $required ? 'required' : '' }}
                {{ $readonly ? 'readonly' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                class="form-control {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
                {{ $attributes }}
            >

            @if($append)
                <span class="input-group-text">{!! $append !!}</span>
            @endif

            @if($hasError)
                <div class="invalid-feedback">{{ $errorMessage }}</div>
            @endif
        </div>
    @else
        <input
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $inputId }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $readonly ? 'readonly' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            class="form-control {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
            {{ $attributes }}
        >

        @if($hasError)
            <div class="invalid-feedback">{{ $errorMessage }}</div>
        @endif
    @endif

    @if($hint)
        <div class="form-text text-muted">{{ $hint }}</div>
    @endif
</div>
