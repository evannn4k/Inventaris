<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    use JsonApiResponse;

    public function __invoke(LoginRequest $request)
    {
        try {
            $credentials = $request->validated();

            if (!$token = Auth::guard('api')->attempt($credentials)) {
                throw new HttpResponseException($this->error(null, "Email atau password salah", 401));
            }

            $user = Auth::guard('api')->user();

            if($user->status == "pending") {
                throw new HttpResponseException($this->error(null, "Tunggu admin mengaktifkan akun anda!", 403));
            }

            return $this->success([
                "user" => $user,
                "token" => $token,
            ], "Behasil login!", 200);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
