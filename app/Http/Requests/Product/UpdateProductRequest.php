<?php

namespace App\Http\Requests\Product;

use App\Traits\JsonApiResponse;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class UpdateProductRequest extends FormRequest
{
    use JsonApiResponse;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::guard('api')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:100',
            'stock' => 'required|integer',
            'purchase_price' => 'required|integer',
            'selling_price' => 'required|integer',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib diisi',
            'category_id.exists' => 'Kategori tidak ditemukan',
            'name.required' => 'Nama produk wajib diisi',
            'name.max' => 'Nama produk maksimal 100 karakter',
            'stock.required' => 'Stock wajib diisi',
            'stock.integer' => 'Stock harus berupa angka',
            'purchase_price.required' => 'Harga beli wajib diisi',
            'purchase_price.integer' => 'Harga beli harus berupa angka',
            'selling_price.required' => 'Harga jual wajib diisi',
            'selling_price.integer' => 'Harga jual harus berupa angka',
            'description.string' => 'Deskripsi harus berupa teks',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->toArray();

        throw new HttpResponseException($this->error($errors, 'Data yang dikirim tidak falid', 422));
    }
}
