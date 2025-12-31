@component('mail::message')
# New Booking Received

A new booking has been submitted:

- Guest Name: {{ $booking->full_name }}
- Email: {{ $booking->email }}
- Phone: {{ $booking->phone }}
- Plan: {{ $booking->plan->title }}
- Booking Date: {{ $booking->booking_date->format('F j, Y') }}
- Number of People: {{ $booking->number_of_people }}

@if($booking->message)
Message: {{ $booking->message }}
@endif

Please review and confirm the booking in the admin panel.

Thanks,<br>
{{ config('app.name') }}
@endcomponent

