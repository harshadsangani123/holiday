@component('mail::message')
# Booking Confirmation

Thank you for your booking, {{ $booking->full_name }}!

Your booking details:
- Plan: {{ $booking->plan->title }}
- Date: {{ $booking->booking_date->format('F j, Y') }}
- Number of People: {{ $booking->number_of_people }}
- Status: {{ ucfirst($booking->status) }}

@if($booking->message)
Message: {{ $booking->message }}
@endif

We'll contact you shortly to confirm your booking.

Thanks,<br>
{{ config('app.name') }}
@endcomponent

