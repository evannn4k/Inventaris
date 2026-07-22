<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateUserRoleRequest;
use App\Models\User;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    use JsonApiResponse;

    public function role()
    {
        try {
            $data = Role::with('permissions')->get();

            return $this->success($data, 'Berhasil mendapatkan semua data role', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }

    public function update(UpdateUserRoleRequest $request, $id)
    {
        try {
            $credentials = $request->validated();
            $data = User::find($id);

            if (! $data) {
                throw new HttpResponseException($this->error(null, 'Data kategori tidak ditemukan', 404));
            }

            $data->syncRoles($credentials['role']);

            return $this->success($data, 'Berhasil mengubah data role', 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error('Internal server error : '.$e->getMessage());

            return $this->error($e->getMessage(), 'Internal server Error', 500);
        }
    }
}
