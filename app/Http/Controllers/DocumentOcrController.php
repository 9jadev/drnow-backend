<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\WhatsAppService;
use App\Services\FileProcessorService;
use App\Services\DeepSeekOcrService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DocumentOcrController extends Controller
{
    private $whatsappMedia;
    private $fileProcessor;
    private $deepseekOcr;

    public function __construct()
    {
        $this->whatsappMedia = new WhatsAppService();
        $this->fileProcessor = new FileProcessorService();
        $this->deepseekOcr = new DeepSeekOcrService();
    }

    /**
     * Process WhatsApp media for OCR
     */
    public function processWhatsAppMedia(Request $request)
    {
        $request->validate([
            'media_id' => 'required|string'
        ]);

        try {
            // Download media from WhatsApp
            $filePath = $this->whatsappMedia->downloadMedia($request->media_id);

            if (!$filePath) {
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to download media from WhatsApp'
                ], 400);
            }

            // Process the downloaded file
            logs()->info('Downloaded media from WhatsApp ' . $filePath);
            return $this->processFile($filePath, true);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process uploaded file for OCR
     */
    public function processUploadedFile(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,docx,doc,jpg,jpeg,png,gif,webp|max:10240' // 10MB max
        ]);

        try {
            $file = $request->file('file');
            $filePath = $file->storeAs('uploads', uniqid() . '.' . $file->getClientOriginalExtension());
            $fullPath = storage_path('app/' . $filePath);

            return $this->processFile($fullPath, false);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function processFile(string $filePath, bool $cleanupFile = false): \Illuminate\Http\JsonResponse
    {
        try {
            // Extract text using traditional methods (for PDF/DOCX)
            $extractedText = '';
            try {
                $extractedText = $this->fileProcessor->extractText($filePath);
            } catch (\Exception $e) {
                Log::info("Traditional text extraction failed, relying on OCR: {$e->getMessage()}");
            }

            // Perform OCR using DeepSeek
            $ocrResult = $this->deepseekOcr->performOcr($filePath, $extractedText);

            // Cleanup file if requested (for WhatsApp media)
            if ($cleanupFile && file_exists($filePath)) {
                unlink($filePath);
            }

            return response()->json([
                'success' => $ocrResult['success'],
                'data' => [
                    'extracted_text' => $ocrResult['extracted_text'],
                    'ocr_text' => $ocrResult['ocr_text'],
                    'combined_text' => $ocrResult['combined_text'],
                    'tokens_used' => $ocrResult['tokens_used'] ?? 0
                ],
                'error' => $ocrResult['error'] ?? null
            ]);
        } catch (\Exception $e) {
            // Cleanup file on error
            if ($cleanupFile && file_exists($filePath)) {
                unlink($filePath);
            }

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
