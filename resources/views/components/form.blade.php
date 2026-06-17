@props([
    'action' => null,
    'method' => 'POST',
    'files' => false,
    'id' => null,
    'class' => '',
])

@php
    $formMethod = strtoupper($method);
    $useSpoofing = !in_array($formMethod, ['GET', 'POST']);
@endphp

<form
    action="{{ $action }}"
    method="{{ $useSpoofing ? 'POST' : $formMethod }}"
    @if($files) enctype="multipart/form-data" @endif
    @if($id) id="{{ $id }}" @endif
    class="{{ $class }}"
    {{ $attributes }}
>
    @if($useSpoofing)
        @method($formMethod)
    @endif

    @csrf

    {{ $slot }}
</form>
