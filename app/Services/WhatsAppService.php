<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $phoneNumberId;
    protected $accessToken;
    protected $apiVersion;

    public function __construct()
    {
        $this->phoneNumberId = config('services.whatsapp.phone_number_id');
        $this->accessToken = config('services.whatsapp.access_token');
        $this->apiVersion = config('services.whatsapp.api_version', 'v27.0');
    }

    /**
     * Send a text message via WhatsApp Cloud API
     *
     * @param string $to Phone number with country code (e.g., +250788123456)
     * @param string $message Message content
     * @return array
     */
    public function sendTextMessage($to, $message)
    {
        if (!$this->phoneNumberId || !$this->accessToken) {
            return [
                'success' => false,
                'error' => 'WhatsApp Cloud API is not configured. Set its phone number ID and access token.',
            ];
        }

        try {
            $response = Http::timeout(15)
                ->withToken($this->accessToken)
                ->post("https://graph.facebook.com/{$this->apiVersion}/{$this->phoneNumberId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to' => $to,
                    'type' => 'text',
                    'text' => ['body' => $message],
                ]);

            $error = $response->json('error.message')
                ?? ($response->successful() ? null : "WhatsApp API returned HTTP {$response->status()}.");

            Log::info('WhatsApp message request completed', [
                'recipient_last_four' => substr($to, -4),
                'status' => $response->status(),
            ]);

            return [
                'success' => $response->successful(),
                'status' => $response->status(),
                'data' => $response->json(),
                'error' => $error,
            ];
        } catch (\Throwable $exception) {
            Log::error('WhatsApp message failed', [
                'recipient_last_four' => substr($to, -4),
                'error' => $exception->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $exception->getMessage(),
            ];
        }
    }

    /**
     * Send a template message via WhatsApp Cloud API
     *
     * @param string $to Phone number with country code
     * @param string $templateName Template name from WhatsApp Business
     * @param array $parameters Template parameters
     * @return array
     */
    public function sendTemplateMessage($to, $templateName, $parameters = [])
    {
        if (!$this->phoneNumberId || !$this->accessToken) {
            return [
                'success' => false,
                'error' => 'WhatsApp Cloud API is not configured. Set its phone number ID and access token.',
            ];
        }

        try {
            $response = Http::timeout(15)
                ->withToken($this->accessToken)
                ->post("https://graph.facebook.com/{$this->apiVersion}/{$this->phoneNumberId}/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => [
                        'code' => 'en_US'
                    ],
                    'components' => [
                        [
                            'type' => 'body',
                            'parameters' => $parameters
                        ]
                    ]
                ]
            ]);

            Log::info('WhatsApp template message request completed', [
                'recipient_last_four' => substr($to, -4),
                'template' => $templateName,
                'status' => $response->status(),
            ]);

            return [
                'success' => $response->successful(),
                'status' => $response->status(),
                'data' => $response->json(),
                'error' => $response->json('error.message')
                    ?? ($response->successful() ? null : "WhatsApp API returned HTTP {$response->status()}."),
            ];
        } catch (\Throwable $exception) {
            Log::error('WhatsApp template message failed', [
                'recipient_last_four' => substr($to, -4),
                'template' => $templateName,
                'error' => $exception->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $exception->getMessage()
            ];
        }
    }

    /**
     * Send exam notification to student
     *
     * @param string $phoneNumber Student's phone number
     * @param string $studentName Student's name
     * @param string $examTitle Exam title
     * @param string $examDate Exam date
     * @return array
     */
    public function sendExamNotification($phoneNumber, $studentName, $examTitle, $examDate)
    {
        $message = "Hello {$studentName},\n\n" .
                   "You have a new exam scheduled:\n" .
                   "📚 Exam: {$examTitle}\n" .
                   "📅 Date: {$examDate}\n\n" .
                   "Please prepare accordingly.\n\n" .
                   "Best regards,\nESA Portal";

        return $this->sendTextMessage($phoneNumber, $message);
    }

    /**
     * Send marks notification to student
     *
     * @param string $phoneNumber Student's phone number
     * @param string $studentName Student's name
     * @param string $course Course name
     * @param string $marks Marks obtained
     * @param string $total Total marks
     * @return array
     */
    public function sendMarksNotification($phoneNumber, $studentName, $course, $marks, $total)
    {
        if ((float) $total <= 0) {
            return [
                'success' => false,
                'error' => 'Total marks must be greater than zero.',
            ];
        }

        $percentage = round(($marks / $total) * 100, 2);
        $message = "Hello {$studentName},\n\n" .
                   "Your marks have been updated:\n" .
                   "📚 Course: {$course}\n" .
                   "📊 Marks: {$marks}/{$total}\n" .
                   "📈 Percentage: {$percentage}%\n\n" .
                   "Keep up the good work!\n\n" .
                   "Best regards,\nESA Portal";

        return $this->sendTextMessage($phoneNumber, $message);
    }

    /**
     * Send general notification
     *
     * @param string $phoneNumber Phone number
     * @param string $subject Subject
     * @param string $message Message content
     * @return array
     */
    public function sendNotification($phoneNumber, $subject, $message)
    {
        $fullMessage = "📢 {$subject}\n\n" .
                       "{$message}\n\n" .
                       "Best regards,\nESA Portal";

        return $this->sendTextMessage($phoneNumber, $fullMessage);
    }
}
