<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class CaptchaController extends Controller
{
    public function new(): JsonResponse
    {
        $a = rand(2, 12);
        $b = rand(1, 10);

        // Token-based so no session/cookie needed cross-origin
        $token = Str::uuid()->toString();
        Cache::put('captcha_'.$token, $a + $b, now()->addMinutes(10));

        return response()->json(['a' => $a, 'b' => $b, 'token' => $token]);
    }
}
