<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Files — {{ $registration->name }}</title>
  <style>
    body { font-family: sans-serif; max-width: 480px; margin: 3rem auto; color: #1a1a1a; }
    h2 { font-size: 1.25rem; margin-bottom: 1.5rem; }
    a { display: inline-block; margin-bottom: 1rem; padding: 10px 20px; background: #d4873a; color: #fff; text-decoration: none; font-size: 0.9rem; }
    a:hover { opacity: 0.85; }
    p { color: #666; font-size: 0.9rem; }
  </style>
</head>
<body>
  <h2>Files for {{ $registration->name }}</h2>

  @if ($registration->hasPhoto())
    <div>
      <a href="{{ route('admin.file', ['path' => $registration->photo_path]) }}">Download Photo</a>
    </div>
  @endif

  @if ($registration->hasIdDocument())
    <div>
      <a href="{{ route('admin.file', ['path' => $registration->id_document_path]) }}">Download ID Document</a>
    </div>
  @endif

  @if (!$registration->hasPhoto() && !$registration->hasIdDocument())
    <p>No files uploaded for this registration.</p>
  @endif
</body>
</html>
