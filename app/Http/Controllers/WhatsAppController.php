<?php

namespace App\Http\Controllers;

use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    public function __construct(private readonly WhatsAppService $whatsappService)
    {
    }

    public function showSendForm()
    {
        return view('admin.whatsapp.send');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'phone_number' => [
                'bail',
                'required',
                'string',
                'max:25',
                function ($attribute, $value, $fail) {
                    if (!is_string($value) || !$this->isValidPhoneNumber($value)) {
                        $fail('Enter a valid phone number, such as a Rwanda local or international number.');
                    }
                },
            ],
            'message' => 'required|string|max:4096',
        ]);

        $phoneNumber = $this->formatPhoneNumber($request->phone_number);
        $result = $this->whatsappService->sendTextMessage($phoneNumber, $request->message);

        if ($result['success']) {
            return redirect()->back()->with('success', 'Message sent successfully!');
        }

        return redirect()->back()->with('error', 'Failed to send message: ' . $result['error']);
    }

    private function formatPhoneNumber(string $phoneNumber): string
    {
        $phone = preg_replace('/\D/', '', $phoneNumber) ?? '';

        if (strlen($phone) === 9 && strpos($phone, '7') === 0) {
            $phone = '250' . $phone;
        } elseif (strlen($phone) === 10 && strpos($phone, '0') === 0) {
            $phone = '250' . substr($phone, 1);
        }

        return '+' . $phone;
    }

    public function testConnection()
    {
        $testNumber = config('services.whatsapp.test_number');

        if (!$testNumber || !$this->isValidPhoneNumber($testNumber)) {
            return response()->json([
                'success' => false,
                'error' => 'Configure a valid WHATSAPP_TEST_NUMBER before sending a test message.',
            ], 422);
        }

        return response()->json(
            $this->whatsappService->sendTextMessage(
                $this->formatPhoneNumber($testNumber),
                'Test message from ESA Portal - WhatsApp integration is working!'
            )
        );
    }

    private function isValidPhoneNumber(string $phoneNumber): bool
    {
        $digits = preg_replace('/\D/', '', $phoneNumber) ?? '';

        return preg_match('/^\d{8,15}$/', $digits) === 1;
    }
}
