<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class DeepSeekOcrService
{
    private $apiKey;
    private $baseUrl;

    public function __construct()
    {
        $this->apiKey = env('DEEPSEEK_API_KEY');
        $this->baseUrl = config('services.deepseek.base_url');
    }

    /**
     * Perform OCR on file using DeepSeek API
     */
    public function performOcr(string $filePath, string $extractedText = ''): array
    {
        try {
            // Check if it's a URL or local file
            $isUrl = filter_var($filePath, FILTER_VALIDATE_URL);

            $response = Http::timeout(30)
                ->withHeaders(['apikey' => "K87890322888957"])
                ->asForm()
                ->post('https://api.ocr.space/parse/image', [
                    'language' => 'eng',
                    'isOverlayRequired' => false,
                    'url' => $isUrl ? $filePath : null,
                    'file' => !$isUrl ? base64_encode(file_get_contents($filePath)) : null,
                    'base64Image' => !$isUrl ? 'data:image/jpeg;base64,' : null,
                    'iscreatesearchablepdf' => false,
                    'issearchablepdfhidetextlayer' => false,
                    'OCREngine' => 2,
                    'scale' => true,
                    'detectOrientation' => true
                ]);

            if (!$response->successful()) {
                throw new Exception('OCR API request failed: ' . $response->status());
            }

            $data = $response->json();

            if (isset($data['IsErroredOnProcessing']) && $data['IsErroredOnProcessing']) {
                throw new Exception('OCR processing error: ' . ($data['ErrorMessage'][0] ?? 'Unknown error'));
            }

            // Extract text from results
            $ocrText = '';
            if (isset($data['ParsedResults']) && is_array($data['ParsedResults'])) {
                foreach ($data['ParsedResults'] as $result) {
                    if (isset($result['ParsedText'])) {
                        $ocrText .= $result['ParsedText'] . "\n";
                    }
                }
            }

            $ocrText = trim($ocrText);
            $combinedText = trim($extractedText) ? trim($extractedText) . "\n\n--- OCR Text ---\n" . $ocrText : $ocrText;

            return [
                'success' => true,
                'extracted_text' => $extractedText,
                'ocr_text' => $ocrText,
                'combined_text' => $combinedText,
                'tokens_used' => 0
            ];
        } catch (Exception $e) {
            Log::error('OCR processing failed: ' . $e->getMessage());

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'extracted_text' => $extractedText,
                'ocr_text' => '',
                'combined_text' => $extractedText
            ];
        }
    }
    private function buildOcrPrompt(string $extractedText): string
    {
        $prompt = "Please perform OCR (Optical Character Recognition) on this document/image and extract all readable text. ";

        if (!empty($extractedText)) {
            $prompt .= "I've already extracted some text programmatically: \n\n";
            $prompt .= "EXTRACTED TEXT:\n{$extractedText}\n\n";
            $prompt .= "Please also extract any text visible in the image that might be missing from the extracted text above. ";
        }

        $prompt .= "Return the text in a clean, structured format. If there are tables, preserve their structure. ";
        $prompt .= "If there are multiple columns, indicate the column breaks clearly. ";
        $prompt .= "Ignore any watermarks or background elements. Focus only on the main readable content.";

        return $prompt;
    }

    private function combineTexts(string $extractedText, string $ocrText): string
    {
        if (empty($extractedText)) {
            return $ocrText;
        }

        if (empty($ocrText)) {
            return $extractedText;
        }

        // Simple combination - you might want to implement more sophisticated merging
        return "EXTRACTED TEXT:\n" . $extractedText . "\n\nOCR TEXT:\n" . $ocrText;
    }
}
