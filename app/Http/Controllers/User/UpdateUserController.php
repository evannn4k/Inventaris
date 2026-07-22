<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class UpdateUserController extends Controller
{
    use JsonApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __construct(protected User $model) {}

    public function __invoke(UpdateUserRequest $request, $id)
    {
        try {
            $credentials = $request->validated();
            $data = $this->model->find($id);

            if (!$data) {
                throw new HttpResponseException($this->error(null, 'Data pengguna tidak ditemukan', 404));
            }

            $data->status = $credentials['status'] ?? $data->status;
            $data->save();

            return $this->success($data, 'Berhasil mengubah data pengguna', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
