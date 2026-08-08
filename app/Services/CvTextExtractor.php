<?php

namespace App\Services;

use App\Models\Cv;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;
use Throwable;
use ZipArchive;

class CvTextExtractor
{
    private const MAX_CHARS = 50000;

    /**
     * @return array{text: string, parsed: bool, source: string|null}
     */
    public function extractFromCv(Cv $cv): array
    {
        $disk = Storage::disk('local');

        if (! $disk->exists($cv->stored_path)) {
            return ['text' => '', 'parsed' => false, 'source' => null];
        }

        $absolutePath = $disk->path($cv->stored_path);
        $mime = strtolower((string) $cv->mime_type);
        $extension = strtolower(pathinfo($cv->original_filename ?: $cv->stored_path, PATHINFO_EXTENSION));

        try {
            if ($mime === 'application/pdf' || $extension === 'pdf') {
                return $this->fromPdf($absolutePath);
            }

            if (
                $mime === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                || $extension === 'docx'
            ) {
                return $this->fromDocx($absolutePath);
            }
        } catch (Throwable $e) {
            Log::warning('CV text extraction failed', [
                'cv_id' => $cv->id,
                'message' => $e->getMessage(),
            ]);
        }

        // DOC (binary) and unknown formats: no reliable local extract without extra tools
        return ['text' => '', 'parsed' => false, 'source' => $extension ?: $mime];
    }

    /**
     * @return array{text: string, parsed: bool, source: string|null}
     */
    private function fromPdf(string $absolutePath): array
    {
        $parser = new PdfParser;
        $pdf = $parser->parseFile($absolutePath);
        $text = $this->clean($pdf->getText());

        return [
            'text' => $text,
            'parsed' => $text !== '',
            'source' => 'pdf',
        ];
    }

    /**
     * @return array{text: string, parsed: bool, source: string|null}
     */
    private function fromDocx(string $absolutePath): array
    {
        $zip = new ZipArchive;
        if ($zip->open($absolutePath) !== true) {
            return ['text' => '', 'parsed' => false, 'source' => 'docx'];
        }

        $xml = $zip->getFromName('word/document.xml') ?: '';
        $zip->close();

        if ($xml === '') {
            return ['text' => '', 'parsed' => false, 'source' => 'docx'];
        }

        $xml = str_replace(['</w:p>', '</w:tr>', '</w:tc>'], ["\n", "\n", "\t"], $xml);
        $text = $this->clean(strip_tags($xml));

        return [
            'text' => $text,
            'parsed' => $text !== '',
            'source' => 'docx',
        ];
    }

    private function clean(string $text): string
    {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
        $text = trim($text);

        if (mb_strlen($text) > self::MAX_CHARS) {
            $text = mb_substr($text, 0, self::MAX_CHARS);
        }

        return $text;
    }
}
