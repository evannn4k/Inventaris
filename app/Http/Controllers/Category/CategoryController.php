<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\GenerateSlugService;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    use JsonApiResponse;

    public function __construct(protected Category $model, protected GenerateSlugService $generateSlug) {}

    public function index()
    {
        try {
            $data = $this->model->all();

            return $this->success($data, "Berhasil mendapatkan semua data kategori", 200);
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
                throw new HttpResponseException($this->error(null, "Data kategori tidak ditemukan", 404));
            }

            return $this->success($data, "Berhasil mendapatkan data kategori", 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
