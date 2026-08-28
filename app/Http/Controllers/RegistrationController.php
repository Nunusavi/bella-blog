<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // Honeypot
        if ($request->filled('website')) {
            return response()->json(['success' => true]);
        }

        // Captcha
        $token = $request->input('captcha_token', '');
        $answer = Cache::pull('captcha_'.$token);

        if ($answer === null) {
            return response()->json(['error' => 'Captcha expired. Please refresh the challenge and try again.'], 400);
        }

        if ((int) $request->input('captcha_answer') !== $answer) {
            return response()->json(['error' => 'Incorrect captcha answer. Please try again.'], 400);
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:200',
            'email'       => 'required|email|max:200',
            'phone'       => 'required|string|max:50',
            'course'      => 'required|string|max:100',
            'message'     => 'nullable|string|max:2000',
            'photo'       => 'nullable|file|image|max:5120|mimes:jpeg,png,gif',
            'id_document' => 'nullable|file|image|max:5120|mimes:jpeg,png,gif',
        ]);

        $storageId = Str::uuid()->toString();
        $photoPath = null;
        $idDocPath = null;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photoPath = $file->storeAs(
                "registrations/{$storageId}",
                'photo.'.$file->extension(),
                'local'
            );
        }

        if ($request->hasFile('id_document')) {
            $file = $request->file('id_document');
            $idDocPath = $file->storeAs(
                "registrations/{$storageId}",
                'id.'.$file->extension(),
                'local'
            );
        }

        Registration::create([
            'name'             => $validated['name'],
            'email'            => $validated['email'],
            'phone'            => $validated['phone'],
            'course'           => $validated['course'],
            'message'          => $validated['message'] ?? null,
            'photo_path'       => $photoPath,
            'id_document_path' => $idDocPath,
            'ip'               => $request->ip(),
            'submitted_at'     => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your registration has been received. We will be in touch with you soon.',
        ]);
    }
}
