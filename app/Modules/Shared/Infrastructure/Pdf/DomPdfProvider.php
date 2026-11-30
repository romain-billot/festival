<?php

namespace App\Modules\Shared\Infrastructure\Pdf;

use App\Modules\Shared\Contracts\PdfProviderInterface;
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class DomPdfProvider implements PdfProviderInterface
{
    public function generateFromView(
        string $view,
        array $data = [],
        string $format = 'letter',
        string $orientation = 'portrait'
    )
    {
        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            mkdir($fontDir, 0755, true);
        }

        return DomPdf::loadView($view, $data)
            ->setPaper($format, $orientation);
    }

    public function save($pdfDocument, string $path): void
    {
        $content = $pdfDocument->output();

        // Ensure the directory exists before saving
        $directory = dirname($path);
        if (!Storage::disk('local')->exists($directory)) {
            Storage::disk('local')->makeDirectory($directory);
        }

        Storage::disk('local')->put($path, $content);
    }

    public function download($pdfDocument, string $fileName): Response
    {
        return $pdfDocument->download($fileName);
    }

    public function stream($pdfDocument, string $fileName): Response
    {
        return $pdfDocument->stream($fileName);
    }
}
