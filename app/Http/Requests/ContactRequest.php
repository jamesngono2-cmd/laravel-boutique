<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
        $type = $this->route('type');
        return $type === 'customer' ? [
            "first_name" => 'bail|required|required',
            "last_name" => 'bail|required|required',
            "email" => 'bail|required|email',
            "phone" => 'bail|required|numeric',
            "subject" => 'bail|required|max: 30',
            "message" => 'bail|required|max:250',

        ] :  [
            "contact_person" => 'bail|required|required',
            "company_name" => 'bail|required|required',
            "email" => 'bail|required|email',
            "phone" => 'bail|required|numeric',
            "subject" => 'bail|required|max: 30',
            "message" => 'bail|required|max:250',

        ];
    }
}
