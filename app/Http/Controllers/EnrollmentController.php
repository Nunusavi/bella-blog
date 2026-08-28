<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EnrollmentController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // Honeypot — silent success so bots think they succeeded
        if ($request->filled('website')) {
            return response()->json(['success' => true]);
        }

        // Captcha validation (token-based, one-time use)
        $token = $request->input('captcha_token', '');
        $answer = Cache::pull('captcha_'.$token);

        if ($answer === null) {
            return response()->json(['error' => 'Captcha expired. Please refresh the challenge and try again.'], 400);
        }

        if ((int) $request->input('captcha_answer') !== $answer) {
            return response()->json(['error' => 'Incorrect captcha answer. Please try again.'], 400);
        }

        $validated = $request->validate([
            'name'    => 'required|string|max:200',
            'email'   => 'required|email|max:200',
            'phone'   => 'required|string|max:50',
            'course'  => 'required|string|max:100',
            'message' => 'nullable|string|max:2000',
        ]);

        Inquiry::create([
            ...$validated,
            'ip'           => $request->ip(),
            'submitted_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your application has been received. We will be in touch with you soon.',
        ]);
    }
}
