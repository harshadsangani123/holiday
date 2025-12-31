@component('mail::message')
# New Inquiry Received

A new inquiry has been submitted:

- Name: {{ $inquiry->name }}
- Email: {{ $inquiry->email }}
- Phone: {{ $inquiry->phone }}

@if($inquiry->plan)
Plan: {{ $inquiry->plan->title }}
@endif

Message:
{{ $inquiry->message }}

Please respond to this inquiry from the admin panel.

Thanks,<br>
{{ config('app.name') }}
@endcomponent

