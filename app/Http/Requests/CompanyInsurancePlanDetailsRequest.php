<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyInsurancePlanDetailsRequest extends FormRequest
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
            'insurer_item' => 'required',
            'premium_amount' => 'required|numeric|min:0.1',
            'policy_number' => 'required|string|max:255',
            'float_balance' => 'required|numeric|min:0.1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'tpa_item' => 'required',
            'policy_type' => 'required|string',
            'policy_file' => $this->policy_file_upload_status == 'true' ? 'nullable|file|mimes:pdf|max:5120' : 'required|file|mimes:pdf|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'insurer_item.required' => 'Insurer name is required.',
            'premium_amount.required' => 'Premium amount is required.',
            'premium_amount.numeric' => 'Premium amount must be a number.',
            'premium_amount.min' => 'Premium amount must be greater than 0.',
            'policy_number.required' => 'Policy number is required.',
            'policy_number.string' => 'Policy number must be a string.',
            'policy_number.max' => 'Policy number must not exceed 255 characters.',
            'float_balance.required' => 'Float balance is required.',
            'float_balance.numeric' => 'Float balance must be a number.',
            'float_balance.min' => 'Float balance must be greater than 0.',
            'start_date.required' => 'Start date is required.',
            'end_date.required' => 'End date is required.',
            'tpa_item.required' => 'TPA name is required.',
            'plan_type.required' => 'Plan type is required.',
            'plan_type.string' => 'Plan type must be a string.',
            'policy_file.required' => 'Policy file is required.',
            'policy_file.file' => 'Policy file must be a file.',
            'policy_file.mimes' => 'Policy file must be a PDF file.',
            'policy_file.max' => 'Policy file must be less than 5MB.',
        ];
    }
}
