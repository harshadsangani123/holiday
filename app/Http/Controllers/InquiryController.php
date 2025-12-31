<?php

namespace App\Http\Controllers;

use App\Http\Requests\InquiryStoreRequest;
use App\Mail\AdminInquiryNotification;
use App\Mail\GuestInquiryConfirmation;
use App\Models\Inquiry;
use App\Models\Plan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class InquiryController extends Controller
{
    public function create(Request $request)
    {
        $plan = null;
        if ($request->has('plan_id')) {
            $plan = Plan::find($request->plan_id);
        }

        return Inertia::render('Inquiry/Create', [
            'plan' => $plan,
        ]);
    }

    public function store(InquiryStoreRequest $request)
    {
        $inquiry = Inquiry::create($request->validated());

        Mail::to($request->email)->send(new GuestInquiryConfirmation($inquiry));
        Mail::to(config('mail.from.address'))->send(new AdminInquiryNotification($inquiry));

        return redirect()->back()
            ->with('success', 'Your inquiry has been submitted successfully!');
    }
}
