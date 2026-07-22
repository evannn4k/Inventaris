<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CreateCategoryRequest;
use App\Models\Category;
use App\Services\GenerateSlugService;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CreateCategoryController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Category $model, protected GenerateSlugService $generateSlug) {}

    public function __invoke(CreateCategoryRequest $request)
    {
        try {
            $credentials = $request->validated();
            $credentials['slug'] = $this->generateSlug->generate($credentials['name'], $this->model);

            $data = $this->model->create($credentials);

            return $this->success($data, "Berhasil menambahkan data kategori", 201);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
