@props(['rows' => []])
@foreach ($rows as $label => $row)
{{ $label }}: {{ is_array($row) ? $row['text'] : $row }}
@endforeach
