@props([
    'id' => 'modal',
    'title' => null,
    'size' => null, // sm, lg, xl, fullscreen
    'centered' => true,
    'scrollable' => false,
    'static' => false,
    'footer' => true,
    'submitText' => 'Simpan',
    'cancelText' => 'Tutup',
    'formAction' => null,
    'formMethod' => 'POST',
    'formFiles' => false,
    'formId' => null,
])

@php
    $sizeClass = match($size) {
        'sm' => 'modal-sm',
        'lg' => 'modal-lg',
        'xl' => 'modal-xl',
        'fullscreen' => 'modal-fullscreen',
        default => '',
    };
@endphp

<div
    class="modal fade"
    id="{{ $id }}"
    tabindex="-1"
    @if($static) data-bs-backdrop="static" data-bs-keyboard="false" @endif
    aria-labelledby="{{ $id }}Label"
    aria-hidden="true"
>
    <div class="modal-dialog {{ $sizeClass }} {{ $centered ? 'modal-dialog-centered' : '' }} {{ $scrollable ? 'modal-dialog-scrollable' : '' }}">
        <div class="modal-content">
            @if($formAction)
                <x-form
                    :action="$formAction"
                    :method="$formMethod"
                    :files="$formFiles"
                    :id="$formId"
                >
            @endif

            @if($title)
                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $id }}Label">{{ $title }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            @endif

            <div class="modal-body">
                {{ $slot }}
            </div>

            @if($footer)
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ $cancelText }}</button>
                    @if($formAction)
                        <button type="submit" class="btn btn-primary">{{ $submitText }}</button>
                    @endif
                </div>
            @else
                {{ $footerSlot ?? '' }}
            @endif

            @if($formAction)
                </x-form>
            @endif
        </div>
    </div>
</div>
