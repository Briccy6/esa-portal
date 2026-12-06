<?php

namespace Tests\Unit;

use App\Services\WhatsAppService;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppServiceTest extends TestCase
{
    public function test_it_sends_to_the_configured_graph_api_version_and_returns_success(): void
    {
        config([
            'services.whatsapp.phone_number_id' => 'phone-number-id',
            'services.whatsapp.access_token' => 'test-access-token',
            'services.whatsapp.api_version' => 'v27.0',
        ]);
        Http::fake([
            'graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200),
        ]);

        $result = app(WhatsAppService::class)->sendTextMessage('+250788123456', 'Hello');

        $this->assertTrue($result['success']);
        $this->assertSame(200, $result['status']);
        Http::assertSent(function (ClientRequest $request) {
            return $request->url() === 'https://graph.facebook.com/v27.0/phone-number-id/messages'
                && $request->hasHeader('Authorization', 'Bearer test-access-token')
                && $request['to'] === '+250788123456'
                && $request['text']['body'] === 'Hello';
        });
    }

    public function test_it_returns_the_provider_error_when_a_message_is_rejected(): void
    {
        config([
            'services.whatsapp.phone_number_id' => 'phone-number-id',
            'services.whatsapp.access_token' => 'test-access-token',
            'services.whatsapp.api_version' => 'v27.0',
        ]);
        Http::fake([
            'graph.facebook.com/*' => Http::response([
                'error' => ['message' => 'Recipient has not opted in.'],
            ], 400),
        ]);

        $result = app(WhatsAppService::class)->sendTextMessage('+250788123456', 'Hello');

        $this->assertFalse($result['success']);
        $this->assertSame('Recipient has not opted in.', $result['error']);
    }

    public function test_it_does_not_make_a_request_when_cloud_api_credentials_are_missing(): void
    {
        config([
            'services.whatsapp.phone_number_id' => null,
            'services.whatsapp.access_token' => null,
        ]);
        Http::fake();

        $result = app(WhatsAppService::class)->sendTextMessage('+250788123456', 'Hello');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('not configured', $result['error']);
        Http::assertNothingSent();
    }

    public function test_it_rejects_marks_notifications_with_a_zero_total(): void
    {
        Http::fake();

        $result = app(WhatsAppService::class)->sendMarksNotification(
            '+250788123456',
            'Student',
            'Mathematics',
            0,
            0
        );

        $this->assertFalse($result['success']);
        $this->assertSame('Total marks must be greater than zero.', $result['error']);
        Http::assertNothingSent();
    }
}
