<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdminCreateRequest extends FormRequest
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
            "name"=> "required|string|min:3|max:255",
            "email" => "required|email|unique:users,email|min:11|max:255",
            "phone"=>"required|digits_between:10,15",
            "Address" => "nullable|string|max:255",
            "image" => "nullable|image|mimes:png,jpg,jpeg,svg",
            "role" => "nullable|in:admin,superAdmin",
            "password" => "required|string|min:6|max:50",
            "job_title" => "required|string|min:3|max:50",
            "status" => "nullable|in:active.inactive",
            "user_id" => "required",
            "created_by" => "nullable"
        ];
    }

    public function messages()
{
    return [
        "name.required" => "The name field is required.",
        "name.string"   => "The name must be a valid string.",
        "name.min"      => "The name must be at least 3 characters.",
        "name.max"      => "The name may not exceed 255 characters.",

        "email.required" => "The email field is required.",
        "email.email"    => "The email format is invalid.",
        "email.unique"   => "This email is already taken.",
        "email.min"      => "The email must be at least 11 characters.",
        "email.max"      => "The email may not exceed 255 characters.",

        "phone.required"        => "The phone number is required.",
        "phone.digits_between"  => "The phone number must be between 10 and 15 digits.",

        "Address.string" => "The address must be a valid string.",
        "Address.max"    => "The address may not exceed 255 characters.",

        "image.image" => "The file must be an image.",
        "image.mimes" => "The image must be a file of type: png, jpg, jpeg, svg.",

        "role.in" => "The role must be either admin or superAdmin.",

        "password.required" => "The password field is required.",
        "password.string"   => "The password must be a valid string.",
        "password.min"      => "The password must be at least 6 characters.",
        "password.max"      => "The password may not exceed 50 characters.",

        "job_title.required" => "The job title is required.",
        "job_title.string"   => "The job title must be a valid string.",
        "job_title.min"      => "The job title must be at least 3 characters.",
        "job_title.max"      => "The job title may not exceed 50 characters.",

        "status.in" => "The status must be either active or inactive.",

        "user_id.required" => "The user ID is required.",

        "created_by.exists" => "The selected creator does not exist.",
    ];
}


}
