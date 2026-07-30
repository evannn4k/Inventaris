<?php

namespace App\Http\Requests\Transaction;

use App\Traits\JsonApiResponse;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;

class CreateTransactionRequest extends FormRequest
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
            'transaction_date' => 'required|date',
            'transaction_type' => 'required|in:inbound,outbound',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'transaction_date.required' => 'Tanggal transaksi wajib diisi',
            'transaction_date.date' => 'Tanggal transaksi tidak valid',
            'transaction_type.required' => 'Jenis transaksi wajib diisi',
            'transaction_type.in' => 'Jenis transaksi tidak valid',
            'supplier_id.exists' => 'Supplier tidak valid',
            'products.required' => 'Produk wajib diisi',
            'products.array' => 'Produk tidak valid',
            'products.*.product_id.required' => 'Produk wajib diisi',
            'products.*.product_id.exists' => 'Produk tidak valid',
            'products.*.quantity.required' => 'Jumlah wajib diisi',
            'products.*.quantity.integer' => 'Jumlah tidak valid',
            'products.*.quantity.min' => 'Jumlah tidak valid',
            'products.*.price.required' => 'Harga wajib diisi',
            'products.*.price.integer' => 'Harga tidak valid',
            'products.*.price.min' => 'Harga tidak valid',
            'description.string' => 'Deskripsi tidak valid',
        ];
    }

    public function attributes(): array
    {
        return [
            'transaction_date' => 'Tanggal Transaksi',
            'transaction_type' => 'Jenis Transaksi',
            'total_product' => 'Total Produk',
            'total_price' => 'Total Harga',
            'description' => 'Deskripsi',
        ];
    }

    public function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->toArray();

        throw new HttpResponseException($this->error($errors, 'Data yang dikirim tidak falid', 422));
    }
}
