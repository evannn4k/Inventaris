<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Models\Product;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class UpdateProductController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Product $model) {}

    public function __invoke(UpdateProductRequest $request, $id)
    {
        try {
            $credentials = $request->validated();

            $data = $this->model->find($id);

            if (!$data) {
                throw new HttpResponseException($this->error(null, 'Produk tidak ditemukan', 404));
            }

            $data->update($credentials);

            return $this->success($data, 'Berhasil mengubah produk', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
