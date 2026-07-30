<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DeleteTransactionController extends Controller
{
     use JsonApiResponse;

    public function __construct(protected Transaction $model) {}

    public function __invoke($id)
    {
        try {
            $data = $this->model->find($id);

            if (!$data) {
                throw new HttpResponseException($this->error(null, 'Transaksi tidak ditemukan', 404));
            }

            $data->delete();

            return $this->success($data, 'Berhasil menghapus transaksi', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
