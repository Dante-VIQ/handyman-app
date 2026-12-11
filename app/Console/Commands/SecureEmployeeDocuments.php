<?php

namespace App\Console\Commands;

use App\Models\EmployeeDocument;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SecureEmployeeDocuments extends Command
{
    protected $signature = 'employees:secure-documents {--dry-run : List what would move without changing anything}';

    protected $description = 'Move employee documents out of public/uploads into private storage';

    public function handle(): int
    {
        $moved = 0;

        EmployeeDocument::where('file_path', 'like', 'uploads/%')->each(function (EmployeeDocument $doc) use (&$moved) {
            $source = public_path($doc->file_path);

            if (! is_file($source)) {
                $this->warn("Missing file for document #{$doc->id}: {$doc->file_path}");
                return;
            }

            $target = 'employee_documents/' . basename($doc->file_path);

            if ($this->option('dry-run')) {
                $this->line("Would move #{$doc->id}: {$doc->file_path} -> {$target}");
                return;
            }

            Storage::disk(EmployeeDocument::DISK)->put($target, file_get_contents($source));
            $doc->update(['file_path' => $target]);
            unlink($source);
            $moved++;
        });

        $this->info($this->option('dry-run') ? 'Dry run complete.' : "Moved {$moved} document(s).");

        return self::SUCCESS;
    }
}
