<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Registration;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ExportController extends Controller
{
    // Sanitise a CSV cell value:
    // 1. Escape internal double-quotes by doubling them
    // 2. Prefix formula-injection triggers (=, +, -, @, tab, CR) with a tab
    //    so spreadsheet apps never execute user data as a formula
    private function csvCell(string $value): string
    {
        if (preg_match('/^[=+\-@\t\r]/', $value)) {
            $value = "\t" . $value;
        }
        return '"' . str_replace('"', '""', $value) . '"';
    }

    public function inquiries(): Response
    {
        $records = Inquiry::orderByDesc('submitted_at')->get();

        $csv = "Name,Email,Phone,Course,Message,IP,Submitted At\n";
        foreach ($records as $r) {
            $csv .= implode(',', [
                $this->csvCell($r->name),
                $this->csvCell($r->email),
                $this->csvCell($r->phone),
                $this->csvCell($r->course),
                $this->csvCell((string) $r->message),
                $this->csvCell($r->ip),
                $this->csvCell($r->submitted_at->toDateTimeString()),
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
                $this->csvCell($r->name),
                $this->csvCell($r->email),
                $this->csvCell($r->phone),
                $this->csvCell($r->course),
                $this->csvCell((string) $r->message),
                $r->hasPhoto() ? 'Yes' : 'No',
                $r->hasIdDocument() ? 'Yes' : 'No',
                $this->csvCell($r->ip),
                $this->csvCell($r->submitted_at->toDateTimeString()),
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="registrations-'.now()->format('Y-m-d').'.csv"',
        ]);
    }

    // XSS fix: serve via a Blade view so Blade's {{ }} auto-escapes all output.
    public function registrationFiles(Registration $registration): \Illuminate\View\View
    {
        return view('admin.registration-files', compact('registration'));
    }

    // Path traversal fix: only serve paths that start with registrations/ and
    // contain no traversal sequences. The client never supplies a free-form path —
    // they arrive here via the Registration model route, but the route still passes
    // the stored path string, so we constrain it defensively.
    public function serveFile(string $path): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        // Reject anything outside the registrations/ directory
        if (
            !str_starts_with($path, 'registrations/')
            || str_contains($path, '..')
            || str_contains($path, "\0")
        ) {
            abort(404);
        }

        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }
}
