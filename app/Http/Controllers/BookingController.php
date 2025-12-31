<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingStoreRequest;
use App\Mail\AdminBookingNotification;
use App\Mail\GuestBookingConfirmation;
use App\Models\Booking;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function create(Plan $plan)
    {
        return Inertia::render('Booking/Create', [
            'plan' => $plan->load('images'),
        ]);
    }

    public function store(BookingStoreRequest $request)
    {
        $booking = DB::transaction(function () use ($request) {
            $plan = Plan::findOrFail($request->plan_id);

            $booking = Booking::create([
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'plan_id' => $request->plan_id,
                'booking_date' => $request->booking_date,
                'number_of_people' => $request->number_of_people,
                'message' => $request->message,
                'status' => 'new',
            ]);

            Mail::to($request->email)->send(new GuestBookingConfirmation($booking));
            Mail::to(config('mail.from.address'))->send(new AdminBookingNotification($booking));

            return $booking;
        });

        return redirect()->route('plans.show', $booking->plan->slug)
            ->with('success', 'Your booking has been submitted successfully!');
    }
}
