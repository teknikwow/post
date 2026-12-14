<?php

use App\Models\AdminUserModel;
use App\Models\CompanyProfileModel;
use App\Models\InquiryMessageModel;
use App\Models\InquiryModel;
use App\Models\InvoiceItemModel;
use App\Models\InvoiceModel;
use App\Models\PortfolioProjectModel;
use App\Models\ProductModel;
use App\Models\ServiceCategoryModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class AdminManagementTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;

    public function testCompanyProfileCanBeEdited(): void
    {
        $profiles = new CompanyProfileModel();
        $profiles->update(1, [
            'company_name' => 'Teknik Contoh',
            'hero_title'   => 'Solusi terpercaya.',
        ]);

        $profile = $profiles->find(1);

        $this->assertSame('Teknik Contoh', $profile['company_name']);
        $this->assertSame('Solusi terpercaya.', $profile['hero_title']);
    }

    public function testAdminUserCanBeCreatedUpdatedAndDeleted(): void
    {
        $users = new AdminUserModel();
        $userId = $users->insert([
            'name'                  => 'Admin Uji',
            'email'                 => 'admin-uji@example.com',
            'phone'                 => '+62 812-3456-7890',
            'password_hash'         => password_hash('password-uji-8', PASSWORD_DEFAULT),
            'must_change_password'  => 1,
        ], true);

        $this->assertNotFalse($userId);
        $this->assertTrue(password_verify('password-uji-8', $users->find($userId)['password_hash']));
        $this->assertSame('+62 812-3456-7890', $users->find($userId)['phone']);

        $users->update($userId, ['name' => 'Admin Diperbarui']);
        $this->assertSame('Admin Diperbarui', $users->find($userId)['name']);

        $users->delete($userId);
        $this->assertNull($users->find($userId));
    }

    public function testCategoriesAndPortfolioProjectsCanBeManagedTogether(): void
    {
        $categories = new ServiceCategoryModel();
        $this->assertCount(5, $categories->findAll());

        $categoryId = $categories->insert([
            'name'              => 'Instalasi PABX',
            'slug'              => 'pabx',
            'short_description' => 'Sistem komunikasi kantor.',
            'description'       => 'Pemasangan sistem komunikasi untuk kebutuhan kantor.',
            'icon'              => 'network',
            'sort_order'        => 50,
        ], true);
        $this->assertSame('Instalasi PABX', $categories->getCatalog()['pabx']['name']);
        $categories->update($categoryId, ['name' => 'PABX & Interkom']);
        $this->assertSame('PABX & Interkom', $categories->getCatalog()['pabx']['name']);

        $projects = new PortfolioProjectModel();
        $projectId = $projects->insert([
            'category_id' => $categoryId,
            'title'       => 'Pemasangan PABX kantor',
            'description' => 'Pemasangan dan konfigurasi sistem komunikasi kantor.',
            'location'    => 'Jakarta',
            'completed_at' => '2026-12-01',
            'image_path'  => 'uploads/projects/example.png',
        ], true);

        $project = $projects->withCategory($projectId);
        $this->assertSame('PABX & Interkom', $project['category_name']);
        $this->assertSame('pabx', $project['category_slug']);
        $this->assertCount(1, $projects->forCategory($categoryId));
        $this->assertCount(1, $projects->forAdmin());

        $projects->update($projectId, ['title' => 'PABX dan interkom kantor']);
        $this->assertSame('PABX dan interkom kantor', $projects->withCategory($projectId)['title']);
    }

    public function testProductCatalogItemsCanBeCreatedUpdatedAndDeleted(): void
    {
        $products = new ProductModel();
        $productId = $products->insert([
            'name'       => 'Kamera CCTV 4MP',
            'unit_price' => 425000,
            'image_path' => 'uploads/products/example.png',
        ], true);

        $this->assertNotFalse($productId);
        $this->assertSame(425000, (int) $products->find($productId)['unit_price']);

        $products->update($productId, ['unit_price' => 450000]);
        $this->assertSame(450000, (int) $products->find($productId)['unit_price']);

        $products->delete($productId);
        $this->assertNull($products->find($productId));
    }

    public function testInvoiceQuoteAndChatAreLinkedToConsultation(): void
    {
        $inquiryId = (new InquiryModel())->insert([
            'name'    => 'Pelanggan Uji',
            'email'   => 'pelanggan@example.com',
            'phone'   => '+62 812-3456-7890',
            'service' => 'cctv',
            'message' => 'Pemasangan kamera pada area kantor.',
            'status'  => 'baru',
        ], true);
        $invoiceId = (new InvoiceModel())->insert([
            'inquiry_id'     => $inquiryId,
            'invoice_number' => 'INV-20261213-0123456789',
        ], true);

        $this->assertNotFalse($invoiceId);
        $this->assertSame($inquiryId, (new InvoiceModel())->withInquiryByNumber('INV-20261213-0123456789')['inquiry_id']);
        $this->assertSame('Pelanggan Uji', (new InvoiceModel())->withInquiryById($invoiceId)['name']);

        $itemId = (new InvoiceItemModel())->insert([
            'invoice_id'  => $invoiceId,
            'description' => 'Kamera CCTV',
            'quantity'    => 2,
            'unit_price'  => 250000,
            'line_total'  => 500000,
            'sort_order'  => 0,
        ], true);
        $messageId = (new InquiryMessageModel())->insert([
            'inquiry_id'  => $inquiryId,
            'sender'      => 'admin',
            'sender_name' => 'Admin Uji',
            'message'     => 'Permintaan sedang kami tinjau.',
        ], true);

        $this->assertNotFalse($itemId);
        $this->assertSame('Kamera CCTV', (new InvoiceItemModel())->forInvoice($invoiceId)[0]['description']);
        $this->assertSame($messageId, (new InquiryMessageModel())->afterId($inquiryId, 0)[0]['id']);
        $this->assertSame([], (new InquiryMessageModel())->afterId($inquiryId, $messageId));
    }
}
