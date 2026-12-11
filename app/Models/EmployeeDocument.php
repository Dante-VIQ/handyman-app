<?php

namespace App\Models;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class EmployeeDocument extends Model
{
    /** Private disk (storage/app/private) that holds employee documents. */
    public const DISK = 'local';

    protected $fillable = ['employee_id', 'file_path', 'original_name', 'file_size'];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Legacy rows point at public/uploads/... (publicly reachable);
     * new rows point at a path on the private disk.
     */
    public function isLegacyPublic(): bool
    {
        return str_starts_with((string) $this->file_path, 'uploads/');
    }

    public function exists(): bool
    {
        if (! $this->file_path) {
            return false;
        }

        return $this->isLegacyPublic()
            ? is_file(public_path($this->file_path))
            : Storage::disk(self::DISK)->exists($this->file_path);
    }

    public function absolutePath(): string
    {
        return $this->isLegacyPublic()
            ? public_path($this->file_path)
            : Storage::disk(self::DISK)->path($this->file_path);
    }

    public function deleteFile(): void
    {
        if (! $this->file_path) {
            return;
        }

        if ($this->isLegacyPublic()) {
            if (is_file(public_path($this->file_path))) {
                unlink(public_path($this->file_path));
            }
        } else {
            Storage::disk(self::DISK)->delete($this->file_path);
        }
    }
}
