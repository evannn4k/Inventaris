<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Traits\JsonApiResponse;

class RegisterRequest extends FormRequest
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
            "name" => "required|max:255",
            "email" => "required|email|max:255|unique:users,email",
            "password" => "required|string|max:255|confirmed"
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "Nama wajib diisi",
            "name.max" => "Nama maksimal 255 karakter",
            "email.required" => "Email wajib diisi",
            "email.email" => "Format email tidak valid",
            "email.max" => "Email maksimal 255 karakter",
            "email.unique" => "Email sudah terdaftar",
            "password.required" => "Password wajib diisi",
            "password.max" => "Password maksimal 255 karakter",
            "password.confirmed" => "Password tidak cocok"
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->toArray();

        throw new HttpResponseException($this->error($errors, "Data yang dikirim tidak falid", 422));
    }
}
