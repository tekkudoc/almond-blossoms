@props(['label' => null])
@if ($label)
{{ $label }}:
@endif
{{ trim($slot) }}
