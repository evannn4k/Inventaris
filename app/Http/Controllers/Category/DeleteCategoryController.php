<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class DeleteCategoryController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Category $model) {}

    public function __invoke($id)
    {
        try {
            $data  = $this->model->find($id);

            if (!$data) {
                throw new HttpResponseException($this->error(null, "Data kategori tidak ditemukan", 404));
            }

            $data->delete();

            return $this->success($data, "Berhasil menghapus data kategori", 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
