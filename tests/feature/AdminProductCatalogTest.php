<?php

use App\Models\InquiryModel;
use App\Models\InvoiceItemModel;
use App\Models\InvoiceModel;
use App\Models\ProductModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AdminProductCatalogTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;

    public function testProductCatalogIsAvailableInAdminQuoteForm(): void
    {
        $inquiryId = (new InquiryModel())->insert([
            'name'    => 'Pelanggan Uji',
            'email'   => 'pelanggan-uji@example.com',
            'phone'   => '+62 812-3456-7890',
            'service' => 'cctv',
            'message' => 'Mohon penawaran pemasangan kamera CCTV.',
            'status'  => 'baru',
        ], true);
        (new InvoiceModel())->insert([
            'inquiry_id'     => $inquiryId,
            'invoice_number' => 'INV-20261213-0123456789',
        ]);
        (new ProductModel())->insert([
            'name'       => 'Kamera CCTV 4MP',
            'unit_price' => 425000,
            'image_path' => 'uploads/products/example.png',
        ]);
        $this->withRoutes([
            ['GET', 'admin/permintaan/(:num)', 'Admin::inquiry/$1'],
            ['GET', 'admin/products', 'Admin::products'],
        ]);
        $this->withSession(['admin_name' => 'Admin Uji']);

        $quotePage = $this->get('admin/permintaan/' . $inquiryId);
        $quotePage->assertOK();
        $quotePage->assertSee('Isi otomatis dari katalog');
        $quotePage->assertSee('Kamera CCTV 4MP');
        $this->assertStringContainsString('data-unit-price="425000"', $quotePage->response()->getBody());
        $this->assertStringContainsString('data-product-picker', $quotePage->response()->getBody());

        $catalogPage = $this->get('admin/products');
        $catalogPage->assertOK();
        $catalogPage->assertSee('Katalog barang');
        $catalogPage->assertSee('Kamera CCTV 4MP');
        $catalogPage->assertSee('Foto barang');
        $catalogPage->assertSee('Harga beli');
        $catalogPage->assertSee('Harga jual katalog');
    }

    public function testSavingPurchasePriceCalculatesCatalogSellingPrice(): void
    {
        $products = new ProductModel();
        $productId = $products->insert([
            'name'       => 'Kamera CCTV 4MP',
            'unit_price' => 115,
            'image_path' => 'uploads/products/example.png',
        ], true);
        $this->withRoutes([
            ['POST', 'admin/products/save', 'Admin::saveProduct'],
        ]);

        $params = [
            'id'            => $productId,
            'name'          => 'Kamera CCTV 4MP',
            'purchase_price' => '101',
            'unit_price'    => '1',
        ];
        $params[csrf_token()] = csrf_hash();
        $response = $this->post('admin/products/save', $params);

        $response->assertRedirect();
        $savedProduct = $products->find($productId);
        $this->assertSame(101, (int) $savedProduct['purchase_price']);
        $this->assertSame(116, (int) $savedProduct['unit_price']);
    }

    public function testEditingLegacyProductWithoutPurchasePricePreservesItsSellingPrice(): void
    {
        $products = new ProductModel();
        $productId = $products->insert([
            'name'       => 'Kamera CCTV lama',
            'unit_price' => 425000,
            'image_path' => 'uploads/products/example.png',
        ], true);
        $this->withRoutes([
            ['POST', 'admin/products/save', 'Admin::saveProduct'],
        ]);

        $params = [
            'id'             => $productId,
            'name'           => 'Kamera CCTV lama',
            'purchase_price' => '',
        ];
        $params[csrf_token()] = csrf_hash();
        $response = $this->post('admin/products/save', $params);

        $response->assertRedirect();
        $savedProduct = $products->find($productId);
        $this->assertNull($savedProduct['purchase_price']);
        $this->assertSame(425000, (int) $savedProduct['unit_price']);
    }

    public function testCatalogMarkupIsShownOnCustomerInvoiceAndDownload(): void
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
            'inquiry_id'     => $inquiryId,
            'invoice_number' => 'INV-0001',
        ], true);
        $products = new ProductModel();
        $productId = $products->insert([
            'name'       => 'Kamera CCTV 4MP',
            'unit_price' => 100000,
            'image_path' => 'uploads/products/example.png',
        ], true);
        $this->withRoutes([
            ['POST', 'admin/products/save', 'Admin::saveProduct'],
            ['GET', 'admin/permintaan/(:num)', 'Admin::inquiry/$1'],
            ['POST', 'admin/permintaan/(:num)/quote', 'Admin::saveQuote/$1'],
            ['GET', 'invoice/(:segment)', 'Home::invoice/$1'],
            ['GET', 'invoice/(:segment)/download', 'Home::downloadInvoice/$1'],
        ]);
        $this->withSession(['admin_name' => 'Admin Uji']);

        $saveProductParams = [
            'id'             => $productId,
            'name'           => 'Kamera CCTV 4MP',
            'purchase_price' => '100000',
        ];
        $saveProductParams[csrf_token()] = csrf_hash();
        $this->post('admin/products/save', $saveProductParams)->assertRedirect();
        $savedProduct = $products->find($productId);
        $this->assertSame(115000, (int) $savedProduct['unit_price']);

        $quotePage = $this->get('admin/permintaan/' . $inquiryId);
        $quotePage->assertOK();
        $this->assertStringContainsString('data-unit-price="115000"', $quotePage->response()->getBody());

        $quoteParams = [
            'items' => [[
                'description' => 'Kamera CCTV 4MP',
                'quantity'    => '2',
                'unit_price'  => (string) $savedProduct['unit_price'],
            ]],
        ];
        $quoteParams[csrf_token()] = csrf_hash();
        $this->post('admin/permintaan/' . $inquiryId . '/quote', $quoteParams)->assertRedirect();

        $invoiceItems = new InvoiceItemModel();
        $savedItem = $invoiceItems->forInvoice((int) $invoiceId)[0];
        $this->assertSame(115000, (int) $savedItem['unit_price']);
        $this->assertSame(230000, (int) $savedItem['line_total']);
        (new InvoiceModel())->update($invoiceId, [
            'signature_data'      => 'aVBORw0KGgo=',
            'signature_name'      => 'Pelanggan Uji',
            'signature_statement' => 'Penawaran disetujui.',
            'signed_at'           => '2026-12-13 12:00:00',
        ]);
        $this->withSession(['verified_invoice_id' => (int) $invoiceId]);

        $customerInvoice = $this->get('invoice/INV-0001');
        $customerInvoice->assertOK();
        $customerInvoice->assertSee('Rp 115.000');
        $customerInvoice->assertSee('Rp 230.000');
        $customerInvoice->assertDontSee('Rp 100.000');

        $download = $this->get('invoice/INV-0001/download');
        $download->assertOK();
        $this->assertSame('application/pdf', $download->response()->getHeaderLine('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $download->response()->getBody());
    }
}
