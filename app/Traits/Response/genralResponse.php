<?php

namespace App\Traits\Response;

trait genralResponse
{
    private function sendResponse($data, $message, $status = 200)
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
        ], $status);
    }
}