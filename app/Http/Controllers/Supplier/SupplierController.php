<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SupplierController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Supplier $model) {}

    public function index()
    {
        try {
            $data = $this->model->all();

            return $this->success($data, "Berhasil mendapatkan semua data supplier", 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
    public function show($id)
    {
        try {
            $data  = $this->model->find($id);

            if (!$data) {
                throw new HttpResponseException($this->error(null, "Data supplier tidak ditemukan", 404));
            }

            return $this->success($data, "Berhasil mendapatkan data supplier", 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
