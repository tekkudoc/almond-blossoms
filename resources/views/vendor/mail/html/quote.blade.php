@props(['label' => null])
<table class="quote" width="100%" cellpadding="0" cellspacing="0" role="presentation">
@if ($label)
<tr>
<td class="quote-label">{{ $label }}</td>
</tr>
@endif
<tr>
<td class="quote-body">{!! nl2br(e(trim($slot))) !!}</td>
</tr>
</table>
