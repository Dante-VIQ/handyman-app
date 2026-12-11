<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDocument;

class EmployeeDocumentController extends Controller
{
    /**
     * Stream an employee document. Reachable only through the
     * auth + role:master|engineer route group; the file itself is never
     * directly reachable from the web server.
     */
    public function show(EmployeeDocument $document)
    {
        abort_unless($document->exists(), 404);

        $name = $document->original_name ?: basename($document->file_path);

        return response()->file($document->absolutePath(), [
            'Content-Disposition' => 'inline; filename="' . addslashes(basename($name)) . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
