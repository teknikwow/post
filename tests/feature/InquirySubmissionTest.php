<?php

use App\Models\InvoiceModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class InquirySubmissionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;

    public function testSuccessfulSubmissionRedirectsToVerifiedInvoiceConversation(): void
    {
        $this->withRoutes([
            ['POST', 'permintaan', 'Home::submitInquiry'],
            ['GET', 'invoice/(:segment)', 'Home::invoice/$1'],
        ]);

        $params = [
            'name'    => 'Pelanggan Uji',
            'email'   => 'pelanggan-uji@example.com',
            'phone'   => '+62 812-3456-7890',
            'service' => 'cctv',
            'message' => 'Mohon informasi pemasangan CCTV untuk kantor.',
        ];
        $params[csrf_token()] = csrf_hash();
        $response = $this->post('permintaan', $params);

        $response->assertRedirect();
        $matched = preg_match('~invoice/(INV[A-F0-9]{20})$~', (string) $response->getRedirectUrl(), $matches);
        $this->assertSame(1, $matched);
        $invoice = (new InvoiceModel())->withInquiryByNumber($matches[1]);

        $this->assertNotNull($invoice);
        $this->assertSame($matches[1], $invoice['invoice_number']);
        $this->assertSame('Pelanggan Uji', $invoice['name']);
        $verifiedInvoiceId = (int) session()->get('verified_invoice_id');
        $this->assertSame((int) $invoice['id'], $verifiedInvoiceId);

        $this->withSession(['verified_invoice_id' => $verifiedInvoiceId]);
        $invoicePage = $this->get('invoice/' . $matches[1]);
        $invoicePage->assertOK();
        $invoicePage->assertSee('Diskusi dengan admin');

        $homePage = $this->get('/');
        $homePage->assertOK();
        $homePage->assertSee('Nomor invoice<input');
        $homePage->assertDontSee('Nomor telepon pemesan');
    }

    public function testInvoiceSearchStillAcceptsPreviouslyIssuedLongNumbers(): void
    {
        $inquiryId = (new \App\Models\InquiryModel())->insert([
            'name'    => 'Pelanggan Lama',
            'email'   => 'pelanggan-lama@example.com',
            'phone'   => '+62 812-3456-7890',
            'service' => 'cctv',
            'message' => 'Mohon penawaran pemasangan kamera CCTV.',
            'status'  => 'baru',
        ], true);
        $invoiceNumber = 'INV-20261213-0123456789';
        (new InvoiceModel())->insert([
            'inquiry_id'     => $inquiryId,
            'invoice_number' => $invoiceNumber,
        ]);
        $this->withRoutes([
            ['POST', 'invoice/search', 'Home::searchInvoice'],
        ]);

        $params = [
            'invoice_number' => $invoiceNumber,
        ];
        $params[csrf_token()] = csrf_hash();
        $response = $this->post('invoice/search', $params);

        $response->assertRedirect();
        $this->assertStringContainsString('/invoice/' . $invoiceNumber, (string) $response->getRedirectUrl());
    }

    public function testInvoiceSearchAcceptsLegacyShortNumberWithoutPhoneField(): void
    {
        $inquiryId = (new \App\Models\InquiryModel())->insert([
            'name'    => 'Pelanggan Lama',
            'email'   => 'pelanggan-lama@example.com',
            'phone'   => '+62 812-3456-7890',
            'service' => 'cctv',
            'message' => 'Mohon penawaran pemasangan kamera CCTV.',
            'status'  => 'baru',
        ], true);
        $invoiceNumber = 'INV-0001';
        (new InvoiceModel())->insert([
            'inquiry_id'     => $inquiryId,
            'invoice_number' => $invoiceNumber,
        ]);
        $this->withRoutes([
            ['POST', 'invoice/search', 'Home::searchInvoice'],
        ]);

        $params = ['invoice_number' => $invoiceNumber];
        $params[csrf_token()] = csrf_hash();
        $response = $this->post('invoice/search', $params);

        $response->assertRedirect();
        $this->assertStringContainsString('/invoice/' . $invoiceNumber, (string) $response->getRedirectUrl());
    }
}
