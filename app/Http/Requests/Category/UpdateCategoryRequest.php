<?php

namespace App\Http\Requests\Category;

use App\Traits\JsonApiResponse;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class UpdateCategoryRequest extends FormRequest
{
    use JsonApiResponse;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::guard("api")->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name" => "required|string|max:255",
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "Nama kategori harus diisi",
            "name.string" => "Nama kategori harus berupa huruf",
            "name.max" => "Nama kategori maksimal 255 karakter",
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->error($validator->errors(), "Data yang dikirim tidak falid", 422));
    }
}
