<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\CreateTransactionRequest;
use App\Models\DetailTransaction;
use App\Models\Product;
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
    public function __construct(protected Transaction $transactionModel, protected DetailTransaction $detailTransactionModel, protected Product $productModel) {}

    public function __invoke(CreateTransactionRequest $request)
    {
        try {
            $data = DB::transaction(function () use ($request) {
                $credentials = $request->validated();

                $transactionNumber = rand(100000000000, 999999999999);

                while ($this->transactionModel->where('transaction_number', $transactionNumber)->exists()) {
                    $transactionNumber = rand(100000000000, 999999999999);
                }

                $totalPrice = 0;
                $products = $credentials['products'];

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

                $insertTransaction = $this->transactionModel->create($dataTransaction);

                $dataDetailTransaction = [];

                $dataProducts = $this->productModel->whereIn('id', array_column($products, 'product_id'))->get();

                foreach ($products as $product) {
                    foreach ($dataProducts as $dataProduct) {


                        // cek produk id
                        if ($dataProduct->id == $product['product_id']) {

                            // cek tipe transaksi
                            if($credentials['transaction_type'] == "outbound") {

                                // validasi quantity
                                if ($dataProduct->stock < $product['quantity']) {
                                    throw new HttpResponseException($this->error(null, "Stock {$dataProduct->name} tidak cukup", 400));
                                }

                                $dataProduct->stock = $dataProduct->stock - $product['quantity'];
                                $dataProduct->save();
                            } else {
                                $dataProduct->stock = $dataProduct->stock + $product['quantity'];
                                $dataProduct->save();
                            }
                        }
                    }

                    $dataDetailTransaction[] = [
                        'transaction_id' => $insertTransaction->id,
                        'product_id' => $product['product_id'],
                        'quantity' => $product['quantity'],
                        'price' => $product['price'],
                    ];
                }

                $this->detailTransactionModel->insert($dataDetailTransaction);

                return $insertTransaction;
            });

            return $this->success($data, 'Berhasil menambahkan data transaksi', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
