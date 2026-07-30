<?php

namespace App\Http\Controllers\Transaction;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Transaction $model) {}

    public function index()
    {
        try {
            $data = $this->model->with('detailTransaction')->get();

            return $this->success($data, 'Berhasil mendapatkan semua data transaksi', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }

    public function show($id)
    {
        try {
            $data = $this->model->with('detailTransaction')->find($id);

            if (! $data) {
                throw new HttpResponseException($this->error(null, 'Data transaksi tidak ditemukan', 404));
            }

            return $this->success($data, 'Berhasil mendapatkan data transaksi', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
