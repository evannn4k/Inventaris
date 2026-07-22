<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\GenerateSlugService;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class UpdateCategoryController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Category $model, protected GenerateSlugService $generateSlug) {}

    public function __invoke(UpdateCategoryRequest $request, $id)
    {
        try {
            $credentials = $request->validated();
            $data  = $this->model->find($id);

            if (!$data) {
                throw new HttpResponseException($this->error(null, "Data kategori tidak ditemukan", 404));
            }

            $credentials['slug'] =  $this->generateSlug->generate($credentials['name'], $this->model, $data->id);

            $data->update($credentials);

            return $this->success($data, "Berhasil mengubah data kategori", 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
