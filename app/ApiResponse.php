<?php

namespace App;

trait ApiResponse
{
    protected function responseSuccess($data)
    {
        return response()->json([
            "data" => $data,
            "errors" => null,
            "message" => "fetched successfully"
        ], 200);
    }
    protected function responseError($errors)
    {
        return response()->json([
            "data" => null,
            "errors" => $errors,
            "message" => "failed to fetch"
        ], 400);
    }
}
