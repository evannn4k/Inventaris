<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Mail\SendOtpCode;
use App\Models\Otp;
use App\Models\User;
use App\Traits\JsonApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    use JsonApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(RegisterRequest $request)
    {
        try {
            $cresedentials = $request->validated();

            $code = rand(000000, 999999);

            $url1 = Str::upper(Str::random(4));
            $url2 = Str::upper(Str::random(4));
            $url3 = Str::upper(Str::random(4));
            $url4 = Str::upper(Str::random(4));

            $url = $url1 . "-" . $url2 . "-" . $url3 . "-" . $url4;

            DB::transaction(function () use ($cresedentials, $code, $url) {
                $user = User::create($cresedentials);
                $user->assignRole("staff");
                Otp::create(['user_id' => $user->id, "code" => $code, "url" => $url]);

                Mail::to($user->email)->send(new SendOtpCode($code));
            });

            return $this->success([
                "url" => $url,
            ], "Berhasil daftar, Silahkan verifikasi akunmu!", 201);
        } catch (\Exception $e) {
            if ($e instanceof HttpResponseException) {
                throw $e;
            }

            Log::error("Internal server error : " . $e->getMessage());
            return $this->error($e->getMessage(), "Internal server Error", 500);
        }
    }
}
