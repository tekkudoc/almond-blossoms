<x-mail::message>
# New inquiry

{{ $inquiry->first_name }} {{ $inquiry->last_name }} has sent an inquiry through the website.

<x-mail::table>
| | |
|:--|:--|
| **Name** | {{ $inquiry->first_name }} {{ $inquiry->last_name }} |
| **Email** | {{ $inquiry->email }} |
| **Phone** | {{ $inquiry->phone }} |
| **Event type** | {{ $inquiry->event_type ?: '—' }} |
| **Location** | {{ $inquiry->event_location }} |
| **Event date** | {{ $inquiry->event_date ?: '—' }} |
| **Guests** | {{ $inquiry->guest_numbers ?: '—' }} |
| **Budget** | {{ $inquiry->approximate_budget }} |
| **Found us via** | {{ $inquiry->found_us_via }} |
</x-mail::table>

**Message**

{{ $inquiry->message }}

<x-mail::button :url="route('inquiries.index')">
View in dashboard
</x-mail::button>

Reply to this email to answer {{ $inquiry->first_name }} directly.
</x-mail::message>
