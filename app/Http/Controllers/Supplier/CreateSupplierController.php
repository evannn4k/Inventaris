<?php

namespace App\Http\Controllers\Supplier;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supplier\CreateSupplierRequest;
use App\Models\Supplier;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class CreateSupplierController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Supplier $model) {}

    public function __invoke(CreateSupplierRequest $request)
    {
        try {
            $credentials = $request->validated();

            $data = $this->model->create($credentials);

            return $this->success($data, "Berhasil menambahkan data supplier", 201);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
