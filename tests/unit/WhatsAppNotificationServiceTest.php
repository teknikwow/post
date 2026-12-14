<?php

use App\Libraries\WhatsAppNotificationService;
use CodeIgniter\HTTP\CURLRequest;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class WhatsAppNotificationServiceTest extends CIUnitTestCase
{
    public function testSendsAdminOnlyTemplateWithProtectedChatLink(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn(200);

        $client = $this->createMock(CURLRequest::class);
        $client->expects($this->once())
            ->method('post')
            ->with(
                'https://graph.facebook.com/v27.0/123456789012345/messages',
                $this->callback(function (array $options): bool {
                    $this->assertSame('Bearer test-token', $options['headers']['Authorization']);
                    $this->assertSame('whatsapp', $options['json']['messaging_product']);
                    $this->assertSame('+6281234567890', $options['json']['to']);
                    $this->assertSame('new_consultation_alert', $options['json']['template']['name']);
                    $parameters = $options['json']['template']['components'][0]['parameters'];
                    $this->assertSame('INV-0001', $parameters[0]['text']);
                    $this->assertSame(site_url('admin/permintaan/42'), $parameters[1]['text']);

                    return true;
                })
            )
            ->willReturn($response);

        $service = new WhatsAppNotificationService($client, [
            'accessToken'      => 'test-token',
            'phoneNumberId'    => '123456789012345',
            'adminPhone'       => '+62 812-3456-7890',
            'apiVersion'       => 'v27.0',
            'templateName'     => 'new_consultation_alert',
            'templateLanguage' => 'id',
        ]);

        $this->assertTrue($service->notifyAdminOfNewInquiry(42, 'INV-0001'));
    }

    public function testSkipsSendingWhenRequiredSettingsAreMissing(): void
    {
        $client = $this->createMock(CURLRequest::class);
        $client->expects($this->never())->method('post');

        $service = new WhatsAppNotificationService($client, [
            'accessToken' => '',
        ]);

        $this->assertFalse($service->notifyAdminOfNewInquiry(42, 'INV-0001'));
    }
}
