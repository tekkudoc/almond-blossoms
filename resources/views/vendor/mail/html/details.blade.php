@props(['rows' => []])
<table class="details" width="100%" cellpadding="0" cellspacing="0" role="presentation">
@foreach ($rows as $label => $row)
<tr>
<td class="details-label">{{ $label }}</td>
<td class="details-value">
@if (is_array($row))
<a href="{{ $row['href'] }}">{{ $row['text'] }}</a>
@else
{{ $row }}
@endif
</td>
</tr>
@endforeach
</table>
