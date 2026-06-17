<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    protected string $disk = 'public';
    protected array $allowedImages = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    protected array $allowedDocuments = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
    protected int $maxImageSize = 2048; // KB
    protected int $maxDocumentSize = 10240; // KB

    /**
     * Set the storage disk
     */
    public function disk(string $disk): self
    {
        $this->disk = $disk;
        return $this;
    }

    /**
     * Upload a file
     */
    public function upload(UploadedFile $file, string $directory, ?string $filename = null): string
    {
        $filename = $filename ?? $this->generateFilename($file);
        return $file->storeAs($directory, $filename, $this->disk);
    }

    /**
     * Upload multiple files
     */
    public function uploadMultiple(array $files, string $directory): array
    {
        $paths = [];
        foreach ($files as $file) {
            $paths[] = $this->upload($file, $directory);
        }
        return $paths;
    }

    /**
     * Upload image with validation
     */
    public function uploadImage(UploadedFile $file, string $directory, ?string $filename = null): string
    {
        $this->validateImage($file);
        return $this->upload($file, $directory, $filename);
    }

    /**
     * Upload document with validation
     */
    public function uploadDocument(UploadedFile $file, string $directory, ?string $filename = null): string
    {
        $this->validateDocument($file);
        return $this->upload($file, $directory, $filename);
    }

    /**
     * Delete a file
     */
    public function delete(string $path): bool
    {
        if (Storage::disk($this->disk)->exists($path)) {
            return Storage::disk($this->disk)->delete($path);
        }
        return false;
    }

    /**
     * Delete multiple files
     */
    public function deleteMultiple(array $paths): bool
    {
        foreach ($paths as $path) {
            $this->delete($path);
        }
        return true;
    }

    /**
     * Replace file (delete old and upload new)
     */
    public function replace(UploadedFile $file, string $directory, ?string $oldPath = null, ?string $filename = null): string
    {
        if ($oldPath) {
            $this->delete($oldPath);
        }
        return $this->upload($file, $directory, $filename);
    }

    /**
     * Get file URL
     */
    public function url(string $path): string
    {
        return Storage::disk($this->disk)->url($path);
    }

    /**
     * Check if file exists
     */
    public function exists(string $path): bool
    {
        return Storage::disk($this->disk)->exists($path);
    }

    /**
     * Get file size in KB
     */
    public function size(string $path): int
    {
        return Storage::disk($this->disk)->size($path) / 1024;
    }

    /**
     * Validate image file
     */
    protected function validateImage(UploadedFile $file): void
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, $this->allowedImages)) {
            throw new \Exception('File harus berupa gambar (jpg, jpeg, png, gif, webp)');
        }

        if ($file->getSize() / 1024 > $this->maxImageSize) {
            throw new \Exception("Ukuran gambar maksimal {$this->maxImageSize} KB");
        }
    }

    /**
     * Validate document file
     */
    protected function validateDocument(UploadedFile $file): void
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, $this->allowedDocuments)) {
            throw new \Exception('File harus berupa dokumen (pdf, doc, docx, xls, xlsx, ppt, pptx)');
        }

        if ($file->getSize() / 1024 > $this->maxDocumentSize) {
            throw new \Exception("Ukuran dokumen maksimal {$this->maxDocumentSize} KB");
        }
    }

    /**
     * Generate unique filename
     */
    protected function generateFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        return Str::uuid() . '_' . time() . '.' . $extension;
    }

    /**
     * Get allowed image extensions
     */
    public function getAllowedImages(): array
    {
        return $this->allowedImages;
    }

    /**
     * Get allowed document extensions
     */
    public function getAllowedDocuments(): array
    {
        return $this->allowedDocuments;
    }
}
