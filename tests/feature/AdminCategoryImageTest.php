<?php

use App\Models\ServiceCategoryModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class AdminCategoryImageTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;

    public function testCategoryPhotoUploadFieldAndPublicDisplay(): void
    {
        $categories = new ServiceCategoryModel();
        $category = $categories->where('slug', 'cctv')->first();
        $this->assertNotNull($category);
        $categories->update($category['id'], ['image_path' => 'uploads/categories/example.png']);

        $this->withRoutes([
            ['GET', '/', 'Home::index'],
            ['GET', 'admin/catalog', 'Admin::catalog'],
            ['GET', 'layanan/(:segment)', 'Home::category/$1'],
        ]);
        $this->withSession(['admin_name' => 'Admin Uji']);

        $adminPage = $this->get('admin/catalog');
        $adminPage->assertOK();
        $this->assertStringContainsString('enctype="multipart/form-data"', $adminPage->response()->getBody());
        $this->assertStringContainsString('type="file" name="image"', $adminPage->response()->getBody());
        $this->assertStringContainsString('uploads/categories/example.png', $adminPage->response()->getBody());

        $homePage = $this->get('/');
        $homePage->assertOK();
        $this->assertStringContainsString('uploads/categories/example.png', $homePage->response()->getBody());

        $categoryPage = $this->get('layanan/cctv');
        $categoryPage->assertOK();
        $this->assertStringContainsString('uploads/categories/example.png', $categoryPage->response()->getBody());
    }
}
