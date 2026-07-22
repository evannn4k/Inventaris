<?php

namespace App\Http\Requests\Auth;

use App\Traits\JsonApiResponse;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginRequest extends FormRequest
{
    use JsonApiResponse;
    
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "email" => "required|email|max:255",
            "password" => "required|string|max:255"
        ];
    }

    public function messages(): array
    {
        return [
            "email.required" => "Email wajib diisi",
            "email.email" => "Format email tidak valid",
            "email.max" => "Email maksimal 255 karakter",
            "password.required" => "Password wajib diisi",
            "password.max" => "Password maksimal 255 karakter"
        ];
    }


    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->toArray();

        throw new HttpResponseException($this->error($errors, "Data yang dikirim tidak falid", 422));
    }
}
