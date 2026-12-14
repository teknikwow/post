<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use CodeIgniter\HTTP\Exceptions\HTTPException;

class WhatsAppNotificationService
{
    private ?CURLRequest $httpClient;

    /**
     * @var array<string, string>
     */
    private array $settings;

    /**
     * @param array<string, string>|null $settings
     */
    public function __construct(?CURLRequest $httpClient = null, ?array $settings = null)
    {
        $this->httpClient = $httpClient;
        $this->settings = array_merge([
            'accessToken'      => trim((string) env('WHATSAPP_ACCESS_TOKEN', '')),
            'phoneNumberId'    => trim((string) env('WHATSAPP_PHONE_NUMBER_ID', '')),
            'adminPhone'       => trim((string) env('WHATSAPP_ADMIN_PHONE', '')),
            'apiVersion'       => trim((string) env('WHATSAPP_API_VERSION', 'v27.0')),
            'templateName'     => trim((string) env('WHATSAPP_TEMPLATE_NAME', 'new_consultation_alert')),
            'templateLanguage' => trim((string) env('WHATSAPP_TEMPLATE_LANGUAGE', 'id')),
        ], $settings ?? []);
    }

    public function notifyAdminOfNewInquiry(int $inquiryId, string $invoiceNumber): bool
    {
        if (ENVIRONMENT === 'testing' && $this->httpClient === null) {
            return false;
        }

        if (! $this->isConfigured()) {
            log_message('warning', 'WhatsApp notification skipped because its Cloud API settings are incomplete or invalid.');
            return false;
        }

        $phoneDigits = preg_replace('/\D+/', '', $this->settings['adminPhone']) ?? '';
        $recipient = '+' . $phoneDigits;
        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type'    => 'individual',
            'to'                => $recipient,
            'type'              => 'template',
            'template'          => [
                'name'       => $this->settings['templateName'],
                'language'   => ['code' => $this->settings['templateLanguage']],
                'components' => [[
                    'type'       => 'body',
                    'parameters' => [
                        ['type' => 'text', 'text' => $invoiceNumber],
                        ['type' => 'text', 'text' => site_url('admin/permintaan/' . $inquiryId)],
                    ],
                ]],
            ],
        ];

        try {
            $client = $this->httpClient ?? service('curlrequest', [
                'connect_timeout' => 3,
                'timeout'         => 8,
                'http_errors'     => false,
            ]);
            $response = $client->post(
                'https://graph.facebook.com/' . $this->settings['apiVersion'] . '/' . $this->settings['phoneNumberId'] . '/messages',
                [
                    'headers' => [
                        'Authorization' => 'Bearer ' . $this->settings['accessToken'],
                        'Accept'        => 'application/json',
                    ],
                    'json' => $payload,
                ]
            );
        } catch (HTTPException $exception) {
            log_message('error', 'WhatsApp Cloud API request failed: ' . $exception->getMessage());
            return false;
        }

        if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
            $body = json_decode($response->getBody(), true);
            $errorCode = is_array($body) ? (string) ($body['error']['code'] ?? 'unknown') : 'unknown';
            log_message('error', 'WhatsApp Cloud API rejected notification (HTTP ' . $response->getStatusCode() . ', error ' . $errorCode . ').');
            return false;
        }

        return true;
    }

    private function isConfigured(): bool
    {
        $phoneDigits = preg_replace('/\D+/', '', $this->settings['adminPhone']) ?? '';

        return $this->settings['accessToken'] !== ''
            && preg_match('/^[0-9]{5,30}$/D', $this->settings['phoneNumberId']) === 1
            && preg_match('/^[1-9][0-9]{7,14}$/D', $phoneDigits) === 1
            && preg_match('/^v[0-9]+\.[0-9]+$/D', $this->settings['apiVersion']) === 1
            && preg_match('/^[a-z0-9_]{1,512}$/D', $this->settings['templateName']) === 1
            && preg_match('/^[a-z]{2,3}(?:_[A-Z]{2})?$/D', $this->settings['templateLanguage']) === 1;
    }
}
