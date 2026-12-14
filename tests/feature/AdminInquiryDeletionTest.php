<?php

use App\Models\InquiryMessageModel;
use App\Models\InquiryModel;
use App\Models\InvoiceItemModel;
use App\Models\InvoiceModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AdminInquiryDeletionTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;

    public function testDeletingConsultationAlsoRemovesInvoiceAndChat(): void
    {
        $inquiries = new InquiryModel();
        $inquiryId = $inquiries->insert([
            'name'    => 'Pelanggan Uji',
            'email'   => 'pelanggan-uji@example.com',
            'phone'   => '+62 812-3456-7890',
            'service' => 'cctv',
            'message' => 'Mohon penawaran pemasangan kamera CCTV.',
            'status'  => 'baru',
        ], true);
        $invoiceId = (new InvoiceModel())->insert([
            'inquiry_id'     => $inquiryId,
            'invoice_number' => 'INV-20261213-0123456789',
        ], true);
        (new InvoiceItemModel())->insert([
            'invoice_id'  => $invoiceId,
            'description' => 'Paket CCTV',
            'quantity'    => 1,
            'unit_price'  => 100000,
            'line_total'  => 100000,
            'sort_order'  => 0,
        ]);
        (new InquiryMessageModel())->insert([
            'inquiry_id'  => $inquiryId,
            'sender'      => 'admin',
            'sender_name' => 'Admin Uji',
            'message'     => 'Permintaan sedang ditinjau.',
        ]);
        $this->withRoutes([
            ['POST', 'admin/permintaan/(:num)/delete', 'Admin::deleteInquiry/$1'],
        ]);

        $params = [csrf_token() => csrf_hash()];
        $response = $this->post('admin/permintaan/' . $inquiryId . '/delete', $params);

        $response->assertRedirect();
        $this->assertNull($inquiries->find($inquiryId));
        $this->assertNull((new InvoiceModel())->find($invoiceId));
        $this->assertSame([], (new InvoiceItemModel())->forInvoice((int) $invoiceId));
        $this->assertSame([], (new InquiryMessageModel())->afterId((int) $inquiryId, 0));
    }
}
