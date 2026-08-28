<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Registration;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ExportController extends Controller
{
    public function inquiries(): Response
    {
        $records = Inquiry::orderByDesc('submitted_at')->get();

        $csv = "Name,Email,Phone,Course,Message,IP,Submitted At\n";
        foreach ($records as $r) {
            $csv .= implode(',', [
                '"'.str_replace('"', '""', $r->name).'"',
                '"'.str_replace('"', '""', $r->email).'"',
                '"'.str_replace('"', '""', $r->phone).'"',
                '"'.str_replace('"', '""', $r->course).'"',
                '"'.str_replace('"', '""', (string) $r->message).'"',
                '"'.$r->ip.'"',
                '"'.$r->submitted_at->toDateTimeString().'"',
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="inquiries-'.now()->format('Y-m-d').'.csv"',
        ]);
    }

    public function registrations(): Response
    {
        $records = Registration::orderByDesc('submitted_at')->get();

        $csv = "Name,Email,Phone,Course,Message,Has Photo,Has ID,IP,Submitted At\n";
        foreach ($records as $r) {
            $csv .= implode(',', [
                '"'.str_replace('"', '""', $r->name).'"',
                '"'.str_replace('"', '""', $r->email).'"',
                '"'.str_replace('"', '""', $r->phone).'"',
                '"'.str_replace('"', '""', $r->course).'"',
                '"'.str_replace('"', '""', (string) $r->message).'"',
                $r->hasPhoto() ? 'Yes' : 'No',
                $r->hasIdDocument() ? 'Yes' : 'No',
                '"'.$r->ip.'"',
                '"'.$r->submitted_at->toDateTimeString().'"',
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="registrations-'.now()->format('Y-m-d').'.csv"',
        ]);
    }

    public function registrationFiles(Registration $registration): \Symfony\Component\HttpFoundation\StreamedResponse|\Illuminate\Http\Response
    {
        // Return a simple HTML page with download links for both files
        $links = '';

        if ($registration->hasPhoto()) {
            $url = route('admin.file', ['path' => $registration->photo_path]);
            $links .= "<p><a href='{$url}'>Download Photo</a></p>";
        }

        if ($registration->hasIdDocument()) {
            $url = route('admin.file', ['path' => $registration->id_document_path]);
            $links .= "<p><a href='{$url}'>Download ID Document</a></p>";
        }

        return response("<html><body><h2>Files for {$registration->name}</h2>{$links}</body></html>", 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    public function serveFile(string $path): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }
}
