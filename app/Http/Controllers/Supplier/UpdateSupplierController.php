<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supplier\UpdateSupplierRequest;
use App\Models\Supplier;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class UpdateSupplierController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Supplier $model) {}

    public function __invoke(UpdateSupplierRequest $request, $id)
    {
        try {
            $credentials = $request->validated();

            $data  = $this->model->find($id);
            
            if (!$data) {
                throw new HttpResponseException($this->error(null, "Data supplier tidak ditemukan", 404));
            }

            $data->update($credentials);

            return $this->success($data, "Berhasil mengubah data supplier", 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
