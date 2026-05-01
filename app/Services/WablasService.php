<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WablasService
{
    public function send($phone, $message)
    {
        return Http::withHeaders([
            'Authorization' => env('WABLAS_TOKEN')
        ])->post(env('WABLAS_URL'), [
            'phone' => $phone,
            'message' => $message,
        ]);
    }
}