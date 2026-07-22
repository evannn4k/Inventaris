<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CreateProductRequest;
use App\Models\Product;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CreateProductController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Product $model) {}

    public function __invoke(CreateProductRequest $request)
    {
        try {
            $credentials = $request->validated();

            $credentials['code'] = strtoupper(Str::random(18));

            while($this->model->where("code", $credentials['code'])->exists()) {
                $credentials['code'] = strtoupper(Str::random(18));
            }

            $data = $this->model->create($credentials);

            return $this->success($data, 'Berhasil menambahkan produk', 201);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
