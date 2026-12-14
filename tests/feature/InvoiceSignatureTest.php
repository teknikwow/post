<?php

use App\Models\InquiryModel;
use App\Models\InvoiceItemModel;
use App\Models\InvoiceModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class InvoiceSignatureTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;

    public function testPdfDocumentDoesNotIncludeCustomerRequestMessage(): void
    {
        $customerMessage = 'PRIVATE_CUSTOMER_MESSAGE_MARKER';
        $html = view('invoice/document', [
            'company' => [
                'company_name' => 'Teknik Uji',
                'phone'        => '+62 812-3456-7890',
                'email'        => 'teknik@example.com',
            ],
            'invoice' => [
                'invoice_number'      => 'INV-0001',
                'quote_published_at'  => '2026-12-13 12:00:00',
                'name'                => 'Pelanggan Uji',
                'phone'               => '+62 812-3456-7890',
                'email'               => 'pelanggan@example.com',
                'inquiry_created_at'  => '2026-12-13 11:00:00',
                'inquiry_message'     => $customerMessage,
                'quote_notes'         => null,
                'signed_at'           => null,
                'signature_data'      => null,
                'signature_name'      => null,
                'signature_statement' => null,
            ],
            'service_name' => 'CCTV & Keamanan',
            'items'        => [],
            'total'        => 0,
        ]);

        $this->assertStringNotContainsString($customerMessage, $html);
    }

    public function testCustomerMustSignPublishedQuoteBeforeDownloadingInvoice(): void
    {
        $invoiceNumber = 'INV-20261214-ABCDEF1234';
        $inquiryId = (new InquiryModel())->insert([
            'name'    => 'Pelanggan Uji',
            'email'   => 'pelanggan-uji@example.com',
            'phone'   => '+62 812-3456-7890',
            'service' => 'cctv',
            'message' => 'Mohon penawaran pemasangan kamera CCTV.',
            'status'  => 'baru',
        ], true);
        $invoiceId = (new InvoiceModel())->insert([
            'inquiry_id'         => $inquiryId,
            'invoice_number'     => $invoiceNumber,
            'quote_published_at' => '2026-12-14 09:00:00',
        ], true);

        $this->withRoutes([
            ['GET', 'invoice/(:segment)/download', 'Home::downloadInvoice/$1'],
            ['GET', 'invoice/(:segment)', 'Home::invoice/$1'],
            ['POST', 'invoice/(:segment)/sign', 'Home::signInvoice/$1'],
        ]);
        $this->withSession(['verified_invoice_id' => (int) $invoiceId]);

        $unsignedPage = $this->get('invoice/' . $invoiceNumber);
        $unsignedPage->assertOK();
        $unsignedPage->assertSee('Tanda tangan digital');
        $unsignedPage->assertSee('Salin nomor invoice');
        $unsignedPage->assertSee('Simpan nomor invoice ini.');
        $unsignedPage->assertSee('nomor telepon yang Anda daftarkan');
        $unsignedPage->assertDontSee('SALINAN PRIBADI');
        $unsignedPage->assertDontSee('Unduh invoice (.html)');

        $blockedDownload = $this->get('invoice/' . $invoiceNumber . '/download');
        $blockedDownload->assertRedirect();
        $this->assertStringContainsString('/invoice/' . $invoiceNumber, (string) $blockedDownload->getRedirectUrl());

        $params = [
            'signer_name'        => 'Pelanggan Uji',
            'confirm_acceptance' => '1',
            'signature_data'     => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/rqsAAAAASUVORK5CYII=',
        ];
        $params[csrf_token()] = csrf_hash();
        $signatureResponse = $this->post('invoice/' . $invoiceNumber . '/sign', $params);
        $signatureResponse->assertRedirect();

        $savedInvoice = (new InvoiceModel())->find($invoiceId);
        $this->assertSame('Pelanggan Uji', $savedInvoice['signature_name']);
        $this->assertSame(
            'Saya menyetujui harga yang ditawarkan dengan DP 50% di awal pembayaran, lunas setelah pekerjaan selesai.',
            $savedInvoice['signature_statement']
        );
        $this->assertNotNull($savedInvoice['signed_at']);
        $this->assertNotSame('', $savedInvoice['signature_data']);

        $signedPage = $this->get('invoice/' . $invoiceNumber);
        $signedPage->assertOK();
        $signedPage->assertSee('Unduh invoice PDF');

        $download = $this->get('invoice/' . $invoiceNumber . '/download');
        $download->assertOK();
        $this->assertSame('application/pdf', $download->response()->getHeaderLine('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $download->response()->getBody());
        $this->assertStringContainsString('invoice-' . $invoiceNumber . '.pdf', $download->response()->getHeaderLine('Content-Disposition'));
    }

    public function testAdminCanDownloadPublishedInvoicePdfBeforeCustomerSigns(): void
    {
        $inquiryId = (new InquiryModel())->insert([
            'name'    => 'Pelanggan Uji',
            'email'   => 'pelanggan-uji@example.com',
            'phone'   => '+62 812-3456-7890',
            'service' => 'cctv',
            'message' => 'Mohon penawaran pemasangan kamera CCTV.',
            'status'  => 'baru',
        ], true);
        $invoiceId = (new InvoiceModel())->insert([
            'inquiry_id'         => $inquiryId,
            'invoice_number'     => 'INV-0001',
            'quote_published_at' => '2026-12-13 12:00:00',
        ], true);
        (new InvoiceItemModel())->insert([
            'invoice_id'  => $invoiceId,
            'description' => 'Kamera CCTV 4MP',
            'quantity'    => 2,
            'unit_price'  => 115000,
            'line_total'  => 230000,
            'sort_order'  => 0,
        ]);
        $this->withRoutes([
            ['GET', 'admin/permintaan/(:num)', 'Admin::inquiry/$1'],
            ['GET', 'admin/permintaan/(:num)/download', 'Admin::downloadInvoicePdf/$1'],
        ]);
        $this->withSession(['admin_name' => 'Admin Uji']);

        $adminPage = $this->get('admin/permintaan/' . $inquiryId);
        $adminPage->assertOK();
        $adminPage->assertSee('Unduh invoice PDF');

        $download = $this->get('admin/permintaan/' . $inquiryId . '/download');

        $download->assertOK();
        $this->assertSame('application/pdf', $download->response()->getHeaderLine('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $download->response()->getBody());
        $this->assertStringContainsString('invoice-INV-0001.pdf', $download->response()->getHeaderLine('Content-Disposition'));
    }

    public function testRepublishingQuoteClearsExistingCustomerApproval(): void
    {
        $inquiryId = (new InquiryModel())->insert([
            'name'    => 'Pelanggan Uji',
            'email'   => 'pelanggan-uji@example.com',
            'phone'   => '+62 812-3456-7890',
            'service' => 'cctv',
            'message' => 'Mohon penawaran pemasangan kamera CCTV.',
            'status'  => 'baru',
        ], true);
        $invoiceId = (new InvoiceModel())->insert([
            'inquiry_id'          => $inquiryId,
            'invoice_number'      => 'INV-20261214-123456ABCD',
            'quote_published_at'  => '2026-12-14 09:00:00',
            'signature_data'      => 'iVBORw0KGgo=',
            'signature_name'      => 'Pelanggan Uji',
            'signature_statement' => 'Pernyataan yang disetujui.',
            'signed_at'           => '2026-12-14 09:30:00',
        ], true);
        $this->withRoutes([
            ['POST', 'admin/permintaan/(:num)/quote', 'Admin::saveQuote/$1'],
        ]);
        $this->withSession(['admin_name' => 'Admin Uji']);

        $params = [
            'items' => [[
                'description' => 'Paket CCTV',
                'quantity'    => '1',
                'unit_price'  => '100000',
            ]],
            'quote_notes' => 'Penawaran diperbarui.',
        ];
        $params[csrf_token()] = csrf_hash();
        $response = $this->post('admin/permintaan/' . $inquiryId . '/quote', $params);
        $response->assertRedirect();

        $savedInvoice = (new InvoiceModel())->find($invoiceId);
        $this->assertNull($savedInvoice['signature_data']);
        $this->assertNull($savedInvoice['signature_name']);
        $this->assertNull($savedInvoice['signature_statement']);
        $this->assertNull($savedInvoice['signed_at']);
        $this->assertSame(1, count((new InvoiceItemModel())->forInvoice((int) $invoiceId)));
    }
}
