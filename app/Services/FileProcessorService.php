<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use Exception;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Log;

class FileProcessorService
{
    /**
     * Extract text content from various file types
     */
    public function extractText(string $filePath): string
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        switch ($extension) {
            case 'pdf':
                return $this->extractFromPdf($filePath);
            case 'docx':
                return $this->extractFromDocx($filePath);
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif':
            case 'webp':
                // For images, we'll return empty string and rely on OCR
                return '';
            default:
                throw new Exception("Unsupported file type: {$extension}");
        }
    }

    private function extractFromPdf(string $filePath): string
    {
        try {
            $parser = new Parser();
            $pdf = $parser->parseFile($filePath);
            return $pdf->getText();
        } catch (Exception $e) {
            Log::warning("PDF text extraction failed: {$e->getMessage()}");
            return '';
        }
    }

    private function extractFromDocx(string $filePath): string
    {
        try {
            $phpWord = IOFactory::load($filePath);
            $text = '';

            foreach ($phpWord->getSections() as $section) {
                foreach ($section->getElements() as $element) {
                    // Extract text from Text and TextRun elements
                    if ($element instanceof \PhpOffice\PhpWord\Element\Text) {
                        $text .= $element->getText() . "\n";
                    } elseif ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                        foreach ($element->getElements() as $childElement) {
                            if ($childElement instanceof \PhpOffice\PhpWord\Element\Text) {
                                $text .= $childElement->getText() . "\n";
                            }
                        }
                    }
                }
            }

            return $text;
        } catch (Exception $e) {
            Log::warning("DOCX text extraction failed: {$e->getMessage()}");
            return '';
        }
    }

    /**
     * Convert file to base64 for API transmission
     */
    public function convertToBase64(string $filePath): string
    {
        $fileContent = file_get_contents($filePath);
        $mimeType = mime_content_type($filePath);

        return 'data:' . $mimeType . ';base64,' . base64_encode($fileContent);
    }
}
