<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'plan_id' => ['required', 'exists:plans,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'number_of_people' => ['required', 'integer', 'min:1'],
            'message' => ['nullable', 'string'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->has('plan_id') && $this->has('number_of_people')) {
                $plan = \App\Models\Plan::find($this->plan_id);
                if ($plan && $this->number_of_people > $plan->max_people) {
                    $validator->errors()->add(
                        'number_of_people',
                        "The number of people cannot exceed {$plan->max_people}."
                    );
                }
            }
        });
    }
}
