<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
class CompanyDetailsFormRequest extends FormRequest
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
            'company_name' => 'required|string|max:255',
            'industry_type' => 'required',
            'employee_type' => ['required', Rule::in(config('constant.employee_type'))],
            'company_address' => 'required|string|max:1000',
            'pin_code' => 'required|integer|min:100000|max:999999',
            'company_email' => $this->user_id != null 
            ? 'required|email|max:255|unique:users,email,'.$this->user_id 
            : 'required|email|max:255|unique:users,email',
            'company_phone' => ['required', 'max:20', 'regex:/^[\+]?[0-9\s\-\(\)]+$/', Rule::unique('users', 'contact_no')->ignore($this->user_id),],
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'company_name.required' => 'Company name is required.',
            'industry_type.required' => 'Industry type is required.',
            'industry_type.in' => 'Industry type must be a valid industry type.',
            'employee_type.required' => 'Employee type is required.',
            'employee_type.in' => 'Employee type must be a valid employee type.',
            'company_address.required' => 'Company address is required.',
            'pin_code.required' => 'Pin code is required.',
            'pin_code.integer' => 'Pin code must be a valid number.',
            'pin_code.min' => 'Pin code must be at least 6 digits.',
            'pin_code.max' => 'Pin code must not exceed 6 digits.',
            'company_email.required' => 'Company email is required.',
            'company_email.email' => 'Company email must be a valid email address.',
            'company_email.unique' => 'Company email is already exists.',
            'company_phone.required' => 'Company phone is required.',
            'company_phone.max' => 'Company phone must not exceed 20 characters.',
            'company_phone.regex' => 'Company phone must be a valid phone number.',
            'city.required' => 'City is required.',
            'state.required' => 'State is required.',
        ];
    }

    // protected function failedValidation(Validator $validator)
    // {
    //     if ($this->expectsJson()) {
    //         throw new HttpResponseException(
    //             response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation failed',
    //                 'errors' => $validator->errors()
    //             ], 422)
    //         );
    //     }

    //     parent::failedValidation($validator);
    // }
}
