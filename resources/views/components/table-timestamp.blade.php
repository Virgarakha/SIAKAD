@props(['date' => null])

@if($date)
    <span class="text-muted small">{{ $date }}</span>
@else
    <span class="text-muted small">-</span>
@endif
