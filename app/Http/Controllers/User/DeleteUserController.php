<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DeleteUserController extends Controller
{
    use JsonApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __construct(protected User $model) {}

    public function __invoke($id)
    {
        try {
            $data = $this->model->find($id);

            if (! $data) {
                throw new HttpResponseException($this->error(null, 'Data pengguna tidak ditemukan', 404));
            }

            $data->delete();

            return $this->success($data, 'Berhasil menghapus data pengguna', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
