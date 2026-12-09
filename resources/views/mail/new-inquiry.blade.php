<x-mail::message>
<x-mail::eyebrow>New inquiry</x-mail::eyebrow>

# {{ $name }} would love to work with you

{{ $inquiry->first_name }} has just sent an inquiry through the website. Their details are below, and you can reply to this email to answer them directly.

<x-mail::summary :items="$summary" />

<x-mail::details :rows="$details" />

<x-mail::quote label="Their message">
{{ $inquiry->message }}
</x-mail::quote>

<x-mail::button :url="route('inquiries.index')">
View in dashboard
</x-mail::button>

<x-slot:subcopy>
Received on {{ $inquiry->created_at->timezone('Europe/London')->format('l j F Y \a\t g:ia') }}. This inquiry is also saved in your dashboard.
</x-slot:subcopy>
</x-mail::message>
