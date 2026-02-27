<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;

class WhatsAppService
{
    protected string $baseUrl;
    protected string $phoneNumberId;
    protected string $accessToken;
    protected string $apiVersion;
    protected int $timeout;

    public function __construct()
    {
        $this->baseUrl = config('whatsapp.base_url');
        $this->phoneNumberId = config('whatsapp.business_account_id');
        $this->accessToken = config('whatsapp.system_user_token');
        $this->apiVersion = config('whatsapp.api_version');
        $this->timeout = config('whatsapp.message.timeout');
    }

    /**
     * Send a text message
     */
    public function sendTextMessage(string $to, string $message, bool $previewUrl = true): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'text',
            'text' => [
                'preview_url' => $previewUrl,
                'body' => $message
            ]
        ];

        return $this->sendMessage($payload);
    }


    public function downloadMedia(string $mediaId): ?string
    {
        try {
            // First, get media URL
            $response = Http::withToken($this->accessToken)
                ->get("{$this->baseUrl}/{$mediaId}");

            if (!$response->successful()) {
                throw new Exception('Failed to get media URL');
            }

            $mediaData = $response->json();
            $mediaUrl = $mediaData['url'];

            // Download the actual media file
            $fileResponse = Http::withToken($this->accessToken)
                ->get($mediaUrl);

            if (!$fileResponse->successful()) {
                throw new Exception('Failed to download media file');
            }


            // Determine file extension based on mime type
            $contentType = $fileResponse->header('Content-Type');
            $extension = $this->getExtensionFromMimeType($contentType);

            // Generate unique filename
            $filename = 'whatsapp_media/' . uniqid() . '_' . time() . '.' . $extension;


            // Store file locally
            Storage::disk('public')->put($filename, $fileResponse->body());
            logs()->info("Downloaded WhatsApp media to " . Storage::url($filename));
            // return storage_path('app/private/' . $filename);
            return env('APP_URL') . Storage::url($filename);
        } catch (Exception $e) {
            Log::error('WhatsApp media download failed: ' . $e->getMessage());
            return null;
        }
    }


    private function getExtensionFromMimeType(string $mimeType): string
    {
        $mimeTypes = [
            'application/pdf' => 'pdf',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/msword' => 'doc',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];

        return $mimeTypes[$mimeType] ?? 'bin';
    }

    /**
     * Send a media message (image, document, audio, video)
     */
    public function sendMediaMessage(string $to, string $type, string $mediaId, ?string $caption = null): array
    {
        $mediaData = ['id' => $mediaId];

        if ($caption && in_array($type, ['image', 'document', 'video'])) {
            $mediaData['caption'] = $caption;
        }

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => $type,
            $type => $mediaData
        ];

        return $this->sendMessage($payload);
    }

    /**
     * Send a template message
     */
    public function sendTemplateMessage(string $to, string $templateName, string $languageCode = 'en_US', array $parameters = []): array
    {
        $template = [
            'name' => $templateName,
            'language' => [
                'code' => $languageCode
            ]
        ];

        if (!empty($parameters)) {
            $template['components'] = $this->buildTemplateComponents($parameters);
        }

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'template',
            'template' => $template
        ];

        return $this->sendMessage($payload);
    }

    /**
     * Send a location message
     */
    public function sendLocationMessage(string $to, float $latitude, float $longitude, ?string $name = null, ?string $address = null): array
    {
        $location = [
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];

        if ($name) $location['name'] = $name;
        if ($address) $location['address'] = $address;

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'location',
            'location' => $location
        ];

        return $this->sendMessage($payload);
    }

    /**
     * Send a contact message
     */
    public function sendContactMessage(string $to, array $contacts): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'contacts',
            'contacts' => $contacts
        ];

        return $this->sendMessage($payload);
    }

    /**
     * Send an interactive message (buttons)
     */
    public function sendButtonMessage(string $to, string $bodyText, array $buttons, ?string $headerText = null, ?string $footerText = null): array
    {
        $interactive = [
            'type' => 'button',
            'body' => ['text' => $bodyText],
            'action' => [
                'buttons' => array_map(function ($button, $index) {
                    return [
                        'type' => 'reply',
                        'reply' => [
                            'id' => $button['id'] ?? 'btn_' . $index,
                            'title' => $button['title']
                        ]
                    ];
                }, $buttons, array_keys($buttons))
            ]
        ];

        if ($headerText) {
            $interactive['header'] = ['type' => 'text', 'text' => $headerText];
        }

        if ($footerText) {
            $interactive['footer'] = ['text' => $footerText];
        }

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'interactive',
            'interactive' => $interactive
        ];

        return $this->sendMessage($payload);
    }

    /**
     * Send an interactive list message
     */
    public function sendListMessage(string $to, string $bodyText, string $buttonText, array $sections, ?string $headerText = null, ?string $footerText = null): array
    {
        $interactive = [
            'type' => 'list',
            'body' => ['text' => $bodyText],
            'action' => [
                'button' => $buttonText,
                'sections' => $sections
            ]
        ];

        if ($headerText) {
            $interactive['header'] = ['type' => 'text', 'text' => $headerText];
        }

        if ($footerText) {
            $interactive['footer'] = ['text' => $footerText];
        }

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $this->formatPhoneNumber($to),
            'type' => 'interactive',
            'interactive' => $interactive
        ];

        return $this->sendMessage($payload);
    }

    /**
     * Upload media and get media ID
     */
    public function uploadMedia(string $filePath, string $type): array
    {
        try {
            $url = "{$this->baseUrl}/{$this->apiVersion}/{$this->phoneNumberId}/media";

            $response = Http::timeout($this->timeout)
                ->withToken($this->accessToken)
                ->attach('file', file_get_contents($filePath), basename($filePath))
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'type' => $type
                ]);

            if ($response->successful()) {
                $result = $response->json();
                $this->logMessage('Media uploaded successfully', $result);
                return $result;
            }

            throw new Exception("Failed to upload media: " . $response->body());
        } catch (Exception $e) {
            $this->logError('Media upload failed', $e);
            throw $e;
        }
    }

    /**
     * Get media URL by media ID
     */
    public function getMediaUrl(string $mediaId): string
    {
        try {
            $url = "{$this->baseUrl}/{$this->apiVersion}/{$mediaId}";

            $response = Http::timeout($this->timeout)
                ->withToken($this->accessToken)
                ->get($url);

            if ($response->successful()) {
                $result = $response->json();
                return $result['url'] ?? '';
            }

            throw new Exception("Failed to get media URL: " . $response->body());
        } catch (Exception $e) {
            $this->logError('Get media URL failed', $e);
            throw $e;
        }
    }

    /**
     * Mark message as read
     */
    public function markAsRead(string $messageId): array
    {
        $payload = [
            'messaging_product' => 'whatsapp',
            'status' => 'read',
            'message_id' => $messageId
        ];

        return $this->sendMessage($payload);
    }

    /**
     * Core method to send messages
     */
    protected function sendMessage(array $payload): array
    {
        try {
            $url = "{$this->baseUrl}/{$this->apiVersion}/{$this->phoneNumberId}/messages";
            logs()->info("url $url");
            logs()->info("data", $payload);
            logs()->info("accessToken $this->accessToken");
            $response = Http::timeout($this->timeout)
                ->withToken($this->accessToken)
                ->withHeaders([
                    'Content-Type' => 'application/json'
                ])
                ->post($url, $payload);

            $result = $response->json();

            if ($response->successful()) {
                $this->logMessage('Message sent successfully', $result);
                return [
                    'success' => true,
                    'data' => $result
                ];
            }

            $this->logError('Message sending failed', null, [
                'payload' => $payload,
                'response' => $result
            ]);

            return [
                'success' => false,
                'error' => $result['error'] ?? 'Unknown error',
                'data' => $result
            ];
        } catch (Exception $e) {
            $this->logError('Message sending exception', $e, ['payload' => $payload]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Format phone number to international format
     */
    protected function formatPhoneNumber(string $phoneNumber): string
    {
        // Remove any non-numeric characters except +
        $cleaned = preg_replace('/[^0-9+]/', '', $phoneNumber);

        // Add + if not present and doesn't start with country code
        if (!str_starts_with($cleaned, '+')) {
            $cleaned = '+' . $cleaned;
        }

        return $cleaned;
    }

    /**
     * Build template components for parameters
     */
    protected function buildTemplateComponents(array $parameters): array
    {
        $components = [];

        if (isset($parameters['body']) && !empty($parameters['body'])) {
            $components[] = [
                'type' => 'body',
                'parameters' => array_map(function ($param) {
                    return ['type' => 'text', 'text' => $param];
                }, $parameters['body'])
            ];
        }

        if (isset($parameters['header']) && !empty($parameters['header'])) {
            $components[] = [
                'type' => 'header',
                'parameters' => array_map(function ($param) {
                    return ['type' => 'text', 'text' => $param];
                }, $parameters['header'])
            ];
        }

        return $components;
    }

    /**
     * Log successful operations
     */
    protected function logMessage(string $message, array $data = []): void
    {
        if (config('whatsapp.logging.enabled')) {
            Log::channel(config('whatsapp.logging.channel'))
                ->info($message, $data);
        }
    }

    /**
     * Log errors
     */
    protected function logError(string $message, ?Exception $exception = null, array $context = []): void
    {
        if (config('whatsapp.logging.enabled')) {
            $logData = $context;

            if ($exception) {
                $logData['exception'] = [
                    'message' => $exception->getMessage(),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                    'trace' => $exception->getTraceAsString()
                ];
            }

            Log::channel(config('whatsapp.logging.channel'))
                ->error($message, $logData);
        }
    }

    /**
     * Get webhook verification
     */
    public function verifyWebhook(string $mode, string $token, string $challenge): ?string
    {
        $verifyToken = config('whatsapp.webhook.verify_token');

        if ($mode === 'subscribe' && $token === $verifyToken) {
            return $challenge;
        }

        return null;
    }

    /**
     * Process incoming webhook data
     */
    public function processWebhook(array $data): array
    {
        $processedMessages = [];

        if (isset($data['entry'])) {
            foreach ($data['entry'] as $entry) {
                if (isset($entry['changes'])) {
                    foreach ($entry['changes'] as $change) {
                        if ($change['field'] === 'messages' && isset($change['value']['messages'])) {
                            foreach ($change['value']['messages'] as $message) {
                                $processedMessages[] = $this->parseIncomingMessage($message, $change['value']);
                            }
                        }
                    }
                }
            }
        }

        return $processedMessages;
    }

    /**
     * Parse incoming message
     */
    protected function parseIncomingMessage(array $message, array $value): array
    {
        return [
            'id' => $message['id'],
            'from' => $message['from'],
            'timestamp' => $message['timestamp'],
            'type' => $message['type'],
            'content' => $message[$message['type']] ?? null,
            'context' => $message['context'] ?? null,
            'contacts' => $value['contacts'] ?? [],
            'metadata' => $value['metadata'] ?? []
        ];
    }
}
