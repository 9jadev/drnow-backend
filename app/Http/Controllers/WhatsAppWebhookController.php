<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use App\Models\WhatsappMessage;
use Carbon\Carbon;
use App\Services\WhatsAppService;
use App\Models\WhatsappContact;

class WhatsAppWebhookController extends Controller
{
    /**
     * Handle WhatsApp webhook requests
     * GET: Webhook verification
     * POST: Incoming webhook data
     */
    public function __invoke(Request $request)
    {
        if ($request->isMethod('get')) {
            return $this->handleVerification($request);
        }

        return $this->handleWebhook($request);
    }

    /**
     * Handle webhook verification (GET request)
     */
    private function handleVerification(Request $request): Response
    {
        $hubChallenge = $request->input('hub_challenge');

        Log::info('WhatsApp webhook verification', [
            'hub_challenge' => $hubChallenge
        ]);

        return response($hubChallenge, 200);
    }

    /**
     * Handle incoming webhook data (POST request)
     */
    private function handleWebhook(Request $request)
    {
        $whatsAppService = (new WhatsAppService());
        $timestamp = now()->format('Y-m-d H:i:s');

        // Log::info("WhatsApp webhook received {$timestamp}", $request->all());
        Log::info("WhatsApp webhook received " . json_encode($request->all()));
        // return;

        // Log::info('Full webhook payload', $request->all());
        if (count($whatsAppService->processWebhook(
            $request->all()
        )) > 0) {

            $messages = $request->input('entry.0.changes.0.value.messages', []);
            foreach ($messages as $message) {
                if (isset($message['document']) || isset($message['image'])) {
                    $mediaId = $message['document']['id'] ?? $message['image']['id'];

                    // Process the media file for OCR
                    $ocrController = new DocumentOcrController();
                    $result = $ocrController->processWhatsAppMedia(new Request(['media_id' => $mediaId]));

                    // Handle the OCR result
                    $resultData = $result->getData(true);
                    if ($resultData['success']) {
                        $extractedText = $resultData['data']['combined_text'];
                        // Do something with the extracted text
                        Log::info("Extracted text: " . $extractedText);
                    }
                }
            }
            // return;
            $data = $whatsAppService->processWebhook(
                $request->all()
            )[0];


            $datax = $request->all();

            // Only process if this webhook contains messages (not statuses)
            if ($this->hasMessages($datax)) {
                WhatsappMessage::updateOrCreate(
                    ['message_id' => $data['id']],
                    [
                        'message_id' => $data['id'],
                        'from'       => $data['from'],
                        'sent_at'    => Carbon::createFromTimestamp($data['timestamp']),
                        'type'       => $data['type'],
                        'content'    => $data['content'] ?? null,
                        'context'    => $data['context'] ?? null,
                        'contacts'   => $data['contacts'] ?? null,
                        'metadata'   => $data['metadata'] ?? null,
                    ]
                );
                $contactData = $data['contacts'][0];
                $wid = WhatsappContact::updateOrCreate(
                    ['wa_id' => $contactData['wa_id']],
                    [
                        'name' => $contactData['profile']['name'] ?? null,
                        'profile' => $contactData['profile'],
                    ]
                );
                app(BookingConversationController::class)->sendWhatsapp(
                    $wid->id,
                    $contactData['profile']['name'],
                    $data['content']["body"],
                    $contactData['wa_id']
                );
            }


            // if (!empty($data)) {
            //     // $statuses = data_get($data, 'entry.0.changes.0.value.statuses');
            //     $statuses = data_get($data, 'entry.0.changes.0.value.statuses');
            //     Log::info("WhatsApp statuses received {$timestamp}" . json_encode($statuses));
            //     if ($statuses == null) {
            //     }
            // }
        }


        // Log the webhook value data if it exists
        // $webhookValue = $request->input('entry.0.changes.0.value');
        // if ($webhookValue) {
        //     Log::info('Webhook value data', $webhookValue);
        // }

        return response('', 200);
    }



    private function hasMessages($data)
    {
        logs()->info("Data isset " . isset($data['entry'][0]['changes'][0]['value']['messages']));
        return isset($data['entry'][0]['changes'][0]['value']['messages']);
    }

    private function processIncomingMessages($data)
    {
        $messages = $data['entry'][0]['changes'][0]['value']['messages'];
        $contacts = $data['entry'][0]['changes'][0]['value']['contacts'] ?? [];

        foreach ($messages as $message) {
            $messageId = $message['id'];
            $from = $message['from'];
            $timestamp = $message['timestamp'];
            $messageType = $message['type'];

            // Handle text messages
            if ($messageType === 'text') {
                $messageBody = $message['text']['body'];

                // Your message processing logic here
                Log::info("New message from {$from}: {$messageBody}");

                // Example: Save to database, trigger bot response, etc.
                // $this->handleTextMessage($from, $messageBody, $messageId);
            }

            // Handle other message types (image, audio, document, etc.)
            // if needed
        }
    }

    public function getCardDetails(Request $request)
    {
        $token = $request->input('token');
        $cardid = $request->input('card_id');
        return view('displacecard', [
            'token' => $token,
            'card_id' => $cardid
        ]);
    }
}
