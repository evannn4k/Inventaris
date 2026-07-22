<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\CreateTransactionRequest;
use App\Models\DetailTransaction;
use App\Models\Transaction;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreateTransactionController extends Controller
{
    use JsonApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __construct(protected Transaction $transactionModel, protected DetailTransaction $detailTransactionModel) {}

    public function __invoke(CreateTransactionRequest $request)
    {
        try {
            $data = DB::transaction(function () use ($request) {
                $credentials = $request->validated();

                $transactionNumber = rand(100000000000, 999999999999);

                while ($this->transactionModel->where('transaction_number', $transactionNumber)->exists()) {
                    $transactionNumber = rand(100000000000, 999999999999);
                }

                $products = $credentials['products'];

                $totalPrice = null;

                foreach ($products as $product) {
                    $totalPrice += $product['price'] * $product['quantity'];
                }

                $dataTransaction = [
                    'transaction_number' => $transactionNumber,
                    'transaction_date' => $credentials['transaction_date'],
                    'transaction_type' => $credentials['transaction_type'],
                    'description' => $credentials['description'] ?? null,
                    'total_price' => $totalPrice,
                    'total_product' => count($products),
                    'supplier_id' => $credentials['supplier_id'] ?? null,
                ];

                $dataDetailTransaction = [];

                foreach ($products as $product) {
                    $dataDetailTransaction[] = [
                        'transaction_id' => null,
                        'product_id' => $product['product_id'],
                        'quantity' => $product['quantity'],
                        'price' => $product['price'],
                    ];
                }

                // $data = $credentials;

                return $dataDetailTransaction;
            });

            return $this->success($data, 'Berhasil menghapus data pengguna', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
