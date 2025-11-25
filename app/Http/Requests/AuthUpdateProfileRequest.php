<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthUpdateProfileRequest extends FormRequest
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
            "name" => "nullable|string|max:255",
            "email" => "nullable|email|min:11|max:50|unique:users,email",
            "phone" => "nullable|digits_between:10,15|unique:users,phone",
            "address" => "nullable|string|min:4|max:255",
            "image" => "nullable|image|mimes:png,jpg,jpeg,svg",
        ];
    }


    public function messages()
    {
        return [
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',

            'email.email' => 'The email must be a valid email address.',
            'email.min' => 'The email must be at least 11 characters.',
            'email.max' => 'The email may not be greater than 50 characters.',
            'email.unique' => 'The email has already been taken.',

            'phone.digits_between' => 'The phone number must be between 10 and 15 digits.',
            'phone.unique' => 'The phone number has already been taken.',

            'address.string' => 'The address must be a string.',
            'address.min' => 'The address must be at least 4 characters.',
            'address.max' => 'The address may not be greater than 255 characters.',

            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a file of type: png, jpg, jpeg, svg.',
        ];
    }
}
