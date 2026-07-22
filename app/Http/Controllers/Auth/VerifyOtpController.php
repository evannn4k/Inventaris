<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Models\Otp;
use App\Models\User;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VerifyOtpController extends Controller
{
    use JsonApiResponse;

    public function __invoke(VerifyOtpRequest $request, string $url)
    {
        try {
            $credentials = $request->validated();

            $otp = Otp::query()->where("url", $url)->first();

            if (!$otp) {
                throw new HttpResponseException($this->error(null, "Kode OTP tidak ditemukan", 404));
            }

            if ($otp->code !== $credentials["code"]) {
                throw new HttpResponseException($this->error(null, "Kode OTP salah", 400));
            }

            DB::transaction(function () use ($otp) {
                $user = User::findOrFail($otp->user_id);
                $user->email_verified_at = now();
                $user->save();

                $otp->delete();
            });

            return $this->success(null, "Berhasil verifikasi akun anda!", 200);

        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
