<?php

namespace App\Services;

use App\Models\Cv;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CvStorageService
{
    private const ALLOWED_MIMES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    ];

    private const MAX_SIZE = 5 * 1024 * 1024;

    public function store(UploadedFile $file, int $candidateId): Cv
    {
        $this->validate($file);

        $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('cvs', $filename, 'local');

        return Cv::create([
            'candidate_id' => $candidateId,
            'original_filename' => $file->getClientOriginalName(),
            'stored_path' => $path,
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);
    }

    public function downloadPath(Cv $cv): string
    {
        return Storage::disk('local')->path($cv->stored_path);
    }

    private function validate(UploadedFile $file): void
    {
        if ($file->getSize() > self::MAX_SIZE) {
            throw new \InvalidArgumentException('Le fichier ne doit pas dépasser 5 Mo.');
        }

        if (! in_array($file->getMimeType(), self::ALLOWED_MIMES, true)) {
            throw new \InvalidArgumentException('Format non autorisé. Utilisez PDF, DOC ou DOCX.');
        }
    }
}
