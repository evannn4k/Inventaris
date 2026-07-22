<?php

namespace App\Http\Requests\Supplier;

use App\Traits\JsonApiResponse;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateSupplierRequest extends FormRequest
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
            "address" => "required|string|max:255",
            "phone" => "nullable|digits_between:10,15",
            "email" => ["nullable", "email", "max:255", Rule::unique('suppliers')->ignore($this->id)],
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "Nama supplier wajib diisi",
            "name.string" => "Nama supplier harus berupa string",
            "name.max" => "Nama supplier maksimal 255 karakter",
            "address.required" => "Alamat supplier wajib diisi",
            "address.string" => "Alamat supplier harus berupa string",
            "address.max" => "Alamat supplier maksimal 255 karakter",
            "phone.digits_between" => "Nomor telepon harus diantara 10 sampai 15 karakter",
            "email.email" => "Format email tidak valid",
            "email.max" => "Email maksimal 255 karakter",
            "email.unique" => "Email sudah terdaftar",
        ];
    }

    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException($this->error($validator->errors(), "Data yang dikirim tidak falid", 422));
    }
}
