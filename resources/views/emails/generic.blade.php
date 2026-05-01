@component('mail::message')
{{-- Header: Client Name --}}
{{-- # {{ $client->name }} --}}

{{-- Panel for Leads Check Logo --}}
@component('mail::panel')
![Leads Check Logo]({{ asset('images/lc.png') }})
@endcomponent

{{-- Body of the email --}}
{!! $body !!}

{{-- Footer --}}
Best regards,<br>
{{ $client->name }} Marketing Team<br>
Contact: {{ $client->phone }}
@endcomponent