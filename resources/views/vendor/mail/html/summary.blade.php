@props(['items' => []])
<table class="summary" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
@foreach ($items as $label => $value)
<td class="summary-item">
<span class="summary-label">{{ $label }}</span>
<span class="summary-value">{{ $value }}</span>
</td>
@endforeach
</tr>
</table>
