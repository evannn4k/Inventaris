<?php

namespace App\Traits;

trait JsonApiResponse
{
    public function success($data = [], $message = "success", $code = 200)
    {
        return response()->json([
            "success" => true,
            "data" => $data,
            "message" => $message
        ], $code);
    }

    public function error($errors = [], $message = "error", $code = 400)
    {
        return response()->json([
            "success" => false,
            "errors" => $errors,
            "message" => $message
        ], $code);
    }
}
