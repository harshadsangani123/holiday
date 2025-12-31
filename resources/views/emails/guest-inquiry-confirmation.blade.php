@component('mail::message')
# Inquiry Received

Thank you for your inquiry, {{ $inquiry->name }}!

We have received your message and will get back to you soon.

@if($inquiry->plan)
Inquiry about: {{ $inquiry->plan->title }}
@endif

Thanks,<br>
{{ config('app.name') }}
@endcomponent

