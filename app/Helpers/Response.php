<?php

namespace App\Helpers;

class Response
{
    public static function success($mgs, $data, $code = 200)
    {
        return response()->json([
            'status' => 'Success',
            'message' => $mgs,
            'data' => $data
        ], $code);
    }

    public static function error($message, $code = 400)
    {
        return response()->json([
            'status' => 'Error',
            'message' => $message
        ], $code);
    }

    public static function validator($validator, $code = 400)
    {
        $errors = collect($validator->errors()->messages())->flatten()->toArray();
        return response()->json([
            'status' => 'error',
            'message' => 'Validator error',
            'errors' => $errors,
        ], $code);
    }
}
