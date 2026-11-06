<?php

namespace App\Traits;

trait ApiResponse
{

    protected function ok($message, $data = [])
    {
        return $this->success($message, 200, $data);
    }
    protected function success($message, $statuscode = 200, $data)
    {
        return response()->json([
            "message" => $message,
            "data" => $data,
            "status" => $statuscode
        ], $statuscode);
    }

    protected function error($message, $statuscode)
    {
        return response()->json([
            "message" => $message,
            "status" => $statuscode
        ], $statuscode);
    }
}
